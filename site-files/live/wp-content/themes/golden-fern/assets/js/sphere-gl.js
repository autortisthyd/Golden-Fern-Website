/**
 * The card globe with the cards actually bent over the ball, in WebGL — and
 * the flight from the ball to the flat grid after Continue.
 *
 * CSS can only draw a card as a flat plane. Bending one means slicing it into
 * strips, and every strip is a GPU layer that Chrome depth-sorts on the CPU
 * each frame — 8 strips a card ran this globe at 12fps, and too many layers is
 * what made phones drop cards. Here each card is one curved mesh and the whole
 * globe is one canvas; the flight is a handful of numbers per card per frame.
 *
 * It only ever draws. animations.js keeps the real DOM cards underneath
 * (hidden) and decides every card's pose: this stands in for the DOM globe
 * and hands back once the cards have landed flat in the grid, so the grid,
 * the drag and the clicks are all still the DOM.
 *
 * The geometry reproduces the DOM's CSS exactly — a card is
 * translate3d(centre) rotateY(ry) rotateX(rx) at its size, under the scene's
 * rotateY(spin) and pan, seen through the section's `perspective` — so a flat
 * card lands on the same pixels as its DOM twin.
 *
 * options.cards: [{ el, ry, rx }] — the DOM card, and the rotateY/rotateX of
 * its seat on the ball, which fixes where on the globe's grid it bends to.
 *
 * window.gfSphereGL(options) -> Promise of a renderer, or of null without WebGL2:
 *   renderer.pose           Float32Array, STRIDE numbers per card, in `cards` order:
 *                           centre x, y, z (px, scene space), rotateY, rotateX
 *                           (radians), width, height (px), bend (0 flat .. 1 on the ball)
 *   renderer.draw(spin, panX, panY)
 *   renderer.destroy()
 */
(function () {
  const STRIDE = 8;

  const VERT = `#version 300 es
  in vec2 a_uv;
  uniform vec2 u_size;      // card size, px
  uniform vec3 u_center;    // card centre, px, CSS axes (y down, z to viewer)
  uniform vec2 u_rot;       // rotateY, rotateX
  uniform vec2 u_ball;      // rotateY, rotateX of the card's seat on the ball
  uniform float u_bend;     // 0 flat .. 1 wrapped onto the ball
  uniform float u_R;        // globe radius, px
  uniform float u_D;        // perspective, px
  uniform float u_spin;     // scene rotateY
  uniform vec2 u_pan;       // scene translate
  uniform vec2 u_view;      // viewport, px
  out vec2 v_uv;
  out vec3 v_pos;
  out vec3 v_n;

  vec3 rotX(vec3 p, float a) { float c = cos(a), s = sin(a); return vec3(p.x, p.y * c - p.z * s, p.y * s + p.z * c); }
  vec3 rotY(vec3 p, float a) { float c = cos(a), s = sin(a); return vec3(p.x * c + p.z * s, p.y, -p.x * s + p.z * c); }

  void main() {
    vec2 q = (a_uv - 0.5) * u_size;
    // The same point laid over the ball on the globe's own latitude and
    // longitude: across the card runs round its ring, down it runs toward
    // the pole. Bending each card over its own great circles instead (what
    // this did) curves the edges away from the rings they sit in, so toward
    // the poles neighbouring corners crossed on the same surface and fought
    // for the same pixels — the flicker where cards overlapped. On the grid,
    // a card only ever covers its own slice of the ring and of the row.
    float latC = -u_ball.y;
    float lonC = 1.5707963 - u_ball.x;
    float lat = latC + q.y / u_R;
    float lon = lonC - q.x / (u_R * cos(latC));
    vec3 s = vec3(cos(lon) * cos(lat), sin(lat), sin(lon) * cos(lat));
    vec3 c = vec3(cos(lonC) * cos(latC), sin(latC), sin(lonC) * cos(latC));
    // Into the card's own frame, so the flight can carry it like a flat one.
    vec3 bentP = rotX(rotY(u_R * (s - c), -u_ball.x), -u_ball.y);
    vec3 bentN = rotX(rotY(s, -u_ball.x), -u_ball.y);
    vec3 p = mix(vec3(q, 0.0), bentP, u_bend);
    vec3 n = normalize(mix(vec3(0.0, 0.0, 1.0), bentN, u_bend));
    // CSS applies a transform list right to left: rotateX, rotateY, the
    // card's translate, then the scene's rotateY and pan.
    p = rotY(rotY(rotX(p, u_rot.y), u_rot.x) + u_center, u_spin) + vec3(u_pan, 0.0);
    n = rotY(rotY(rotX(n, u_rot.y), u_rot.x), u_spin);
    v_uv = a_uv;
    v_pos = p;
    v_n = n;
    // CSS perspective: viewer at z = D, projected onto z = 0, y flipped for GL.
    float dist = u_D - p.z;
    float far = 4.0 * u_D;
    float near = 1.0;
    gl_Position = vec4(
      p.x * u_D / (u_view.x * 0.5),
      -p.y * u_D / (u_view.y * 0.5),
      (far + near) / (far - near) * dist - 2.0 * far * near / (far - near),
      dist
    );
  }`;

  const FRAG = `#version 300 es
  precision highp float;
  in vec2 v_uv;
  in vec3 v_pos;
  in vec3 v_n;
  uniform sampler2D u_tex;
  uniform vec3 u_bg;        // the card's fill
  uniform vec3 u_space;     // the canvas green the far side sinks toward
  uniform vec2 u_size;
  uniform float u_radius;   // corner radius, px
  uniform float u_bend;
  uniform float u_R;
  uniform float u_D;
  out vec4 outColor;

  void main() {
    vec2 p = (v_uv - 0.5) * u_size;
    vec2 d = abs(p) - (u_size * 0.5 - u_radius);
    if (length(max(d, 0.0)) > u_radius) discard;

    vec4 t = texture(u_tex, v_uv);            // premultiplied
    vec3 color = u_bg * (1.0 - t.a) + t.rgb;
    vec3 n = normalize(v_n);
    vec3 toCam = vec3(0.0, 0.0, u_D) - v_pos;
    // A card seen from behind shows its face through the paper, mirrored,
    // as the reference's do — a touch dimmer, the far side of the ball.
    if (dot(n, toCam) < 0.0) {
      n = -n;
      color *= 0.82;
    }
    // Light and depth only while the cards are on the ball, so a flat card
    // matches its flat DOM twin: lit from above the camera, edges easing off
    // as they turn away, the far side settling toward the canvas green.
    float lit = 0.78 + 0.22 * max(dot(n, normalize(vec3(-0.2, -0.45, 1.0))), 0.0);
    float rim = 1.0 - abs(dot(n, normalize(toCam)));
    float fog = clamp((length(toCam) - (u_D - u_R)) / (2.0 * u_R), 0.0, 1.0);
    vec3 shaded = mix(color * lit * (1.0 - 0.45 * rim * rim), u_space, fog * 0.35);
    outColor = vec4(mix(color, shaded, u_bend), 1.0);
  }`;

  const SEGMENTS = 16; // per card side: a smooth curve at ~300 vertices a card

  function compile(gl, type, source) {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    return gl.getShaderParameter(shader, gl.COMPILE_STATUS) ? shader : null;
  }

  /** '#RRGGBB' or a computed 'rgb(r, g, b)' as 0..1 floats. */
  const rgb = (css) => {
    const hex = /^#([\da-f]{2})([\da-f]{2})([\da-f]{2})$/i.exec(css);
    const parts = hex ? hex.slice(1).map((h) => parseInt(h, 16)) : (css.match(/[\d.]+/g) || [0, 0, 0]).slice(0, 3).map(Number);
    return parts.map((v) => v / 255);
  };

  const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));

  /** An offscreen, untransformed copy of a card, laid out at its grid size. */
  function detachedCopy(tile, deep) {
    const copy = tile.cloneNode(deep);
    copy.removeAttribute('style');
    Object.assign(copy.style, { position: 'fixed', left: '-10000px', top: '0', margin: '0', width: `${tile.offsetWidth}px`, height: `${tile.offsetHeight}px` });
    document.body.appendChild(copy);
    return copy;
  }

  /**
   * One card face as a texture, painted from a live copy of the DOM card:
   * every word is drawn where the browser laid it out, in its computed font
   * and colour, so the texture is the card rather than an approximation of
   * it. Transparent where the fill goes — the fill is a uniform, so cards
   * that differ only in colour share a face.
   */
  /** The picture a photo card shows (its inline background-image), or ''. */
  function photoUrl(tile) {
    const m = /url\(["']?([^"')]+)["']?\)/.exec(tile.style.backgroundImage || '');
    return m ? m[1] : '';
  }

  const photoCache = new Map();
  /** Loads a card picture once; resolves null if it fails, so the card falls back to its words. */
  function loadPhoto(url) {
    if (!photoCache.has(url)) {
      photoCache.set(url, new Promise((resolve) => {
        const img = new Image();
        img.onload = () => resolve(img);
        img.onerror = () => resolve(null);
        img.src = url;
      }));
    }
    return photoCache.get(url);
  }

  function paintFace(tile, texW, photo) {
    const copy = detachedCopy(tile, true);
    const k = texW / tile.offsetWidth;
    const canvas = document.createElement('canvas');
    canvas.width = texW;
    canvas.height = Math.round(tile.offsetHeight * k);
    const ctx = canvas.getContext('2d');
    const origin = copy.getBoundingClientRect();

    // A photo card is its picture, covering the card like background-size: cover.
    if (photo) {
      const scale = Math.max(canvas.width / photo.naturalWidth, canvas.height / photo.naturalHeight);
      ctx.save();
      ctx.beginPath();
      ctx.roundRect(0, 0, canvas.width, canvas.height, 12 * k);
      ctx.clip();
      ctx.drawImage(photo, (canvas.width - photo.naturalWidth * scale) / 2, (canvas.height - photo.naturalHeight * scale) / 2, photo.naturalWidth * scale, photo.naturalHeight * scale);
      ctx.restore();
    }

    const frame = copy.querySelector('.tile-frame');
    if (frame) {
      const fs = getComputedStyle(frame);
      const r = frame.getBoundingClientRect();
      const bw = parseFloat(fs.borderTopWidth) * k;
      if (bw > 0) {
        ctx.strokeStyle = fs.borderTopColor;
        ctx.lineWidth = bw;
        ctx.beginPath();
        ctx.roundRect((r.left - origin.left) * k + bw / 2, (r.top - origin.top) * k + bw / 2, r.width * k - bw, r.height * k - bw, parseFloat(fs.borderTopLeftRadius) * k);
        ctx.stroke();
      }
    }

    // A photo card keeps its caption: a dark fade up from the bottom behind the words.
    if (photo) {
      const tr = copy.querySelector('.tile-content').getBoundingClientRect();
      const y0 = (tr.top - origin.top) * k;
      const fade = ctx.createLinearGradient(0, y0, 0, canvas.height);
      fade.addColorStop(0, 'rgba(10, 31, 25, 0)');
      fade.addColorStop(1, 'rgba(10, 31, 25, 0.9)');
      ctx.save();
      ctx.beginPath();
      ctx.roundRect(0, 0, canvas.width, canvas.height, 12 * k);
      ctx.clip();
      ctx.fillStyle = fade;
      ctx.fillRect(0, y0, canvas.width, canvas.height - y0);
      ctx.restore();
    }

    const walker = document.createTreeWalker(copy.querySelector('.tile-content'), NodeFilter.SHOW_TEXT);
    const range = document.createRange();
    for (let node = walker.nextNode(); node; node = walker.nextNode()) {
      const cs = getComputedStyle(node.parentElement);
      ctx.font = `${cs.fontStyle} ${cs.fontWeight} ${parseFloat(cs.fontSize) * k}px ${cs.fontFamily}`;
      ctx.fillStyle = cs.color;
      if ('letterSpacing' in ctx) ctx.letterSpacing = `${(parseFloat(cs.letterSpacing) || 0) * k}px`;
      const upper = cs.textTransform === 'uppercase';
      const words = /\S+/g;
      for (let m = words.exec(node.textContent); m; m = words.exec(node.textContent)) {
        range.setStart(node, m.index);
        range.setEnd(node, m.index + m[0].length);
        const r = range.getBoundingClientRect();
        const word = upper ? m[0].toUpperCase() : m[0];
        // A text range's rect is its content area, whose top sits the font's
        // ascent above the baseline.
        const ascent = ctx.measureText(word).fontBoundingBoxAscent;
        ctx.fillText(word, (r.left - origin.left) * k, (r.top - origin.top) * k + ascent);
      }
    }

    copy.remove();
    return canvas;
  }

  /** A card's fill and corner radius, off a childless copy. */
  function fillOf(tile) {
    const copy = detachedCopy(tile, false);
    const cs = getComputedStyle(copy);
    const fill = { bg: rgb(cs.backgroundColor), radius: parseFloat(cs.borderTopLeftRadius) || 0 };
    copy.remove();
    return fill;
  }

  window.gfSphereGL = async function (options) {
    const { viewport, cards, gridWidth, frontWidth, radius, perspective, spaceColor, onLost } = options;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const canvas = document.createElement('canvas');
    // Multisampled at every density: without it a turning card's edges crawl
    // a pixel at a time, and on a phone that read as the globe glitching.
    const gl = canvas.getContext('webgl2', { antialias: true, alpha: true, premultipliedAlpha: true, powerPreference: 'high-performance' });
    if (!gl) return null;

    const vs = compile(gl, gl.VERTEX_SHADER, VERT);
    const fs = compile(gl, gl.FRAGMENT_SHADER, FRAG);
    if (!vs || !fs) return null;
    const program = gl.createProgram();
    gl.attachShader(program, vs);
    gl.attachShader(program, fs);
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return null;

    // The faces are painted from the DOM in its real fonts, so wait for them;
    // a face painted in the fallback font would pop when the DOM takes back.
    await document.fonts.ready;

    const vw = viewport.clientWidth;
    const vh = viewport.clientHeight;
    // ponytail: sized once, like the DOM globe it mirrors; neither follows a resize.
    canvas.width = Math.round(vw * dpr);
    canvas.height = Math.round(vh * dpr);
    canvas.className = 'sphere-gl';

    // One unit grid shared by every card; the shader places and bends it.
    const uv = [];
    for (let y = 0; y <= SEGMENTS; y++) {
      for (let x = 0; x <= SEGMENTS; x++) uv.push(x / SEGMENTS, y / SEGMENTS);
    }
    const index = [];
    for (let y = 0; y < SEGMENTS; y++) {
      for (let x = 0; x < SEGMENTS; x++) {
        const a = y * (SEGMENTS + 1) + x;
        index.push(a, a + 1, a + SEGMENTS + 1, a + 1, a + SEGMENTS + 2, a + SEGMENTS + 1);
      }
    }
    const vao = gl.createVertexArray();
    gl.bindVertexArray(vao);
    const uvBuffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, uvBuffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(uv), gl.STATIC_DRAW);
    const aUv = gl.getAttribLocation(program, 'a_uv');
    gl.enableVertexAttribArray(aUv);
    gl.vertexAttribPointer(aUv, 2, gl.FLOAT, false, 0, 0);
    const indexBuffer = gl.createBuffer();
    gl.bindBuffer(gl.ELEMENT_ARRAY_BUFFER, indexBuffer);
    gl.bufferData(gl.ELEMENT_ARRAY_BUFFER, new Uint16Array(index), gl.STATIC_DRAW);

    // Texture width: the most screen a card ever covers — magnified at the
    // front of the ball, or full size in the grid it lands in — in device
    // pixels, capped so a phone's GPU isn't handed dozens of huge textures.
    const texW = Math.min(512, Math.ceil((Math.max(frontWidth, gridWidth) * dpr) / 4) * 4);
    gl.pixelStorei(gl.UNPACK_PREMULTIPLY_ALPHA_WEBGL, true);

    // Cards repeat (and the skins share two text treatments), so a face is
    // painted once per distinct frame + content and every copy shares it.
    // Painting is DOM layout work; a frame's breath every few faces keeps the
    // globe turning smoothly on a phone while it happens.
    // Pictures for photo cards load together first, so the face painting below
    // never waits on the network one card at a time.
    const photoTexW = Math.min(texW, 320);
    await Promise.all([...new Set(cards.map((card) => photoUrl(card.el)).filter(Boolean))].map(loadPhoto));
    const textures = new Map();
    const fills = new Map();
    const drawn = [];
    for (const card of cards) {
      const url = photoUrl(card.el);
      const photo = url ? await loadPhoto(url) : null;
      const key = card.el.querySelector('.tile-frame').className + (photo ? url : card.el.querySelector('.tile-content').innerHTML);
      if (!fills.has(card.el.className)) fills.set(card.el.className, fillOf(card.el));
      if (!textures.has(key)) {
        if (textures.size % 3 === 2) await nextFrame();
        const tex = gl.createTexture();
        gl.bindTexture(gl.TEXTURE_2D, tex);
        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, paintFace(card.el, photo ? photoTexW : texW, photo));
        gl.generateMipmap(gl.TEXTURE_2D);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
        gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
        textures.set(key, tex);
      }
      const fill = fills.get(card.el.className);
      drawn.push({ tex: textures.get(key), bg: fill.bg, radiusRatio: fill.radius / card.el.offsetWidth, ry: card.ry, rx: card.rx });
    }

    const u = {};
    ['u_size', 'u_center', 'u_rot', 'u_ball', 'u_bend', 'u_R', 'u_D', 'u_spin', 'u_pan', 'u_view', 'u_tex', 'u_bg', 'u_space', 'u_radius']
      .forEach((name) => { u[name] = gl.getUniformLocation(program, name); });

    gl.useProgram(program);
    gl.uniform1f(u.u_R, radius);
    gl.uniform1f(u.u_D, perspective);
    gl.uniform2f(u.u_view, vw, vh);
    gl.uniform3fv(u.u_space, rgb(spaceColor));
    gl.uniform1i(u.u_tex, 0);
    gl.enable(gl.DEPTH_TEST);
    gl.clearColor(0, 0, 0, 0);

    let alive = true;
    canvas.addEventListener('webglcontextlost', (e) => {
      e.preventDefault();
      alive = false;
      if (onLost) onLost();
    });

    viewport.appendChild(canvas);
    const pose = new Float32Array(cards.length * STRIDE);

    return {
      canvas,
      pose,
      STRIDE,
      draw(spin, panX, panY) {
        if (!alive) return;
        gl.viewport(0, 0, canvas.width, canvas.height);
        gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
        gl.uniform1f(u.u_spin, spin);
        gl.uniform2f(u.u_pan, panX, panY);
        gl.bindVertexArray(vao);
        gl.activeTexture(gl.TEXTURE0);
        for (let c = 0, o = 0; c < drawn.length; c++, o += STRIDE) {
          const card = drawn[c];
          gl.uniform3f(u.u_center, pose[o], pose[o + 1], pose[o + 2]);
          gl.uniform2f(u.u_rot, pose[o + 3], pose[o + 4]);
          gl.uniform2f(u.u_ball, card.ry, card.rx);
          gl.uniform2f(u.u_size, pose[o + 5], pose[o + 6]);
          gl.uniform1f(u.u_bend, pose[o + 7]);
          gl.uniform1f(u.u_radius, card.radiusRatio * pose[o + 5]);
          gl.uniform3fv(u.u_bg, card.bg);
          gl.bindTexture(gl.TEXTURE_2D, card.tex);
          gl.drawElements(gl.TRIANGLES, index.length, gl.UNSIGNED_SHORT, 0);
        }
      },
      destroy() {
        alive = false;
        textures.forEach((tex) => gl.deleteTexture(tex));
        gl.deleteBuffer(uvBuffer);
        gl.deleteBuffer(indexBuffer);
        gl.deleteVertexArray(vao);
        gl.deleteProgram(program);
        canvas.remove();
      }
    };
  };
})();
