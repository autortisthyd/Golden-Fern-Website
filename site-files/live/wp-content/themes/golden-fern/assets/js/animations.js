document.addEventListener('DOMContentLoaded', () => {
  gsap.registerPlugin(ScrollTrigger);

  // Respect reduced-motion: skip the intro theatrics, show content immediately.
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Intro sequence (homepage only), in three acts: the fern preloader draws
  // and slides away, the intro video plays once, then the card sphere.
  const preloader = document.getElementById('preloader');
  // The intro (logo preloader + video) plays once per visitor. The browser
  // remembers that it has been seen, and every later visit goes straight to the globe.
  let introSeen = false;
  try { introSeen = window.localStorage.getItem('gfIntroSeen') === '1'; } catch (e) { introSeen = false; }
  if (preloader && (prefersReducedMotion || introSeen)) {
    // Reduced motion skips both the preloader and the video — an
    // unskippable clip is exactly what that preference is asking us not to
    // do — and goes straight to the usable page.
    preloader.style.display = 'none';
    startHero();
  } else if (preloader) {
    try { window.localStorage.setItem('gfIntroSeen', '1'); } catch (e) { /* storage blocked: the intro simply plays each time */ }
    const tl = gsap.timeline({
      onComplete: () => {
        preloader.style.display = 'none';
      }
    });

    // Fill the logo from white to gold, left to right
    tl.fromTo('.preloader-logo-fill', {
      clipPath: 'inset(0% 100% 0% 0%)'
    }, {
      clipPath: 'inset(0% 0% 0% 0%)',
      duration: 1.2,
      ease: 'power1.inOut'
    })
    // The video starts underneath as the preloader starts to lift, so the
    // slide uncovers a video already playing. Starting it from onComplete
    // (what this did) meant the preloader slid off an overlay that wasn't
    // shown yet, and the flat card grid showed through for the whole slide.
    .call(playIntroVideo, null, '+=0.2')
    .to(preloader, {
      yPercent: -100,
      duration: 0.7,
      ease: 'power3.inOut'
    }, '<');

    // Skip Intro skips the whole intro — the rest of the logo AND the video
    // after it — straight to the globe. (The video keeps its own Skip for
    // anyone who sat through the logo.)
    const skipBtn = document.getElementById('skip-intro');
    if (skipBtn) {
      skipBtn.addEventListener('click', () => {
        tl.kill();
        preloader.style.display = 'none';
        if (introVideoStarted) {
          // Already playing under the lifting preloader: end it the way its
          // own Skip does, which also builds the globe behind it.
          const skipVideo = document.getElementById('skip-video');
          if (skipVideo) skipVideo.click();
        } else {
          introVideoStarted = true; // nothing may start it now
          startHero();
        }
      });
    }
  } else {
    // If no preloader, just init scroll triggers
    startHero();
  }

  function startHero() {
    document.body.classList.remove('loading');
    initHeroScene();
    revealHeroText();
  }

  /**
   * Act two: play the intro video once, then hand over to the sphere.
   *
   * Every branch here ends in startHero(), which is the point — the video is
   * decoration in front of the actual page, so anything that stops it
   * playing has to get out of the way rather than strand the visitor on a
   * black screen. It can fail in three ways that aren't errors as far as the
   * page is concerned: the browser refuses autoplay (play() rejects), the
   * file won't decode ('error'), or a slow connection never gets it started.
   */
  let introVideoStarted = false;
  function playIntroVideo() {
    if (introVideoStarted) return;
    introVideoStarted = true;
    const overlay = document.getElementById('intro-video');
    const video = overlay && overlay.querySelector('video');
    if (!video) {
      startHero();
      return;
    }

    let finished = false;
    const finish = () => {
      if (finished) return;   // 'ended', a skip and the stall guard can race
      finished = true;
      clearTimeout(stallGuard);
      // Build the globe NOW, while the video still covers the screen, so the
      // fade reveals a globe already in formation. Doing it after the fade
      // (from this tween's onComplete, as it used to) meant the overlay was
      // gone before any tile had been placed, and the flat CSS grid showed
      // through behind the headline for a frame or two.
      document.body.classList.remove('loading');
      initHeroScene();
      gsap.to(overlay, {
        opacity: 0,
        duration: 0.6,
        ease: 'power2.out',
        onComplete: () => {
          overlay.style.display = 'none';
          video.pause();
          revealHeroText();
        }
      });
    };

    overlay.style.display = 'block';
    video.addEventListener('ended', finish);
    video.addEventListener('error', finish);
    // One hard ceiling on how long the intro may cover the page, whatever
    // goes wrong — never started, still buffering, stalled halfway, decode
    // died. The old guard only checked the *start* (`video.paused ||
    // currentTime === 0`, once, at 5s) and that's what loses on a phone: a
    // handset still downloading fails both halves of that test — paused is
    // false because play() was called, currentTime is still 0 because no
    // frame has decoded yet — so the intro got killed mid-download on
    // exactly the connections that needed the longest, and a stall *after*
    // the 5s mark wasn't covered at all. A 5s clip plus a slow start fits
    // inside 12s; anything slower than that has lost the right to hold the
    // page anyway.
    const stallGuard = setTimeout(finish, 12000);

    const skipBtn = document.getElementById('skip-video');
    if (skipBtn) skipBtn.addEventListener('click', finish);

    // muted as a property, not just the attribute: iOS Safari has shipped
    // versions that decide autoplay eligibility before the parsed attribute
    // applies, rejects play(), and — because every rejection here bails to
    // startHero — silently drops the intro on iPhones only.
    video.muted = true;
    // play() returns a promise in every browser that matters, but guard the
    // call itself too — an older one returns undefined.
    Promise.resolve(video.play()).catch(finish);
  }

  // The headline and Continue only — the globe is placed separately, and
  // earlier, so it's never caught mid-formation on screen.
  function revealHeroText() {
    // Staggered Headline Reveal
    const heroWords = document.querySelectorAll('.hero-word');
    if (heroWords.length > 0 && !prefersReducedMotion) {
      gsap.from(heroWords, {
        y: 40,
        opacity: 0,
        duration: 1,
        stagger: 0.15,
        ease: 'power3.out'
      });
    }

    // Scroll Cue and Chooser Reveal
    gsap.from('.hero-interactive', {
      opacity: 0,
      y: 20,
      duration: 1,
      delay: 1,
      ease: 'power2.out'
    });
  }

  /**
   * Sphere-to-grid hero (see ANIMATION.md §2) — confirmed mechanic: click-
   * and-drag only, no scroll involved anywhere. On load, tiles auto-animate
   * once from a 3D sphere into their flat CSS grid position; after that,
   * dragging pans the grid, zooming out slightly while dragging and
   * zooming in on whichever tile ends up centered when you let go.
   *
   * The sphere math: a CSS grid spreads tiles across the whole screen, each
   * at its own distinct cell. Rotating a tile *in place* doesn't produce a
   * sphere — it just spins independently where it already sits, which
   * reads as scattered debris, not a ball. A real sphere needs every tile
   * orbiting one shared center, so each tile is first pulled toward the
   * grid's visual center (a measured x/y offset) before the rotation/depth
   * is applied — and because a sphere of *full-size* cards just piles up on
   * itself with no visible curvature, each tile is also scaled down for the
   * sphere phase and grows back to 1 as it lands in its grid slot.
   */
  function initHeroScene() {
    const scene = document.getElementById('scene');
    const viewport = document.getElementById('hero-scene-section');
    const intro = document.getElementById('hero-intro');
    const continueBtn = document.getElementById('hero-continue');
    if (!scene || !viewport) return;

    // The page prints each card once; build the full sphere here by cloning
    // them in the order the server used to repeat them, and re-skin each clone
    // so the colour pattern is unchanged. Must run before the tiles are read.
    const wanted = parseInt(scene.dataset.tileCount, 10) || 0;
    const printed = Array.from(scene.querySelectorAll('.tile'));
    if (printed.length && printed.length < wanted) {
      let skins = [];
      try { skins = JSON.parse(scene.dataset.skins || '[]'); } catch (e) { skins = []; }
      const roles = { bg: null, frame: '.tile-frame', eyebrow: '.tile-content .uppercase', title: '.tile-content .font-serif', date: '.tile-content .mt-2' };
      const reskin = (tile, from, to) => {
        Object.keys(roles).forEach((role) => {
          const el = roles[role] ? tile.querySelector(roles[role]) : tile;
          if (!el || !from[role] || !to[role]) return;
          el.classList.remove(...from[role].split(/\s+/));
          el.classList.add(...to[role].split(/\s+/));
        });
      };
      for (let i = printed.length; i < wanted; i++) {
        const clone = printed[i % printed.length].cloneNode(true);
        if (skins.length) reskin(clone, skins[(i % printed.length) % skins.length], skins[i % skins.length]);
        scene.appendChild(clone);
      }
    }

    const tiles = Array.from(scene.querySelectorAll('.tile'));
    const n = tiles.length;
    if (!n) return;
    const tileRect = tiles[0] ? tiles[0].getBoundingClientRect() : { width: 300, height: 340 };
    const tileWidth = tileRect.width;
    const tileHeight = tileRect.height;

    // The globe is sized to the viewport, and the cards are then sized to
    // fit the globe — not the other way round. Deriving the radius from the
    // card size (what this did before) meant the sphere grew with the grid's
    // 300px cells until the camera was inside it and a handful of magnified
    // cards filled the screen; sizing it from the viewport also makes the
    // hero fit a phone without a second set of numbers.
    const GAP = 1.06;                          // clear space around each card
    const LAT_MAX = 75 * (Math.PI / 180);      // rows stop short of the poles
    const ROWS = 6;

    // Rows are spaced evenly in latitude ANGLE, which is what makes them
    // evenly spaced on the surface: rowStep * RADIUS is then the real arc
    // between one row and the next, everywhere on the globe. Spacing them
    // evenly in sin(latitude) instead — a tidier-looking formula, and what
    // this did before — bunches the parallels up around the equator, where
    // the gap comes out ~35% tighter than the uniform figure. That
    // shortfall was exactly the overlap: 217px cards into 178px of arc.
    const rowStep = (2 * LAT_MAX) / ROWS;

    // Every other measurement here is derived from RADIUS, so the row and
    // column gaps stay the same proportion of a card at any size.
    //
    // Framed like the reference: a ball whose outline you can see on either
    // side, cropped top and bottom — not a wall of cards running off every
    // edge. BALL is that outline's radius as a share of viewport height (0.66
    // is the reference's), capped by width for a portrait phone — at 0.75 of
    // it the ball just overhangs the sides there, big enough that the cards
    // can be read rather than a small ball floating mid-screen. CAMERA is the camera's distance from the
    // globe's centre, in radii: 1.9 brings the front cards up to ~2.1x and
    // foreshortens the edges hard — the reference's wide-lens look, where the
    // cards round away at the sides — which is what sells it as a ball. A sphere
    // seen from CAMERA radii away has an outline of R * CAMERA / sqrt(CAMERA²
    // - 1); RADIUS inverts that so the outline, not the sphere, is what's
    // sized. The perspective follows from it, so the globe keeps the same
    // depth at every screen size — a fixed CSS value was nearly flat on a
    // phone and fisheyed on a big monitor.
    const BALL = 0.66;
    const CAMERA = 1.9;
    const outline = Math.min(viewport.clientHeight * BALL, viewport.clientWidth * 0.75);
    const RADIUS = (outline * Math.sqrt(CAMERA * CAMERA - 1)) / CAMERA;
    const PERSPECTIVE = RADIUS * CAMERA;
    viewport.style.perspective = `${PERSPECTIVE}px`;

    // Packed like the reference: the card fills its row's height, and every
    // ring then takes as many cards as its own circumference holds at that
    // same small gap. The reference's rows are brickwork — each ring its own
    // count, offset from the next — and that is what makes it read as a
    // solid ball. Sharing one set of meridians across every ring (what this
    // did) sized the cards to the tightest ring and left the wide rings round
    // the equator with a quarter of their length as gap.
    //
    // A ring that would take more cards than there are is solved by growing
    // the cards until it doesn't; in practice the six rings hold ~68, so a
    // few of the 80 sit the globe out (sphereTiles, below).
    let SCALE_START = (rowStep * RADIUS) / (tileHeight * GAP);
    let rows;
    for (;;) {
      const pitch = tileWidth * SCALE_START * GAP;
      rows = [];
      for (let r = 0; r < ROWS; r++) {
        const lat = -LAT_MAX + (r + 0.5) * rowStep;
        const ringRadius = Math.cos(lat);
        rows.push({ lat, ringRadius, cols: Math.floor((2 * Math.PI * ringRadius * RADIUS) / pitch) });
      }
      if (rows.reduce((sum, row) => sum + row.cols, 0) <= n) break;
      SCALE_START *= 1.02;
    }

    const gridRect = scene.getBoundingClientRect();
    const centerX = gridRect.width / 2;
    const centerY = gridRect.height / 2;
    const offsets = tiles.map((tile) => {
      const r = tile.getBoundingClientRect();
      const tileCenterX = r.left - gridRect.left + r.width / 2;
      const tileCenterY = r.top - gridRect.top + r.height / 2;
      return { x: centerX - tileCenterX, y: centerY - tileCenterY };
    });

    // Pan geometry, measured here because right now is the only moment the
    // grid is both laid out and completely untransformed: no tile has been
    // placed on the sphere yet and the canvas pan is still zero, so a card's
    // rect IS its pan-independent rest position. Everything downstream (the
    // flatten's landing pan, drag limits, snapping) is derived from these.
    const panLimit = {
      // You can just reach the outermost cards and no further. The old
      // hardcoded +/-900 and +/-600 had nothing to do with the content: on
      // the wide canvas they stopped you well short of the end columns, and
      // on a narrow one they let you drag the whole grid off screen.
      x: Math.max(0, (scene.offsetWidth - viewport.clientWidth) / 2),
      y: Math.max(0, (scene.offsetHeight - viewport.clientHeight) / 2)
    };
    const clampPan = (v, limit) => Math.max(-limit, Math.min(limit, v));
    const restCentres = tiles.map((tile) => {
      const r = tile.getBoundingClientRect();
      return { x: r.left + r.width / 2, y: r.top + r.height / 2 };
    });

    // Which card lands nearest the middle of the screen if the canvas comes
    // to rest at (atX, atY). Pure arithmetic on restCentres, so it can be
    // asked about a position the canvas hasn't reached yet — which is how
    // the flatten knows where to land before it starts moving.
    const nearestAt = (atX, atY) => {
      const vcx = viewport.clientWidth / 2;
      const vcy = viewport.clientHeight / 2;
      let best = 0;
      let bestDist = Infinity;
      restCentres.forEach((c, i) => {
        const dx = c.x + atX - vcx;
        const dy = c.y + atY - vcy;
        const dist = dx * dx + dy * dy;
        if (dist < bestDist) { bestDist = dist; best = i; }
      });
      return best;
    };

    const panToCentre = (i) => ({
      x: clampPan(viewport.clientWidth / 2 - restCentres[i].x, panLimit.x),
      y: clampPan(viewport.clientHeight / 2 - restCentres[i].y, panLimit.y)
    });

    // The card the grid settles on. Chosen before anything moves, so the
    // flatten can carry the canvas there as part of the same motion rather
    // than panning to it once the cards have already landed.
    // Land on an important (gold) card, the one nearest the middle, rather
    // than whichever article happens to sit there.
    let homeIndex = nearestAt(0, 0);
    const keyCards = tiles.map((tile, i) => (tile.classList.contains('tile--key') ? i : -1)).filter((i) => i >= 0);
    if (keyCards.length) {
      const mx = viewport.clientWidth / 2;
      const my = viewport.clientHeight / 2;
      const gap = (i) => (restCentres[i].x + 0 - mx) ** 2 + (restCentres[i].y + 0 - my) ** 2;
      homeIndex = keyCards.reduce((best, i) => (gap(i) < gap(best) ? i : best), keyCards[0]);
    }
    const homePan = panToCentre(homeIndex);

    // The header's nav and the persona bar belong to the flat canvas, not to
    // the globe, so they're hidden until it exists (style.css).
    const revealChrome = () => {
      gsap.to('.gf-after-continue', { autoAlpha: 1, duration: 0.6, ease: 'power2.out' });
      // Starts the persona badge's entrance (style.css, "Persona bar badge").
      const personaBar = document.getElementById('persona-bar');
      if (personaBar) personaBar.classList.add('is-in');
    };

    if (prefersReducedMotion) {
      // Don't force a decorative, only-manually-dismissable globe state on
      // reduced-motion users — skip straight to the flat, usable page,
      // already resting on the same card the flatten would have landed on.
      gsap.set(tiles, { x: 0, y: 0, rotationY: 0, rotationX: 0, z: 0, scale: 1, '--bow': 0 });
      gsap.set(scene, { x: homePan.x, y: homePan.y });
      gsap.set(tiles[homeIndex], { scale: 1.08 });
      scene.classList.remove('is-sphere');
      if (intro) intro.style.display = 'none';
      revealChrome();
      enableDrag();
      return;
    }

    // Lat/long grid: tiles sit on evenly-spaced rows of latitude, evenly
    // spaced around each row's ring of longitude — the reference globe
    // visibly reads as rows of cards circling the sphere, not a scattered
    // spiral, so the placement math should match that instead of chasing
    // perfectly-even point coverage (a Fibonacci spiral) that looks right
    // in a density render but wrong for a small, countable set of cards.
    // ROWS scales with tile count so the grid stays roughly as wide as it
    // is tall (e.g. 24 tiles -> 4 rows of 6) rather than one axis stretching
    // out as content grows.
    // GSAP composes translate *after* rotation (rotation spins a tile in
    // place around its own center; translate then carries it — unrotated —
    // by (x,y,z) in the parent's 3D space). So the actual sphere shape has
    // to come from the translate offset itself: each tile's offset is its
    // real (px,py,pz) cartesian point on the sphere, not a constant z with
    // rotation alone (that previous approach just spun every tile in place
    // while collapsing them all onto the same point — the "clump" bug).
    // rotationX/Y is then set separately, purely to orient each tile to
    // face outward from the sphere's center, like a globe of photos.
    // Each tile's (px,py,pz) is its fixed point on the unit sphere; placeTile
    // re-derives rotation/depth-shading from whatever (px,pz) it's given, so
    // the same function places tiles once at rest and re-places them every
    // frame during the spin below — only px/pz change (rotating around the
    // vertical axis), py (latitude) never does.
    function placeTile(tile, i, px, py, pz) {
      const rotationY = Math.atan2(px, pz) * (180 / Math.PI);
      const rotationX = -Math.asin(py) * (180 / Math.PI);

      // Position and orientation only — no per-frame shading. Dimming the
      // far side by writing a filter down to every strip each frame is
      // exactly what made this run at 10fps: it's a style recalc plus a
      // repaint across every strip in the scene, 60 times a second. With
      // opaque cards the depth cue comes free instead, from near cards
      // occluding far ones and from perspective making them bigger.
      gsap.set(tile, {
        x: offsets[i].x + px * RADIUS,
        y: offsets[i].y + py * RADIUS,
        z: pz * RADIUS,
        rotationY,
        rotationX,
        scale: SCALE_START,
        opacity: 1
      });
    }

    // Which cards make up the globe: the ones nearest where the grid will
    // come to rest, so every card you see land after the flatten is one
    // that flew there off the ball. The rest sit hidden in their grid slots
    // — all off screen at the landing position — and appear when it
    // finishes. Fewer cards on the ball is also fewer layers for a phone.
    const vcx = viewport.clientWidth / 2;
    const vcy = viewport.clientHeight / 2;
    const landingDist = (i) => (restCentres[i].x + homePan.x - vcx) ** 2 + (restCentres[i].y + homePan.y - vcy) ** 2;
    const slotCount = rows.reduce((sum, row) => sum + row.cols, 0);
    const byLanding = tiles.map((tile, i) => i).sort((a, b) => landingDist(a) - landingDist(b));
    const onSphere = byLanding.slice(0, slotCount);
    const offSphere = byLanding.slice(slotCount).map((i) => tiles[i]);

    // Seat them the way they lie in the grid, so each flies to roughly where
    // it sits on the ball: top grid rows to the top rings, and within a ring
    // left to right across the front. (row + 0.5) keeps every ring strictly
    // inside the latitude cap, so none lands on a pole as an edge-on sliver;
    // odd rings are offset half a card, which is the brickwork.
    onSphere.sort((a, b) => (restCentres[a].y - restCentres[b].y) || (restCentres[a].x - restCentres[b].x));
    const sphereTiles = [];
    const basePoints = [];
    let seated = 0;
    rows.forEach(({ lat, ringRadius, cols }, r) => {
      const py = Math.sin(lat);
      const ring = onSphere.slice(seated, seated + cols).sort((a, b) => restCentres[a].x - restCentres[b].x);
      seated += cols;
      ring.forEach((i, c) => {
        // Front of the globe is theta = 90deg (pz = 1); x grows as theta
        // shrinks, so the middle of the ring goes to the front.
        const theta = Math.PI / 2 + (((cols - 1) / 2 - c + (r % 2) * 0.5) / cols) * Math.PI * 2;
        sphereTiles.push(tiles[i]);
        basePoints.push({ i, px: Math.cos(theta) * ringRadius, py, pz: Math.sin(theta) * ringRadius });
      });
    });

    scene.classList.add('is-sphere');
    gsap.set(offSphere, { autoAlpha: 0 });
    basePoints.forEach(({ i, px, py, pz }) => placeTile(tiles[i], i, px, py, pz));

    // Ambient rotation: spins the whole sphere slowly around its vertical
    // axis, like a globe on a stand, for as long as it's the resting state —
    // matching the reference's constantly-turning card sphere.
    //
    // ONE transform on #scene, not 42 rewritten tiles. Because every tile's
    // offset already pulls it to the grid's center before its sphere
    // position is added, the sphere's center *is* #scene's own center — so
    // rotating #scene about its default origin rotates the globe, and each
    // tile's outward-facing rotation comes along with it. Re-deriving all 42
    // (px,pz) positions per frame instead (what this did before) meant a
    // style recalc across the whole scene every frame and held the globe at
    // ~10fps; the browser can composite the same 3D scene under a single
    // rotating ancestor without touching layout at all.
    const ROTATION_DEG_PER_SEC = 3; // slow, calm drift — full turn in 2min
    const DEG = Math.PI / 180;
    let spinAngle = 0;
    function spinSphere(time, deltaMs) {
      spinAngle += ROTATION_DEG_PER_SEC * (deltaMs / 1000);
      if (glSphere) {
        poseOnBall(bend.value);
        glSphere.draw(spinAngle * DEG, 0, 0);
        return;
      }
      gsap.set(scene, { rotationY: spinAngle });
    }
    gsap.ticker.add(spinSphere);
    // 3deg/s for five minutes is 900deg; the flatten turns the globe back by
    // the short way round, not by every turn it has made.
    const unwoundSpin = () => (((spinAngle % 360) + 540) % 360) - 180;

    // The bent cards (sphere-gl.js). The DOM globe above is placed but kept
    // hidden while the WebGL one paints its card faces, and the WebGL globe
    // then fades in already wrapped round the ball — showing the flat DOM
    // cards first and bending them on screen read as the globe assembling
    // itself. After Continue it flies the cards into the grid too, and the
    // DOM cards take back over once they've landed. Anything that stops the
    // WebGL globe (no WebGL2, a lost context, a start that never comes) shows
    // the DOM globe instead.
    let glSphere = null;
    let glDone = false;           // Continue pressed or GL gave up: no takeover now
    const bend = { value: 1 };
    const showDomGlobe = () => {
      glDone = true;
      scene.style.visibility = '';
    };

    // Each globe card's two resting poses, in the scene's own space (origin
    // at its centre, which is the viewport's before any pan): on the ball,
    // and flat in its grid slot.
    const poses = basePoints.map(({ i, px, py, pz }) => ({
      ball: [px * RADIUS, py * RADIUS, pz * RADIUS, Math.atan2(px, pz), -Math.asin(py)],
      grid: [restCentres[i].x - vcx, restCentres[i].y - vcy]
    }));
    const writePose = (c, x, y, z, ry, rx, scale, b) => {
      const p = glSphere.pose;
      const o = c * glSphere.STRIDE;
      p[o] = x; p[o + 1] = y; p[o + 2] = z; p[o + 3] = ry; p[o + 4] = rx;
      p[o + 5] = tileWidth * scale; p[o + 6] = tileHeight * scale; p[o + 7] = b;
    };
    const poseOnBall = (b) => {
      poses.forEach(({ ball }, c) => writePose(c, ball[0], ball[1], ball[2], ball[3], ball[4], SCALE_START, b));
    };

    if (window.gfSphereGL) {
      scene.style.visibility = 'hidden';
      // A globe that isn't up in 4s isn't coming (fonts that never settle, a
      // GPU that stalls): show the DOM one rather than an empty screen.
      const giveUp = setTimeout(() => { if (!glSphere) showDomGlobe(); }, 4000);
      window.gfSphereGL({
        viewport,
        cards: poses.map(({ ball }, c) => ({ el: tiles[basePoints[c].i], ry: ball[3], rx: ball[4] })),
        gridWidth: tileWidth,
        frontWidth: (tileWidth * SCALE_START * PERSPECTIVE) / (PERSPECTIVE - RADIUS),
        radius: RADIUS,
        perspective: PERSPECTIVE,
        spaceColor: '#12352B',
        onLost: () => {
          // Back to the DOM globe, turned to where the WebGL one had got to.
          gsap.set(scene, { rotationY: spinAngle });
          showDomGlobe();
          if (glSphere) glSphere.destroy();
          glSphere = null;
        }
      }).then((renderer) => {
        clearTimeout(giveUp);
        if (!renderer) { showDomGlobe(); return; }
        if (glDone) { renderer.destroy(); return; }
        glSphere = renderer;
        poseOnBall(1);
        glSphere.draw(spinAngle * DEG, 0, 0);
        gsap.fromTo(glSphere.canvas, { opacity: 0 }, { opacity: 1, duration: 0.6, ease: 'power2.out' });
      }).catch(() => {
        clearTimeout(giveUp);
        showDomGlobe();
      });
    }

    // After Continue, in WebGL: every card lifts off the ball and flies to its
    // grid slot, straightening on the way, while the globe's turn unwinds and
    // the canvas pans onto the home card. The cards nearest the middle of the
    // landing leave first and the rest follow outward, so the grid opens from
    // its centre instead of peeling off the ball row by row. It is a few
    // numbers per card per frame handed to the GPU — no DOM layer moves, which
    // is what keeps it smooth on a phone — and the real cards take over in
    // exactly those slots once it lands.
    const FLIGHT = 1.3;             // one card's flight, s
    const RIPPLE = 0.45;            // extra delay for the card furthest out, s
    const flightEase = gsap.parseEase('power3.inOut');
    const cameraEase = gsap.parseEase('power2.inOut');
    function flyToGrid() {
      const spin0 = unwoundSpin();
      const reach = poses.map(({ grid }) => Math.hypot(grid[0] + homePan.x, grid[1] + homePan.y));
      const furthest = Math.max(...reach) || 1;
      const clock = { t: 0 };
      gsap.to(clock, {
        t: FLIGHT + RIPPLE,
        duration: FLIGHT + RIPPLE,
        ease: 'none',
        onUpdate: () => {
          if (!glSphere) return;
          poses.forEach(({ ball, grid }, c) => {
            const e = flightEase(Math.min(Math.max((clock.t - (RIPPLE * reach[c]) / furthest) / FLIGHT, 0), 1));
            const at = (from, to) => from + (to - from) * e;
            // Straight well before it lands: flat by 55% of the way.
            const unbent = Math.min(e / 0.55, 1);
            writePose(c, at(ball[0], grid[0]), at(ball[1], grid[1]), at(ball[2], 0), at(ball[3], 0), at(ball[4], 0),
              at(SCALE_START, 1), bend.value * (1 - unbent * unbent * (3 - 2 * unbent)));
          });
          const cam = cameraEase(clock.t / (FLIGHT + RIPPLE));
          glSphere.draw(spin0 * (1 - cam) * DEG, homePan.x * cam, homePan.y * cam);
        },
        onComplete: landInGrid
      });
    }

    // The DOM cards take over in the grid the WebGL ones landed in.
    function landInGrid() {
      gsap.set(sphereTiles, { x: 0, y: 0, z: 0, rotationX: 0, rotationY: 0, scale: 1, '--bow': 0 });
      gsap.set(scene, { rotationY: 0, x: homePan.x, y: homePan.y });
      scene.classList.remove('is-sphere');
      gsap.set(offSphere, { autoAlpha: 1 });
      scene.style.visibility = '';
      // Two more frames of the canvas over the DOM grid, so the grid is
      // painted before the canvas goes — a phone can take a frame to.
      const renderer = glSphere;
      glSphere = null;
      if (renderer) requestAnimationFrame(() => requestAnimationFrame(() => renderer.destroy()));
      gsap.to(tiles[homeIndex], { scale: 1.08, duration: 0.5, ease: 'power2.out' });
      revealChrome();
      enableDrag();
    }

    // The globe is the resting state — it does NOT auto-flatten on its own.
    // This timeline stays paused until "Continue" explicitly plays it;
    // moving the mouse, hovering, or just waiting never advances it (it
    // keeps spinning either way). It is the DOM flatten, used only when the
    // WebGL globe isn't running (flyToGrid above is the usual one).
    const introDuration = 1.6;
    const introTl = gsap.timeline({ paused: true });
    introTl.to(sphereTiles, {
      x: 0, y: 0, rotationY: 0, rotationX: 0, z: 0, scale: 1,
      // The bow shading goes with the sphere: a card sitting flat in the
      // grid shouldn't still look like a slice of a globe.
      opacity: 1, '--bow': 0,
      duration: introDuration,
      // `amount`, not a per-tile `each`: the stagger is spread across a
      // fixed 0.6s however many cards there are. A per-tile 0.02 meant the
      // flatten quietly grew to 3.3s when the globe went from 42 cards to
      // 84 — and the drag handler only wakes up when it finishes.
      stagger: { amount: 0.6 },
      ease: 'power3.inOut',
      onComplete: () => {
        scene.classList.remove('is-sphere');
        gsap.set(offSphere, { autoAlpha: 1 });
        revealChrome();
        enableDrag();
      }
    }, 0);
    // The pan travels WITH the flatten, so the globe unfolds into a grid
    // that is already centred on homeIndex. Panning after the cards had
    // landed (what snapping on enableDrag did) read as a second, unasked-for
    // camera move once the animation looked finished.
    introTl.to(scene, {
      rotationY: 0,
      x: homePan.x,
      y: homePan.y,
      duration: introDuration,
      ease: 'power3.inOut'
    }, 0);
    // Lifted after the stagger tail (introDuration + 0.6) so this doesn't
    // fight the flatten's own scale:1 on the same element.
    introTl.to(tiles[homeIndex], {
      scale: 1.08,
      duration: 0.5,
      ease: 'power2.out'
    }, introDuration + 0.65);
    if (intro) {
      introTl.to(intro, {
        opacity: 0,
        duration: 0.6,
        onComplete: () => { intro.style.display = 'none'; }
      }, introDuration * 0.6);
    }

    if (continueBtn) {
      continueBtn.addEventListener('click', () => {
        // Stop the per-frame spin before the flatten tween takes over —
        // both write rotationY to #scene via GSAP, so leaving the ticker
        // running would fight the tween every frame (the same class of bug
        // as the raw-style/GSAP transform clash documented below for
        // #scene's pan+zoom).
        gsap.ticker.remove(spinSphere);
        glDone = true; // a WebGL globe still painting its faces stays out now
        if (!glSphere) {
          scene.style.visibility = '';
          gsap.set(scene, { rotationY: unwoundSpin() });
          introTl.play();
          return;
        }
        if (intro) {
          gsap.to(intro, {
            autoAlpha: 0,
            duration: 0.5,
            ease: 'power2.out',
            onComplete: () => { intro.style.display = 'none'; }
          });
        }
        flyToGrid();
      }, { once: true });
    }

    // --- Click-and-drag pan + focus zoom, wired once the intro settles ---
    function enableDrag() {
      const refreshCursor = initCanvasCursor(viewport);
      // The flat canvas keeps one raster through the drag zoom: without this a
      // browser may re-draw the whole grid at each new scale, frame after
      // frame, while it pulls back — what a phone feels as a stutter.
      scene.style.willChange = 'transform';
      const limitX = panLimit.x;
      const limitY = panLimit.y;
      const clamp = clampPan;

      // panX/panY is where the grid *is*; targetX/targetY is where the
      // pointer has asked it to be. A single loop eases the one toward the
      // other, which is the whole smoothing model: the grid trails the
      // cursor slightly instead of snapping to it frame for frame, and a
      // release just hands the loop a target further out and lets the same
      // easing carry it there. It replaces a 1:1 pan plus a separate
      // velocity tween that re-added its own offset every frame — two
      // motion models on one property, which is what made it feel jittery.
      // Start from wherever the flatten left the canvas, not from zero: it
      // lands panned onto the home card, and assuming zero here would make
      // the first drag jump by that offset.
      let panX = Number(gsap.getProperty(scene, 'x')) || 0;
      let panY = Number(gsap.getProperty(scene, 'y')) || 0;
      let targetX = panX, targetY = panY;
      let dragging = false, lastX = 0, lastY = 0, velX = 0, velY = 0;
      let travelled = 0, following = false;
      // Whether the canvas is currently pulled back for a drag, so the tween
      // that restores it only runs if there was one.
      let pressing = false;
      // Set on release when the gesture was a drag, and cleared by the one
      // click it suppresses — see the click listener at the end of this
      // function for why it isn't just read off `travelled`.
      let suppressClick = false;

      // Fraction of the remaining gap closed per 60Hz frame. follow() rescales
      // it by the real frame time, so a 120 or 144Hz screen glides at the same
      // speed instead of snapping twice as hard.
      const FOLLOW = 0.16;
      const THROW = 9;      // frames' worth of release velocity to coast on
      // How far the canvas pulls back while you drag: 0.6 shows nearly three
      // times the area, enough to see where you're heading while the cards
      // stay readable. The one knob for it — lower shows more. With motion
      // reduced the canvas pans without the camera move.
      const DRAG_ZOOM = prefersReducedMotion ? 1 : 0.6;
      // The zoom is its own tweened value, applied with the pan in one
      // gsap.set (applyPan) rather than tweened on #scene directly, because the
      // pan has to be multiplied by it — see applyPan.
      const zoom = { s: 1 };
      // Travel, in px, below which a gesture is a tap on a card rather than a
      // drag of the canvas. pages.js uses the same number and the same
      // accumulate-every-move measure, so the two always agree.
      const TAP_SLOP = 10;

      // Everything that touches #scene's transform must go through GSAP
      // (gsap.set/.to), never a raw `scene.style.transform =` assignment —
      // GSAP caches an element's transform state internally, and a plain
      // style write bypasses that cache. Mixing the two means the next
      // GSAP tween (e.g. the drag zoom below) overwrites the pan position
      // with its own stale x/y, and the next pan overwrites GSAP's scale —
      // exactly the erratic, fighting-itself movement this was producing.
      //
      // panX/panY are in unzoomed canvas px and the translate is scaled with
      // the zoom. #scene scales about its own centre, so an unscaled translate
      // would drift the view outward as it zooms — the further you had
      // panned, the further the card under the middle of the screen slid
      // away. Scaled, the same card stays centred at any zoom.
      const applyPan = () => gsap.set(scene, { x: panX * zoom.s, y: panY * zoom.s, scale: zoom.s });

      // Centre a card and lift it. panToCentre clamps, so cards near the
      // canvas edge settle as close to centre as the pan limits allow rather
      // than dragging the canvas out past its own edge.
      const snapTo = (i) => {
        const to = panToCentre(i);
        targetX = to.x;
        targetY = to.y;
        tiles.forEach((tile, k) => {
          gsap.to(tile, { scale: k === i ? 1.08 : 1, duration: 0.5, ease: 'power2.out' });
        });
        startFollow();
      };

      // Glide to the card nearest the current view that links to `url`, the
      // way a drag lands: pull back, travel, come down onto it. Returns false
      // when no card links there, so the persona picker can follow the link
      // instead. Nearest, because each card appears several times over.
      const withoutSlash = (u) => String(u).replace(/\/+$/, '');
      const focusLink = (url) => {
        let best = -1;
        let bestDist = Infinity;
        tiles.forEach((tile, i) => {
          const detail = tile.querySelector('.card-detail');
          if (!detail || withoutSlash(detail.dataset.link) !== withoutSlash(url)) return;
          const to = panToCentre(i);
          const dist = (to.x - panX) ** 2 + (to.y - panY) ** 2;
          if (dist < bestDist) { bestDist = dist; best = i; }
        });
        if (best < 0) return false;
        // No dip for a card that's already in the middle, or with motion off.
        if (bestDist > 100 && !prefersReducedMotion) {
          gsap.timeline()
            .to(zoom, { s: DRAG_ZOOM, duration: 0.5, ease: 'power3.out', overwrite: true })
            .to(zoom, { s: 1, duration: 0.9, ease: 'power2.inOut' }, 0.4);
        }
        snapTo(best);
        return true;
      };

      function follow(time, deltaMs) {
        const k = 1 - Math.pow(1 - FOLLOW, Math.min(deltaMs, 50) / (1000 / 60));
        panX += (targetX - panX) * k;
        panY += (targetY - panY) * k;
        applyPan();
        // Settled: land exactly on target and stop the loop rather than
        // easing forever on sub-pixel remainders. Not while the zoom is still
        // coming back in, though — applyPan is what draws it.
        if (!dragging && !gsap.isTweening(zoom) && Math.abs(targetX - panX) < 0.4 && Math.abs(targetY - panY) < 0.4) {
          panX = targetX;
          panY = targetY;
          applyPan();
          stopFollow();
        }
      }
      function startFollow() {
        if (following) return;
        following = true;
        gsap.ticker.add(follow);
      }
      function stopFollow() {
        if (!following) return;
        following = false;
        gsap.ticker.remove(follow);
        // The canvas moved under a pointer that didn't: whatever is beneath
        // it now (a card, or the gap between two) decides the cursor.
        if (refreshCursor) refreshCursor();
      }

      const onPointerDown = (e) => {
        // The persona bar is fixed chrome sitting over the canvas, not a
        // drag surface. Starting a gesture there captures the pointer, and
        // capture retargets the click to the capturing element — which is
        // why its two links did nothing when pressed. Same for its scrim,
        // whose click has to reach it to close the picker.
        if (e.target.closest && e.target.closest('#persona-bar, #persona-scrim')) return;

        dragging = true;
        travelled = 0;
        pressing = false;
        lastX = e.clientX;
        lastY = e.clientY;
        velX = 0;
        velY = 0;
        // Capture is taken in onPointerMove, once the gesture is a drag, not
        // here: a mouse press captured on pointerdown makes the click land on
        // the viewport instead of the card's link, so cards did nothing on PC
        // (touch taps are unaffected). ponytail: tap = no capture.
        startFollow();
      };

      const onPointerMove = (e) => {
        if (!dragging) return;
        const dx = e.clientX - lastX;
        const dy = e.clientY - lastY;
        travelled += Math.abs(dx) + Math.abs(dy);
        // Pull the canvas back only once this is actually a drag. Doing it on
        // press meant a plain click on a card shrank the whole canvas and
        // sprang it back before the card's pop-up appeared — a visible
        // flinch under the thing you just clicked.
        if (!pressing && travelled > TAP_SLOP) {
          pressing = true;
          // Capture keeps the drag alive if the cursor leaves the element and
          // gives us pointercancel when the OS takes the touch away.
          if (e.pointerId != null && viewport.setPointerCapture) {
            try { viewport.setPointerCapture(e.pointerId); } catch (err) { /* not fatal */ }
          }
          gsap.to(zoom, { s: DRAG_ZOOM, duration: 0.7, ease: 'power3.out', overwrite: true });
        }
        // Screen px to canvas px: zoomed out, the canvas still tracks the
        // pointer exactly on screen, which covers more of it per swipe.
        targetX = clamp(targetX + dx / zoom.s, limitX);
        targetY = clamp(targetY + dy / zoom.s, limitY);
        velX = dx / zoom.s;
        velY = dy / zoom.s;
        lastX = e.clientX;
        lastY = e.clientY;
      };

      const onPointerUp = (e) => {
        if (!dragging) return;
        dragging = false;
        const dragged = travelled > TAP_SLOP;
        suppressClick = dragged;
        if (e && e.pointerId != null && viewport.releasePointerCapture) {
          try { viewport.releasePointerCapture(e.pointerId); } catch (err) { /* not fatal */ }
        }

        // A tap is not a gesture on the canvas — it belongs to the card under
        // it. Leave the canvas exactly where it is so the pop-up opens over a
        // still frame instead of over a canvas re-centring itself.
        if (!dragged) return;

        // Throw, then snap, as one movement: project where the release
        // would have coasted to, pick the card nearest that point, and make
        // centring *that* the target. Snapping only once the coast had
        // already stopped would read as a second, separate lurch.
        const coastX = clamp(targetX + velX * THROW, limitX);
        const coastY = clamp(targetY + velY * THROW, limitY);
        snapTo(nearestAt(coastX, coastY));
        pressing = false;
        // In-out, and longer than the pan's settle: the canvas lands on the
        // card first and the camera comes down onto it, rather than the zoom
        // and the pan racing each other there.
        gsap.to(zoom, { s: 1, duration: 0.9, ease: 'power2.inOut', overwrite: true });
      };

      viewport.addEventListener('pointerdown', onPointerDown);
      viewport.addEventListener('pointermove', onPointerMove);
      viewport.addEventListener('pointerup', onPointerUp);
      viewport.addEventListener('pointercancel', onPointerUp);

      // A drag that happens to start and end on a card must not also activate
      // it — without this, panning by grabbing a card opens that card on
      // release, on touch especially.
      //
      // Bound to the viewport rather than to #scene: onPointerDown captures
      // the pointer (so a drag survives the cursor leaving the card), and
      // pointer capture retargets the click that follows to the capturing
      // element — by then #scene is not in the event's path at all, so a
      // listener there never ran.
      //
      // And it consumes a flag rather than reading `travelled` directly:
      // `travelled` is only reset by the next pointerdown, so after any drag
      // it stayed over the threshold and went on suppressing every later
      // click that didn't come from a pointer — which is exactly what
      // activating a card from the keyboard is.
      viewport.addEventListener('click', (e) => {
        // The persona bar and its scrim live inside this section but are fixed
        // chrome, never a drag surface — onPointerDown ignores presses there
        // for the same reason. They must be exempt here too: a drag whose
        // click never arrives (a release outside the section, a cancelled
        // touch) leaves suppressClick set, and the next click would be one of
        // theirs. This runs in the capture phase and calls stopPropagation, so
        // that click reached neither the link nor its own handler — the bar
        // simply stopped responding until something else cleared the flag.
        if (e.target.closest && e.target.closest('#persona-bar, #persona-scrim')) return;
        if (!suppressClick) return;
        suppressClick = false;
        e.preventDefault();
        e.stopPropagation();
      }, true);

      // Only show the grab cursor once dragging actually does something —
      // showing it during the auto-playing intro would promise an
      // interaction that isn't wired up yet. With a mouse the canvas cursor
      // replaces it (has-custom-cursor wins in style.css); this stays for
      // anything initCanvasCursor declines.
      viewport.classList.add('cursor-grab', 'active:cursor-grabbing');

      initPersonaPicker(focusLink);

      // No snap on arrival: the flatten already landed centred on homeIndex
      // and lifted it. Snapping here would re-pan a canvas that is already
      // where it should be.
    }
  }

  /**
   * The flat canvas's own cursor: a disc that trails the pointer, showing the
   * move arrows over open canvas, "View" over a card, and shrinking while held
   * for a drag. Mouse and pen only — a touch has no cursor to replace, and a
   * touch-first device would be left with a disc parked where it last tapped.
   *
   * One loop on GSAP's ticker draws it, every frame, from the real frame
   * time. Tweening toward each pointermove (quickTo, which this used before)
   * restarts an ease on every event, and mouse events don't arrive in step
   * with frames — that restart-per-event is the stutter you could feel.
   *   - Position: exponential smoothing. Same glide at 60, 120 or 144Hz.
   *   - Size: a spring (0.5s, bounce 0.2). A state change that interrupts
   *     another carries its velocity through instead of restarting.
   *   - Stretch: the fill elongates along the direction of travel with speed,
   *     and the glyph leads it toward the pointer, so it reads as a soft
   *     thing being pulled rather than a sticker being moved.
   * Colour, icon and label changes are CSS transitions off data-state
   * (style.css) on elements this loop never writes to.
   *
   * Returns a refresh function for when the canvas moves under a still
   * pointer, or undefined when there is no custom cursor.
   */
  function initCanvasCursor(viewport) {
    const cursor = document.getElementById('canvas-cursor');
    if (!cursor || !window.matchMedia('(hover: hover) and (pointer: fine)').matches) return undefined;
    const fill = cursor.querySelector('.canvas-cursor__fill');
    const glyph = cursor.querySelector('.canvas-cursor__glyph');
    cursor.hidden = false;

    // Disc size per state. Hidden isn't 0: it shrinks as it fades out, and
    // grows back from there with the spring's overshoot when it returns.
    const SIZE = { hidden: 0.4, move: 1, card: 1.25, press: 0.7 };
    const FOLLOW = 16;          // per second; higher trails less
    const SPRING_DURATION = 0.5;
    const SPRING_BOUNCE = 0.2;
    const STIFFNESS = Math.pow((2 * Math.PI) / SPRING_DURATION, 2);
    const DAMPING = ((1 - SPRING_BOUNCE) * 4 * Math.PI) / SPRING_DURATION;
    const MAX_STRETCH = 0.22;   // at ~1800px/s and above
    const MAX_LEAD = 9;         // px the glyph can get ahead of the fill

    let pressed = false;
    let lastX = -1;
    let lastY = -1;
    let x = 0, y = 0;                  // where the disc is drawn
    let size = SIZE.hidden, sizeV = 0;
    let stretch = 0, angle = 0;
    let running = false;

    const lead = (d) => Math.max(-MAX_LEAD, Math.min(MAX_LEAD, d * 0.2));

    function frame(time, deltaMs) {
      // Clamped so a frame after a hidden tab can't fling the spring.
      const dt = Math.min(deltaMs, 50) / 1000;
      if (!dt) return;
      const target = SIZE[cursor.dataset.state];
      const prevX = x;
      const prevY = y;

      if (prefersReducedMotion) {
        // The disc without the motion: under the pointer, no trail, no
        // bounce, no stretch. The state crossfades in CSS still run.
        x = lastX; y = lastY; size = target; sizeV = 0;
      } else {
        const k = 1 - Math.exp(-FOLLOW * dt);
        x += (lastX - x) * k;
        y += (lastY - y) * k;
        sizeV += (STIFFNESS * (target - size) - DAMPING * sizeV) * dt;
        size += sizeV * dt;
        const vx = (x - prevX) / dt;
        const vy = (y - prevY) / dt;
        const speed = Math.hypot(vx, vy);
        stretch += (Math.min(speed / 8000, MAX_STRETCH) - stretch) * (1 - Math.exp(-20 * dt));
        // Keep the last heading once it's barely moving, or the axis spins
        // on sub-pixel noise while the stretch relaxes.
        if (speed > 40) angle = Math.atan2(vy, vx) * (180 / Math.PI);
      }

      cursor.style.transform = `translate3d(${x}px, ${y}px, 0)`;
      // rotate(a) scale() rotate(-a) stretches along the heading without
      // turning the disc, so its drop shadow keeps falling downward.
      fill.style.transform = `rotate(${angle}deg) scale(${size * (1 + stretch)}, ${size * (1 - stretch * 0.6)}) rotate(${-angle}deg)`;
      glyph.style.transform = `translate3d(${lead(lastX - x)}px, ${lead(lastY - y)}px, 0) scale(${size})`;

      const settled = Math.abs(lastX - x) < 0.05 && Math.abs(lastY - y) < 0.05 &&
        Math.abs(target - size) < 0.0005 && Math.abs(sizeV) < 0.0005 && stretch < 0.0005;
      if (settled) {
        gsap.ticker.remove(frame);
        running = false;
      }
    }

    const wake = () => {
      if (running) return;
      running = true;
      gsap.ticker.add(frame);
    };

    // Only the open canvas gets the disc. Over the header, the persona bar,
    // the menu or the pop-up (all of which sit outside the section, or are
    // real buttons inside it) the native cursor comes back.
    const stateFor = (target) => {
      if (!target || !viewport.contains(target) || target.closest('#persona-bar, #persona-scrim')) return 'hidden';
      if (pressed) return 'press';
      return target.closest('.tile') ? 'card' : 'move';
    };

    const setState = (state) => {
      if (cursor.dataset.state === state) return;
      // Out of hidden, appear under the pointer rather than gliding in from
      // wherever it was last seen.
      if (cursor.dataset.state === 'hidden') {
        x = lastX;
        y = lastY;
        stretch = 0;
      }
      if (state !== 'hidden') viewport.classList.add('has-custom-cursor');
      cursor.dataset.state = state;
      wake();
    };

    const refresh = () => {
      if (lastX < 0) return; // no pointer seen yet: nothing to stand in for
      setState(stateFor(document.elementFromPoint(lastX, lastY)));
    };

    window.addEventListener('pointermove', (e) => {
      if (e.pointerType === 'touch') return;
      lastX = e.clientX;
      lastY = e.clientY;
      setState(stateFor(e.target));
      wake();
    }, { passive: true });

    window.addEventListener('pointerdown', (e) => {
      if (e.pointerType === 'touch') return;
      pressed = true;
      refresh();
    });
    // pages.js opens a card's pop-up on this same pointerup, earlier in the
    // bubble path, so refresh already finds the dialog under the pointer.
    window.addEventListener('pointerup', () => {
      pressed = false;
      refresh();
    });

    // Opened from the keyboard or closed by Escape or the backdrop, the
    // pop-up changes what's under a pointer that never moved.
    const dialog = document.getElementById('card-dialog');
    if (dialog) new MutationObserver(refresh).observe(dialog, { attributes: true, attributeFilter: ['open'] });

    document.documentElement.addEventListener('mouseleave', () => setState('hidden'));

    return refresh;
  }

  /**
   * The persona bar's two pickers (markup and choices: front-page.php; look:
   * style.css "Persona picker"). A pill toggles its stack, and data-open on
   * the bar is the whole state — CSS does every bit of the showing and
   * hiding from it. The scrim and Escape close it.
   *
   * focusLink(url) is enableDrag's: it glides the canvas to a card linking
   * there, or returns false when none does.
   */
  function initPersonaPicker(focusLink) {
    const bar = document.getElementById('persona-bar');
    const scrim = document.getElementById('persona-scrim');
    if (!bar || !scrim) return;
    const pills = Array.from(bar.querySelectorAll('[data-picker]'));
    const valueOf = (picker) => bar.querySelector(`[data-picker="${picker}"] [data-value]`);

    const setOpen = (picker) => {
      bar.dataset.open = picker;
      scrim.classList.toggle('is-open', picker !== '');
      pills.forEach((pill) => pill.setAttribute('aria-expanded', String(pill.dataset.picker === picker)));
    };

    pills.forEach((pill) => {
      pill.addEventListener('click', (e) => {
        const opening = bar.dataset.open !== pill.dataset.picker;
        setOpen(opening ? pill.dataset.picker : '');
        // From the keyboard (a click with no pointer behind it), move focus
        // to the current choice — the stack sits above the pill in the page
        // but after nothing in tab order you'd think to try.
        if (opening && e.detail === 0) {
          const menu = document.getElementById(pill.getAttribute('aria-controls'));
          const current = menu && menu.querySelector('ul:not([hidden]) [aria-current="true"]');
          if (current) current.focus();
        }
      });
    });

    scrim.addEventListener('click', () => setOpen(''));
    document.addEventListener('keydown', (e) => {
      if (e.key !== 'Escape' || !bar.dataset.open) return;
      const pill = bar.querySelector(`[data-picker="${bar.dataset.open}"]`);
      setOpen('');
      pill.focus();
    });

    const markCurrent = (option, siblings) => {
      siblings.forEach((o) => o.setAttribute('aria-current', String(o === option)));
    };

    // Updates the bar to show `option` as the current topic. It does not
    // navigate: what happens next differs by who asked. Returns the option so
    // callers can read its href.
    const chooseTopic = (option) => {
      markCurrent(option, option.closest('ul').querySelectorAll('.persona-option'));
      valueOf('topic').textContent = option.textContent.trim();
      setOpen('');
      return option;
    };

    const personaOptions = bar.querySelectorAll('[data-persona]');
    personaOptions.forEach((option) => {
      option.addEventListener('click', () => {
        markCurrent(option, personaOptions);
        valueOf('who').textContent = option.textContent.trim();
        // Each persona has its own topics: show that list, and go to its
        // current one.
        let start = null;
        bar.querySelectorAll('[data-topics-for]').forEach((list) => {
          list.hidden = list.dataset.topicsFor !== option.dataset.persona;
          if (!list.hidden) start = list.querySelector('[aria-current="true"]') || list.querySelector('.persona-option');
        });
        // Saying who you are shouldn't throw you onto another page. It swaps
        // the topics and glides the canvas to that persona's starting card,
        // so the answer visibly lands while you stay where you are. Choosing
        // a topic is the deliberate act, and that one navigates.
        if (start) {
          chooseTopic(start);
          focusLink(start.href);
        } else {
          setOpen('');
        }
      });
    });

    bar.querySelectorAll('[data-topics-for] .persona-option').forEach((option) => {
      // These are plain links to real pages: update the bar, then let the
      // browser follow the href. Previously a matching card on the canvas
      // cancelled the navigation and only re-centred the scene, which looked
      // like nothing at all whenever that card was already in the middle.
      option.addEventListener('click', () => chooseTopic(option));
    });
  }

  // Global Scroll Reveals
  const revealElements = document.querySelectorAll('.reveal-up');
  revealElements.forEach((el) => {
    gsap.to(el, {
      scrollTrigger: {
        trigger: el,
        start: 'top 85%',
        toggleActions: 'play none none none'
      },
      opacity: 1,
      y: 0,
      duration: 0.8,
      ease: 'power2.out'
    });
  });

  // Staggered Cards (e.g. Highlight Cards)
  const staggerContainers = document.querySelectorAll('.stagger-container');
  staggerContainers.forEach(container => {
    const items = container.querySelectorAll('.stagger-item');
    gsap.from(items, {
      scrollTrigger: {
        trigger: container,
        start: 'top 80%',
      },
      y: 30,
      opacity: 0,
      duration: 0.6,
      stagger: 0.1,
      ease: 'power2.out'
    });
  });

  // Admissions Connecting Line (Admissions Page)
  const stepperLine = document.querySelector('.stepper-line-fill');
  if (stepperLine) {
    gsap.to(stepperLine, {
      scrollTrigger: {
        trigger: '.stepper-container',
        start: 'top center',
        end: 'bottom center',
        scrub: 1
      },
      width: '100%',
      ease: 'none'
    });
  }
});
