/* MediOrtho Link — front-end behaviour (vanilla JS, no build step). */
(function () {
  'use strict';
  document.documentElement.classList.add('js');
  var BASE = window.SITE_BASE || '';

  /* ---------- Navbar ---------- */
  var header = document.querySelector('[data-nav]');
  if (header) {
    var inner = header.querySelector('[data-nav-inner]');
    var toggle = header.querySelector('[data-nav-toggle]');
    var drawer = header.querySelector('[data-nav-drawer]');
    var isHome = header.getAttribute('data-home') === '1';
    var scrolled = false;
    var menuOpen = false;
    var megaOpen = false;

    var render = function () {
      header.classList.toggle('nav-headerScrolled', scrolled || !isHome || megaOpen);
      header.classList.toggle('nav-headerMenuOpen', menuOpen);
      header.classList.toggle('nav-megaAtTop', isHome && !scrolled && megaOpen);
      header.classList.toggle('nav-headerTransparent', isHome && !scrolled && !menuOpen && !megaOpen);
      inner.classList.toggle('nav-innerScrolled', scrolled);
      toggle.classList.toggle('nav-toggleButtonOpen', menuOpen);
      toggle.setAttribute('aria-expanded', String(menuOpen));
      toggle.textContent = menuOpen ? '✕' : '☰';
      drawer.hidden = !menuOpen;
    };

    var onScroll = function () {
      var next = window.scrollY > 30;
      if (next !== scrolled) { scrolled = next; render(); }
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    scrolled = window.scrollY > 30;
    render();

    toggle.addEventListener('click', function () { menuOpen = !menuOpen; render(); });
    var closeMenu = function () { if (menuOpen) { menuOpen = false; render(); } };
    drawer.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', closeMenu); });

    // Keep the drawer starting right under the header.
    if ('ResizeObserver' in window) {
      new ResizeObserver(function (entries) {
        var h = entries[0] && entries[0].target.getBoundingClientRect().height;
        if (h) header.style.setProperty('--header-height', Math.round(h) + 'px');
      }).observe(inner);
    }

    // Mobile "Products" accordion.
    var prodToggle = drawer.querySelector('[data-drawer-products]');
    var prodList = drawer.querySelector('[data-drawer-categories]');
    if (prodToggle && prodList) {
      var flip = function () {
        var open = prodList.hidden;
        prodList.hidden = !open;
        prodToggle.classList.toggle('nav-drawerLinkExpanded', open);
        prodToggle.setAttribute('aria-expanded', String(open));
      };
      prodToggle.addEventListener('click', flip);
      prodToggle.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); flip(); }
      });
    }

    // Desktop mega menu.
    var mega = header.querySelector('[data-mega]');
    var panel = header.querySelector('[data-mega-panel]');
    var megaLink = header.querySelector('[data-mega-link]');
    if (mega && panel) {
      var timer = null;
      var setOpen = function (open) {
        clearTimeout(timer);
        if (open === megaOpen) return; // no re-toggling while the pointer moves around
        megaOpen = open;
        panel.classList.toggle('nav-megaPanelOpen', open);
        megaLink.setAttribute('aria-expanded', String(open));
        render(); // solid white header while the menu is open
      };
      // Hover intent: open after a short pause, close only after the pointer has really left.
      mega.addEventListener('mouseenter', function () {
        clearTimeout(timer);
        if (!megaOpen) timer = setTimeout(function () { setOpen(true); }, 90);
      });
      mega.addEventListener('mouseleave', function () {
        clearTimeout(timer);
        timer = setTimeout(function () { setOpen(false); }, 260);
      });
      mega.addEventListener('focusin', function () { setOpen(true); });
      mega.addEventListener('focusout', function (e) { if (!mega.contains(e.relatedTarget)) setOpen(false); });
      document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
    }
  }

  /* ---------- Hero carousel ---------- */
  var carousel = document.querySelector('[data-carousel]');
  if (carousel) {
    var slides = carousel.querySelectorAll('.hc-slide');
    var dots = carousel.querySelectorAll('.hc-dot');
    var active = 0;
    var interval = null;
    var show = function (i) {
      active = (i + slides.length) % slides.length;
      slides.forEach(function (s, idx) { s.classList.toggle('hc-slideActive', idx === active); });
      dots.forEach(function (d, idx) {
        d.classList.toggle('hc-dotActive', idx === active);
        d.setAttribute('aria-current', String(idx === active));
      });
    };
    var start = function () {
      clearInterval(interval);
      interval = setInterval(function () { show(active + 1); }, 5500);
    };
    dots.forEach(function (d, idx) { d.addEventListener('click', function () { show(idx); start(); }); });
    carousel.addEventListener('mouseenter', function () { clearInterval(interval); });
    carousel.addEventListener('mouseleave', start);
    if (slides.length > 1) start();
  }

  /* ---------- FAQ accordion ---------- */
  document.querySelectorAll('[data-faq]').forEach(function (faq) {
    var items = faq.querySelectorAll('.faq-item');
    items.forEach(function (item) {
      item.querySelector('.faq-question').addEventListener('click', function () {
        var willOpen = !item.classList.contains('faq-itemOpen');
        items.forEach(function (other) {
          var open = other === item && willOpen;
          other.classList.toggle('faq-itemOpen', open);
          other.querySelector('.faq-question').setAttribute('aria-expanded', String(open));
          other.querySelector('.faq-toggleIcon').textContent = open ? '−' : '+';
          other.querySelector('.faq-answerWrap').style.maxHeight = open ? '400px' : '0px';
        });
      });
    });
  });

  /* ---------- Process cards scroll reveal ---------- */
  var grid = document.querySelector('[data-reveal-grid]');
  if (grid) {
    var reveal = function () {
      grid.querySelectorAll('.ps-card').forEach(function (c) { c.classList.add('ps-cardVisible'); });
    };
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) { reveal(); io.disconnect(); }
      }, { threshold: 0.15 });
      io.observe(grid);
    } else {
      reveal();
    }
  }

  /* ---------- Inquiry forms (AJAX, with plain POST fallback) ---------- */
  document.querySelectorAll('[data-inquiry-form]').forEach(function (form) {
    var label = form.querySelector('[data-submit-label]');
    var button = form.querySelector('button[type="submit"]');
    var notes = form.querySelectorAll('[data-status]');
    var setStatus = function (status) {
      button.disabled = status === 'submitting';
      var text = form.getAttribute('data-text-' + status) || form.getAttribute('data-text-idle');
      if (label && text) label.textContent = text;
      notes.forEach(function (n) { n.hidden = n.getAttribute('data-status') !== status; });
    };

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var data = {};
      new FormData(form).forEach(function (v, k) { data[k] = typeof v === 'string' ? v.trim() : v; });
      setStatus('submitting');
      fetch(BASE + '/api/inquiries', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(data)
      })
        .then(function (res) {
          if (!res.ok) throw new Error('Request failed');
          setStatus('submitted');
          form.reset();
        })
        .catch(function () { setStatus('error'); });
    });
  });

  /* ---------- Catalog: auto-submit subcategory select ---------- */
  document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () { el.form.submit(); });
  });

  /* =================== v2 motion layer =================== */
  var root = document.documentElement;
  var reduceMotion = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  var ready = function () {
    if (root.classList.contains('is-ready')) return;
    root.classList.add('is-ready');
    document.dispatchEvent(new Event('site:ready'));
  };

  /* ---------- Preloader ---------- */
  var pl = document.querySelector('[data-preloader]');
  if (pl && !root.classList.contains('pl-skip')) {
    var started = Date.now();
    var finished = false;
    var finish = function () {
      if (finished) return;
      finished = true;
      var wait = Math.max(0, 500 - (Date.now() - started)); // let the logo animation play
      setTimeout(function () {
        pl.classList.add('is-done');
        setTimeout(ready, 150);
        setTimeout(function () { pl.classList.add('is-gone'); }, 600);
      }, wait);
    };
    if (document.readyState === 'complete') finish();
    else window.addEventListener('load', finish);
    setTimeout(finish, 1800); // never block longer than this
  } else {
    ready();
  }

  /* ---------- Scroll progress ---------- */
  var bar = document.querySelector('[data-scroll-progress]');
  if (bar) {
    var ticking = false;
    var paint = function () {
      var h = document.documentElement.scrollHeight - window.innerHeight;
      bar.style.transform = 'scaleX(' + (h > 0 ? Math.min(1, window.scrollY / h) : 0) + ')';
      ticking = false;
    };
    window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(paint); } }, { passive: true });
    paint();
  }

  /* ---------- Hero slider ---------- */
  var hero = document.querySelector('[data-hero]');
  if (hero) {
    var hs = hero.querySelectorAll('[data-slide]');
    var hd = hero.querySelectorAll('[data-hero-dot]');
    var DUR = 2000;
    var cur = 0, timer = null;
    hero.style.setProperty('--hx-dur', DUR + 'ms');
    var go = function (i) {
      cur = (i + hs.length) % hs.length;
      hs.forEach(function (s, k) { s.classList.toggle('is-active', k === cur); });
      hd.forEach(function (d, k) {
        d.classList.remove('is-active', 'is-paused');
        if (k === cur) { void d.offsetWidth; d.classList.add('is-active'); }
        d.setAttribute('aria-current', String(k === cur));
      });
    };
    var play = function () { clearInterval(timer); if (hs.length > 1) timer = setInterval(function () { go(cur + 1); }, DUR); };
    hd.forEach(function (d, k) { d.addEventListener('click', function () { go(k); play(); }); });
    var prev = hero.querySelector('[data-hero-prev]'), next = hero.querySelector('[data-hero-next]');
    if (prev) prev.addEventListener('click', function () { go(cur - 1); play(); });
    if (next) next.addEventListener('click', function () { go(cur + 1); play(); });
    // swipe on touch screens
    var sx = null;
    hero.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    hero.addEventListener('touchend', function (e) {
      if (sx === null) return;
      var dx = e.changedTouches[0].clientX - sx;
      if (Math.abs(dx) > 50) { go(cur + (dx < 0 ? 1 : -1)); play(); }
      sx = null;
    });
    document.addEventListener('visibilitychange', function () { if (document.hidden) clearInterval(timer); else play(); });
    var startHero = function () { go(0); play(); };
    if (root.classList.contains('is-ready')) startHero(); else document.addEventListener('site:ready', startHero, { once: true });
  }

  /* ---------- Count-up numbers ---------- */
  var countUp = function (el) {
    var raw = el.getAttribute('data-count') || el.textContent;
    var m = String(raw).match(/(\d+(?:\.\d+)?)/);
    if (!m) return;
    var target = parseFloat(m[1]);
    var text = el.textContent;
    var prefix = el.hasAttribute('data-count') ? '' : text.slice(0, text.indexOf(m[1]));
    var suffix = el.getAttribute('data-suffix') !== null ? el.getAttribute('data-suffix') : text.slice(text.indexOf(m[1]) + m[1].length);
    var from = target > 1900 && target < 2100 ? target - 20 : 0; // years count up from nearby
    if (reduceMotion) { el.textContent = prefix + target + suffix; return; }
    var t0 = null, dur = 1600;
    var step = function (ts) {
      if (!t0) t0 = ts;
      var p = Math.min(1, (ts - t0) / dur);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = prefix + Math.round(from + (target - from) * eased) + suffix;
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };

  /* ---------- Word split for headings ---------- */
  var split = function (el) {
    if (el.classList.contains('x-split')) return;
    var wi = 0;
    var walk = function (node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (child) {
        if (child.nodeType === 3) {
          var parts = child.textContent.split(/(\s+)/);
          var frag = document.createDocumentFragment();
          parts.forEach(function (part) {
            if (!part) return;
            if (/^\s+$/.test(part)) { frag.appendChild(document.createTextNode(' ')); return; }
            var w = document.createElement('span');
            w.className = 'w';
            var inner = document.createElement('span');
            inner.style.setProperty('--wi', wi++);
            inner.textContent = part;
            w.appendChild(inner);
            frag.appendChild(w);
          });
          node.replaceChild(frag, child);
        } else if (child.nodeType === 1 && child.tagName !== 'BR') {
          walk(child);
        }
      });
    };
    walk(el);
    el.classList.add('x-split');
  };

  /* ---------- Reveal on scroll (auto-tag common blocks) ---------- */
  if (!reduceMotion && 'IntersectionObserver' in window) {
    var headingSel = '.cx-title, .wt-title, .pg-aboutDesignTitle, .pg-aboutTitle, .pg-sectionHeading, .pg-latestTitle, .pg-whyTitle, .ps-heading, .faq-title, .pg-completeText, .pg-aboutHeroNewTitle, .sp-title';
    var blockSel = '.pg-aboutDesignHeader, .pg-aboutDesignImageCard, .pg-aboutDesignCard, .pg-aboutTop, .pg-aboutGrid > *, .pg-appointmentCard, .pg-aboutRight, .pg-sectionIntro, .pg-latestCard, .pg-whyCard, .pg-whyDesp, .pg-bookWrapper, .pg-blogsCard, .faq-item, .pg-expertCard, .ct-infoPanel, .ct-formPanel, .sp-card, .bl-featuredCard, .bl-blogCard, .pc-card, .cx-head-side, .pg-aboutHeroNewRight, .cx-lead, .wt-lead, .wt-list, .wt-panels, .cx-more';
    document.querySelectorAll(headingSel).forEach(split);
    document.querySelectorAll(blockSel).forEach(function (el) {
      if (el.closest('.hx')) return;
      var sibs = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
      el.style.setProperty('--d', Math.min(sibs, 6) * 90 + 'ms');
      el.classList.add('x-reveal');
    });
    var io2 = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        en.target.classList.add('is-in');
        io2.unobserve(en.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    var arm = function () {
      document.querySelectorAll('.x-reveal, .x-split, .cx-card[data-tilt]').forEach(function (el) { io2.observe(el); });
    };
    if (root.classList.contains('is-ready')) arm(); else document.addEventListener('site:ready', arm, { once: true });
  } else {
    document.querySelectorAll('.cx-card[data-tilt]').forEach(function (el) { el.classList.add('is-in'); });
  }

  /* counters: hero stats + metric numbers across the site */
  var counters = document.querySelectorAll('[data-count], .pg-metricNumber, .pg-aboutHeroMetricNumber');
  if ('IntersectionObserver' in window) {
    var io3 = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { countUp(en.target); io3.unobserve(en.target); } });
    }, { threshold: 0.6 });
    var armCounters = function () { counters.forEach(function (c) { io3.observe(c); }); };
    if (root.classList.contains('is-ready')) armCounters(); else document.addEventListener('site:ready', armCounters, { once: true });
  }
})();

/* ---------- v3: hero card stack + "why" tabs ---------- */
(function () {
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  function whenReady(fn) {
    if (document.documentElement.classList.contains('is-ready')) fn();
    else document.addEventListener('site:ready', fn, { once: true });
  }

  // Card stack: fans out, cycles, and on scroll each card flies down into its slot in the category grid.
  var stack = document.querySelector('[data-hz-stack]');
  if (stack) {
    var section = stack.closest('[data-hz]');
    var cards = Array.prototype.slice.call(stack.querySelectorAll('[data-hz-card]'));
    var grid = document.querySelector('.cx-grid');
    var targets = grid ? Array.prototype.slice.call(grid.querySelectorAll('.cx-card')) : [];
    var order = cards.map(function (_, i) { return i; });
    var FAN = [ // rotate, x, y, scale — must match the CSS [data-d] values
      [-7, 0, 10, 1], [9, 34, -18, .97], [-16, -40, 8, .94], [18, 60, 20, .9], [-4, -70, -14, .86]
    ];
    var paint = function () { order.forEach(function (cardIdx, depth) { cards[cardIdx].setAttribute('data-d', depth); }); };
    var linked = false, progress = 0, timer = null, fanned = false;
    var canLink = function () { return !reduce && targets.length >= cards.length && window.innerWidth > 900; };

    var stop = function () { clearInterval(timer); timer = null; };
    var cycle = function () {
      if (progress > 0) return;
      var front = cards[order[0]];
      front.classList.add('is-leaving');
      setTimeout(function () { order.push(order.shift()); front.classList.remove('is-leaving'); paint(); }, 650);
    };
    var start = function () { if (!timer && !reduce && cards.length > 1) timer = setInterval(cycle, 3400); };

    // ---- scroll link ----
    var geo = null;
    var docRect = function (el) { var r = el.getBoundingClientRect(); return { x: r.left + window.scrollX, y: r.top + window.scrollY, w: r.width, h: r.height }; };
    var measure = function () {
      // grid cards are measured without their own transforms
      targets.forEach(function (t) { t.style.transform = 'none'; });
      var sr = docRect(stack);
      geo = {
        stackCx: sr.x + sr.w / 2, stackCy: sr.y + sr.h / 2,
        start: sr.y + sr.h / 2 - window.innerHeight / 2,
        end: docRect(grid).y - window.innerHeight * 0.22,
        cardW: cards[0].offsetWidth, cardH: cards[0].offsetHeight,
        t: targets.map(function (t) { return docRect(t); })
      };
      targets.forEach(function (t) { t.style.transform = ''; });
      if (geo.end <= geo.start + 50) geo.end = geo.start + 400;
    };
    var ease = function (x) { return x < .5 ? 4 * x * x * x : 1 - Math.pow(-2 * x + 2, 3) / 2; };
    var lerp = function (a, b, t) { return a + (b - a) * t; };
    var render = function () {
      if (!linked || !geo) return;
      progress = shown;
      var p = ease(progress);
      var moving = progress > 0 && progress < 1;
      stack.classList.toggle('is-flying', progress > 0);
      cards.forEach(function (card, i) {
        var t = geo.t[i];
        var depth = order.indexOf(i);
        var f = FAN[Math.min(depth, FAN.length - 1)];
        if (progress === 0) { card.style.transform = ''; card.style.opacity = ''; return; }
        var tx = (t.x + t.w / 2) - geo.stackCx, ty = (t.y + geo.cardH * (t.w / geo.cardW) / 2) - geo.stackCy;
        var sc = lerp(f[3], t.w / geo.cardW, p);
        card.style.transform = 'translate(-50%, -50%) translate(' + lerp(f[1], tx, p) + 'px,' + lerp(f[2], ty, p) + 'px) rotate(' + lerp(f[0], 0, p) + 'deg) scale(' + sc + ')';
        card.style.opacity = progress >= 1 ? '0' : '1';
        card.style.zIndex = progress > 0 ? String(10 + cards.length - depth) : '';
      });
      targets.forEach(function (t) { t.classList.toggle('is-landed', progress >= 1); });
      if (moving) stop(); else if (progress === 0 && fanned) start();
    };
    // Inertial follow: the visible progress eases toward the scroll target every frame.
    var shown = 0, looping = false;
    var target = function () { return geo ? Math.max(0, Math.min(1, (window.scrollY - geo.start) / (geo.end - geo.start))) : 0; };
    var loop = function () {
      var t = target();
      var d = t - shown;
      shown = Math.abs(d) < 0.0008 ? t : shown + d * 0.14;
      render();
      if (shown !== t) requestAnimationFrame(loop); else looping = false;
    };
    var onScroll = function () { if (linked && !looping) { looping = true; requestAnimationFrame(loop); } };
    var setLinked = function () {
      var want = canLink();
      if (want === linked) { if (linked) { measure(); render(); } return; }
      linked = want;
      if (grid) grid.classList.toggle('is-linked', linked);
      if (linked) { measure(); shown = target(); render(); }
      else {
        progress = 0; stack.classList.remove('is-flying');
        cards.forEach(function (c) { c.style.transform = ''; c.style.opacity = ''; c.style.zIndex = ''; });
        targets.forEach(function (t) { t.classList.remove('is-landed'); });
      }
    };

    var onView = function (fn) {
      if (!('IntersectionObserver' in window)) { if (section) section.classList.add('is-in'); fn(); return; }
      var io = new IntersectionObserver(function (en) {
        if (!en[0].isIntersecting) return;
        io.disconnect();
        if (section) section.classList.add('is-in');
        fn();
      }, { threshold: 0.2 });
      io.observe(section || stack);
    };
    whenReady(function () {
      setLinked();
      window.addEventListener('scroll', onScroll, { passive: true });
      window.addEventListener('resize', function () { setLinked(); });
      window.addEventListener('load', function () { if (linked) { measure(); render(); } });
      onView(function () {
        cards.slice().reverse().forEach(function (c, i) {
          setTimeout(function () { c.setAttribute('data-d', cards.length - 1 - i); }, 120 * i);
        });
        setTimeout(function () { fanned = true; if (progress === 0) start(); }, 1200);
      });
      stack.addEventListener('mouseenter', stop);
      stack.addEventListener('mouseleave', function () { if (progress === 0) start(); });
      document.addEventListener('visibilitychange', function () { document.hidden ? stop() : (progress === 0 && fanned && start()); });
    });
  }

  // Tabs: click to switch; auto-advance while visible; pause on hover.
  document.querySelectorAll('[data-tabs]').forEach(function (root) {
    var tabs = Array.prototype.slice.call(root.querySelectorAll('[data-tab]'));
    var panels = Array.prototype.slice.call(root.querySelectorAll('[data-panel]'));
    var DUR = 6000, current = 0, timer = null, visible = false;
    root.style.setProperty('--wt-dur', DUR + 'ms');
    var show = function (i) {
      current = (i + tabs.length) % tabs.length;
      tabs.forEach(function (t, k) {
        var on = k === current;
        t.classList.toggle('is-active', on);
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        if (on) { var bar = t.querySelector('.wt-bar'); if (bar) { bar.style.animation = 'none'; void bar.offsetWidth; bar.style.animation = ''; } }
      });
      panels.forEach(function (p, k) {
        p.classList.toggle('is-active', k === current);
        if (k === current) p.removeAttribute('aria-hidden'); else p.setAttribute('aria-hidden', 'true');
      });
    };
    var stop = function () { clearTimeout(timer); timer = null; };
    var schedule = function () { stop(); if (!reduce && visible && !root.classList.contains('is-paused')) timer = setTimeout(function () { show(current + 1); schedule(); }, DUR); };
    tabs.forEach(function (t, i) { t.addEventListener('click', function () { show(i); schedule(); }); });
    root.addEventListener('mouseenter', function () { root.classList.add('is-paused'); stop(); });
    root.addEventListener('mouseleave', function () { root.classList.remove('is-paused'); show(current); schedule(); });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting;
        if (visible) { show(current); schedule(); } else stop();
      }, { threshold: 0.3 }).observe(root);
    } else { visible = true; schedule(); }
  });
})();

/* ---------- v3: about section entrance + image parallax ---------- */
(function () {
  var ab = document.querySelector('[data-ab]');
  if (!ab) return;
  if (!('IntersectionObserver' in window)) { ab.classList.add('is-in'); return; }
  new IntersectionObserver(function (en, io) {
    if (en[0].isIntersecting) { ab.classList.add('is-in'); io.disconnect(); }
  }, { threshold: 0.25 }).observe(ab);
  if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var imgs = Array.prototype.slice.call(document.querySelectorAll('[data-parallax]'));
  var tick = false;
  var run = function () {
    tick = false;
    imgs.forEach(function (img) {
      var r = img.parentElement.getBoundingClientRect();
      if (r.bottom < 0 || r.top > innerHeight) return;
      var off = (r.top + r.height / 2 - innerHeight / 2) * parseFloat(img.getAttribute('data-parallax'));
      img.style.transform = 'translateY(' + (off - r.height * 0.06) + 'px)';
    });
  };
  addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(run); } }, { passive: true });
  run();
})();

/* ---------- v3: process timeline (line fills with scroll, steps light up) ---------- */
(function () {
  var pr = document.querySelector('[data-pr]');
  if (!pr) return;
  var flow = pr.querySelector('.pr-flow');
  var steps = Array.prototype.slice.call(pr.querySelectorAll('.pr-step'));
  var reduce = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (en, io) { if (en[0].isIntersecting) { pr.classList.add('is-in'); io.disconnect(); } }, { threshold: 0.15 }).observe(pr);
  } else pr.classList.add('is-in');
  var tick = false;
  var run = function () {
    tick = false;
    var r = flow.getBoundingClientRect();
    var p = reduce ? 1 : (innerHeight * 0.75 - r.top) / (r.height * 0.9);
    p = Math.max(0, Math.min(1, p));
    flow.style.setProperty('--pr', p.toFixed(3));
    steps.forEach(function (s, i) { s.classList.toggle('is-on', p >= (steps.length === 1 ? 0 : i / (steps.length - 1)) - 0.001 && p > 0); });
  };
  addEventListener('scroll', function () { if (!tick) { tick = true; requestAnimationFrame(run); } }, { passive: true });
  addEventListener('resize', run);
  run();
})();

/* ---------- v3: inquiry entrance ---------- */
(function () {
  var iq = document.querySelector('[data-iq]');
  if (!iq) return;
  if (!('IntersectionObserver' in window)) { iq.classList.add('is-in'); return; }
  new IntersectionObserver(function (en, io) { if (en[0].isIntersecting) { iq.classList.add('is-in'); io.disconnect(); } }, { threshold: 0.15 }).observe(iq);
})();

/* ===== v5: office video, gallery filters + entrance, lightbox ===== */
(function () {
  // Click-to-play YouTube (nothing loads from YouTube until the click)
  document.querySelectorAll('[data-video]').forEach(function (box) {
    var btn = box.querySelector('.vd-poster');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var f = document.createElement('iframe');
      f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(box.getAttribute('data-video')) + '?autoplay=1&rel=0&modestbranding=1';
      f.title = 'MediOrtho Link office video';
      f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      f.allowFullscreen = true;
      box.replaceChild(f, btn);
    });
  });

  // Gallery: album filter + staggered entrance
  document.querySelectorAll('[data-gallery]').forEach(function (g) {
    var chips = g.querySelectorAll('[data-filter]');
    chips.forEach(function (c) {
      c.addEventListener('click', function () {
        var f = c.getAttribute('data-filter');
        chips.forEach(function (o) { o.classList.toggle('is-on', o === c); });
        g.querySelectorAll('.gl-item').forEach(function (it) {
          it.classList.toggle('is-hidden', f !== '*' && it.getAttribute('data-album') !== f);
        });
      });
    });
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { g.classList.add('is-in'); io.disconnect(); } }); }, { threshold: 0.05 });
      io.observe(g);
    } else g.classList.add('is-in');
  });

  // Lightbox for any <a data-lightbox="group" href="image">
  var links = Array.prototype.slice.call(document.querySelectorAll('a[data-lightbox]'));
  if (!links.length) return;
  var box, img, cap, list = [], idx = 0;
  function visible(a) { return !a.classList.contains('is-hidden'); }
  function show(i) {
    idx = (i + list.length) % list.length;
    img.src = list[idx].getAttribute('href');
    img.alt = list[idx].getAttribute('data-caption') || '';
    cap.textContent = list[idx].getAttribute('data-caption') || '';
  }
  function close() {
    if (!box) return;
    box.classList.remove('is-open');
    document.removeEventListener('keydown', onKey);
    setTimeout(function () { if (box) { box.remove(); box = null; } document.documentElement.style.overflow = ''; }, 300);
  }
  function onKey(e) { if (e.key === 'Escape') close(); else if (e.key === 'ArrowRight') show(idx + 1); else if (e.key === 'ArrowLeft') show(idx - 1); }
  links.forEach(function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      var group = a.getAttribute('data-lightbox');
      list = links.filter(function (l) { return l.getAttribute('data-lightbox') === group && visible(l); });
      box = document.createElement('div');
      box.className = 'lb';
      box.setAttribute('role', 'dialog');
      box.setAttribute('aria-modal', 'true');
      box.innerHTML = '<figure><img alt=""><figcaption></figcaption></figure><button type="button" class="lb-close" aria-label="Close">&times;</button>' +
        (list.length > 1 ? '<button type="button" class="lb-prev" aria-label="Previous">&larr;</button><button type="button" class="lb-next" aria-label="Next">&rarr;</button>' : '');
      img = box.querySelector('img'); cap = box.querySelector('figcaption');
      document.body.appendChild(box);
      document.documentElement.style.overflow = 'hidden';
      show(list.indexOf(a));
      requestAnimationFrame(function () { box.classList.add('is-open'); });
      box.addEventListener('click', function (ev) { if (ev.target === box) close(); });
      box.querySelector('.lb-close').addEventListener('click', close);
      var p = box.querySelector('.lb-prev'), n = box.querySelector('.lb-next');
      if (p) p.addEventListener('click', function () { show(idx - 1); });
      if (n) n.addEventListener('click', function () { show(idx + 1); });
      document.addEventListener('keydown', onKey);
      box.querySelector('.lb-close').focus();
    });
  });
})();
