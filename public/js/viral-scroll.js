/* ==========================================================
   KalakarBharat — Viral Scroll FX
   Progress beam · marquee scroll boost
   blur-in reveals · word-by-word hero reveal
   Respects prefers-reduced-motion. No dependencies.
   ========================================================== */
(function () {
  'use strict';

  var prm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var clamp = function (v, min, max) { return Math.max(min, Math.min(max, v)); };

  /* ----------------------------------------------------------
     1 · Word-by-word reveal (opt-in via .viral-word-reveal)
     Splits text nodes + inline elements (.hl, emoji words) into
     .wword spans, staggers them, then adds .is-in.
     Optional: data-reveal-delay="1500" (ms) to wait for the
     loading screen, data-word-stagger="90" to tune the cadence.
     ---------------------------------------------------------- */
  function initWordReveal() {
    document.querySelectorAll('.viral-word-reveal').forEach(function (el) {
      if (el.dataset.wordSplit) return;
      el.dataset.wordSplit = '1';

      var stagger = parseInt(el.dataset.wordStagger || '90', 10);
      var idx = 0;

      var makeWord = function (content) {
        var w = document.createElement('span');
        w.className = 'wword';
        var inner = document.createElement('span');
        if (typeof content === 'string') inner.textContent = content;
        else inner.appendChild(content);
        w.appendChild(inner);
        w.style.transitionDelay = (idx * stagger) + 'ms';
        idx++;
        return w;
      };

      var frag = document.createDocumentFragment();
      Array.from(el.childNodes).forEach(function (node) {
        if (node.nodeType === Node.TEXT_NODE) {
          node.textContent.split(/(\s+)/).forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) frag.appendChild(document.createTextNode(' '));
            else frag.appendChild(makeWord(part));
          });
        } else if (node.nodeName === 'BR') {
          frag.appendChild(node); // keep line breaks
        } else {
          frag.appendChild(makeWord(node)); // whole element (e.g. .hl highlight) = one word
        }
      });
      el.innerHTML = '';
      el.appendChild(frag);

      var delay = parseInt(el.dataset.revealDelay || '0', 10);
      setTimeout(function () { el.classList.add('is-in'); }, delay + 60);
    });
  }

  if (prm) {
    document.querySelectorAll('.viral-word-reveal').forEach(function (el) {
      el.classList.add('is-in'); // CSS reduce block shows everything instantly
    });
  } else {
    initWordReveal();
  }

  /* ----------------------------------------------------------
     2 · Blur-in reveals (.reveal-blur)
     ---------------------------------------------------------- */
  var blurEls = document.querySelectorAll('.reveal-blur');
  if (blurEls.length) {
    if ('IntersectionObserver' in window && !prm) {
      var blurIO = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) { e.target.classList.add('is-visible'); blurIO.unobserve(e.target); }
        });
      }, { threshold: 0.12 });
      blurEls.forEach(function (el) { blurIO.observe(el); });
    } else {
      blurEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
  }

  /* ----------------------------------------------------------
     3 · Progress beam + marquee boost
     One rAF loop drives both.
     ---------------------------------------------------------- */
  var beam = null;
  var tracks = [];
  var half = 0;
  var pos = 0;          // marquee position (px, rendered as -pos)
  var dir = 1;          // last scroll direction (hysteresis)
  var vel = 0;          // smoothed scroll velocity (px/frame)
  var lastY = window.scrollY;
  var lastTime = performance.now();

  if (!prm) {
    // Progress beam (created here so pages without it are unaffected if JS dies)
    beam = document.createElement('div');
    beam.className = 'viral-progress';
    beam.setAttribute('aria-hidden', 'true');
    document.body.insertBefore(beam, document.body.firstChild);

    // Marquee tracks: pause CSS animation, take over with velocity-aware scroll.
    // Loop distance = total/2; only take over when the content is genuinely
    // duplicated (second half width == first half), otherwise keep the CSS loop.
    var measureTrack = function (t) {
      var kids = Array.prototype.slice.call(t.children);
      if (kids.length < 2) return 0;
      var gap = parseFloat(getComputedStyle(t).columnGap || getComputedStyle(t).gap) || 0;
      var total = 0;
      kids.forEach(function (k) { total += k.getBoundingClientRect().width + gap; });
      var halfDist = total / 2;
      var acc = 0, rest = 0;
      for (var i = 0; i < kids.length; i++) {
        var w = kids[i].getBoundingClientRect().width + gap;
        if (acc < halfDist - 1) acc += w; else rest += w;
      }
      // acc includes the inter-half gap, rest doesn't — compare against halfDist
      if (Math.abs(rest - halfDist) < 6) return halfDist;
      return 0;
    };
    tracks = Array.from(document.querySelectorAll('.marquee-track')).filter(function (t) {
      var h = measureTrack(t);
      if (h > 0) {
        t._half = h;
        t.style.animation = 'none';
        return true;
      }
      return false;
    });
    window.addEventListener('resize', function () {
      tracks.forEach(function (t) {
        var h = measureTrack(t);
        if (h > 0) t._half = h;
      });
    });
  }

  function frame(now) {
    var dt = clamp((now - lastTime) / 1000, 0, 0.05); // seconds, guard tab-switch jumps
    lastTime = now;

    var y = window.scrollY;
    var delta = y - lastY;
    lastY = y;
    vel += (delta - vel) * 0.14; // smooth + auto-decay to 0 when scrolling stops

    // -- progress beam --
    if (beam) {
      var max = document.documentElement.scrollHeight - window.innerHeight;
      beam.style.transform = 'scaleX(' + (max > 0 ? clamp(y / max, 0, 1) : 0) + ')';
    }

    // -- marquee: speed boosts with scroll, reverses when scrolling up --
    if (tracks.length) {
      if (vel > 2) dir = 1; else if (vel < -2) dir = -1;
      var boost = 1 + Math.min(Math.abs(vel) * 0.03, 1.2);
      var tf = null;
      tracks.forEach(function (t) {
        var h = t._half || 0;
        if (!h) return;
        pos = (((pos + 48 * boost * dir * dt) % h) + h) % h;
        tf = 'translateX(' + (-pos).toFixed(2) + 'px)';
        t.style.transform = tf;
      });
    }

    requestAnimationFrame(frame);
  }

  if (!prm) requestAnimationFrame(frame);
})();
