/**
 * Behaviour for the ported template-*.php pages, plus the card pop-up the
 * homepage tiles use.
 *
 * No GSAP, no library: native <dialog> and native scroll-snap do all of it, so
 * nothing here depends on the CDN copy of GSAP arriving. Every initialiser
 * returns immediately when its markup isn't on the page, which is why this one
 * file can be loaded everywhere.
 */
(function () {
  'use strict';

  /* ------------------------------------------------------------------
   * Tabs (Programs page)
   * ---------------------------------------------------------------- */
  function initTabs() {
    var tablist = document.querySelector('[role="tablist"]');
    if (!tablist) return;

    var tabs = Array.prototype.slice.call(tablist.querySelectorAll('[role="tab"]'));
    if (!tabs.length) return;

    var select = function (tab, focus) {
      tabs.forEach(function (t) {
        var active = t === tab;
        t.setAttribute('aria-selected', active ? 'true' : 'false');
        t.setAttribute('tabindex', active ? '0' : '-1');
        var panel = document.getElementById(t.getAttribute('aria-controls'));
        if (panel) panel.hidden = !active;
      });
      if (focus) tab.focus();
    };

    tabs.forEach(function (tab, i) {
      tab.addEventListener('click', function () { select(tab, false); });
      tab.addEventListener('keydown', function (e) {
        var next = null;
        if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
        else if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
        else if (e.key === 'Home') next = tabs[0];
        else if (e.key === 'End') next = tabs[tabs.length - 1];
        if (next) {
          e.preventDefault();
          select(next, true);
        }
      });
    });
  }

  /* ------------------------------------------------------------------
   * Testimonials carousel — the track scroll-snaps on its own, the buttons
   * only nudge it by one card.
   * ---------------------------------------------------------------- */
  function initCarousel() {
    document.querySelectorAll('[data-carousel]').forEach(function (wrap) {
      var track = wrap.querySelector('.carousel');
      if (!track) return;

      var go = function (dir) {
        var card = track.firstElementChild;
        var step = card ? card.getBoundingClientRect().width + 24 : track.clientWidth;
        track.scrollBy({ left: dir * step, behavior: 'smooth' });
      };

      var prev = wrap.querySelector('[data-carousel-prev]');
      var next = wrap.querySelector('[data-carousel-next]');
      if (prev) prev.addEventListener('click', function () { go(-1); });
      if (next) next.addEventListener('click', function () { go(1); });

      // One card means nothing to page through.
      var nav = wrap.querySelector('[data-carousel-nav]');
      if (nav && track.children.length < 2) nav.hidden = true;
    });
  }

  /* ------------------------------------------------------------------
   * Gallery lightbox — native <dialog>.
   * ---------------------------------------------------------------- */
  function initLightbox() {
    var dialog = document.getElementById('lightbox');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    var img = dialog.querySelector('img');
    var BLANK = img.getAttribute('src');
    var caption = dialog.querySelector('p');

    document.addEventListener('click', function (e) {
      var tile = e.target.closest('[data-full]');
      if (tile && tile.dataset.full) {
        img.src = tile.dataset.full;
        img.alt = tile.dataset.caption || '';
        if (caption) caption.textContent = tile.dataset.caption || '';
        dialog.showModal();
        return;
      }
      if (dialog.open && (e.target === dialog || e.target.closest('[data-close]'))) {
        dialog.close();
      }
    });

    dialog.addEventListener('close', function () { img.src = BLANK; });
  }

  /* ------------------------------------------------------------------
   * Card pop-up
   *
   * A card carrying a description opens here instead of navigating, so a
   * visitor can read what something actually is before deciding to go
   * anywhere. Used by the homepage tiles; any other card that carries a
   * .card-detail and data-card-detail gets it for free.
   *
   * The copy is read out of a hidden element inside the card rather than a
   * data- attribute, so quotes and line breaks survive untouched.
   *
   * Opened from the pointer gesture, not from `click`. The homepage canvas
   * calls setPointerCapture() on its viewport the moment you press a card
   * (animations.js, so a drag survives the cursor leaving the element), and
   * that retargets both `pointerup` and the `click` after it to the viewport
   * — by the time a click arrives, e.target is the whole hero section and the
   * card is nowhere in the event path. So the card is taken from where the
   * press *started*, and the gesture's travel decides whether it was a tap on
   * a card or a drag across the canvas. `click` is still handled as well, for
   * keyboard activation and for cards on pages with no canvas.
   * ---------------------------------------------------------------- */
  function initCardDialog() {
    var dialog = document.getElementById('card-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    var image = dialog.querySelector('.card-dialog__image');
    var BLANK = image.getAttribute('src');
    var kicker = dialog.querySelector('.card-dialog__kicker');
    var title = dialog.querySelector('.card-dialog__title');
    var date = dialog.querySelector('.card-dialog__date');
    var text = dialog.querySelector('.card-dialog__text');
    var link = dialog.querySelector('.card-dialog__link');

    function fill(el, value) {
      el.textContent = value || '';
      el.hidden = !value;
    }

    function open(card) {
      var detail = card.querySelector('.card-detail');
      if (!detail) return false;

      fill(kicker, detail.dataset.kicker);
      fill(date, detail.dataset.date);
      title.textContent = detail.dataset.title || '';
      text.textContent = detail.textContent.trim();

      image.hidden = !detail.dataset.full;
      image.src = detail.dataset.full || BLANK;

      link.hidden = !detail.dataset.link;
      link.href = detail.dataset.link || '#';

      dialog.showModal();
      return true;
    }

    // Same threshold and the same accumulate-every-move measure the canvas
    // drag uses, so the two agree on where a tap stops being a tap.
    var DRAG_SLOP = 10;
    var card = null, lastX = 0, lastY = 0, travelled = 0, openedAt = -1e9;

    document.addEventListener('pointerdown', function (e) {
      card = e.target.closest ? e.target.closest('[data-card-detail]') : null;
      lastX = e.clientX;
      lastY = e.clientY;
      travelled = 0;
    }, true);

    document.addEventListener('pointermove', function (e) {
      if (!card) return;
      travelled += Math.abs(e.clientX - lastX) + Math.abs(e.clientY - lastY);
      lastX = e.clientX;
      lastY = e.clientY;
    }, true);

    document.addEventListener('pointerup', function (e) {
      var pressed = card;
      card = null;
      if (!pressed || travelled > DRAG_SLOP) return; // that was a drag
      if (open(pressed)) openedAt = e.timeStamp;
    }, true);

    document.addEventListener('pointercancel', function () { card = null; }, true);

    document.addEventListener('click', function (e) {
      // The click that trails the pointerup we just handled.
      if (e.timeStamp - openedAt < 700) return;

      var clicked = e.target.closest('[data-card-detail]');
      if (clicked) {
        open(clicked);
        return;
      }

      // The backdrop and the close button both dismiss. Esc is native.
      if (dialog.open && (e.target === dialog || e.target.closest('[data-close]'))) {
        dialog.close();
      }
    });

    dialog.addEventListener('close', function () { image.src = BLANK; });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initTabs();
    initCarousel();
    initLightbox();
    initCardDialog();
  });
})();
