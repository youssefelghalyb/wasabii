/* Wassabii public website: motion and small interactions (ported from the design concept). */
(function () {
    'use strict';

    const $ = (s, r) => (r || document).querySelector(s);
    const $$ = (s, r) => Array.prototype.slice.call((r || document).querySelectorAll(s));
    const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const NS = 'http://www.w3.org/2000/svg';
    const EASE = 'cubic-bezier(.2,.9,.2,1)';
    const el = (n, a) => {
        const e = document.createElementNS(NS, n);
        for (const k in a) e.setAttribute(k, a[k]);
        return e;
    };

    /* hero headline: words slide up */
    const h1 = $('#h1');
    if (h1) {
        const words = h1.textContent.trim().split(/\s+/);
        h1.setAttribute('aria-label', h1.textContent.trim());
        h1.textContent = '';
        words.forEach((t, i) => {
            const s = document.createElement('span');
            s.className = 'wd';
            const n = document.createElement('i');
            n.style.setProperty('--w', i);
            n.textContent = t;
            s.appendChild(n);
            h1.appendChild(s);
            if (i < words.length - 1) h1.appendChild(document.createTextNode(' '));
        });
    }

    /* services toggle (Software / Studio) */
    const svc = $('#services');
    const slides = svc ? $$('.slide', svc) : [];
    const tabs = svc ? $$('.toggle button', svc) : [];
    function setMode(m) {
        if (!svc) return;
        svc.dataset.mode = m;
        slides.forEach((s) => s.classList.toggle('on', s.dataset.slide === m));
        tabs.forEach((b) => b.setAttribute('aria-selected', b.dataset.mode === m));
    }
    tabs.forEach((b) => b.addEventListener('click', () => setMode(b.dataset.mode)));
    if (svc) {
        const fromHash = () => {
            const h = location.hash.replace('#', '');
            if (h === 'software') setMode('web');
            if (h === 'studio') setMode('studio');
        };
        fromHash();
        addEventListener('hashchange', fromHash);
    }
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[data-mode]');
        if (a && svc) setMode(a.dataset.mode);
        const p = e.target.closest('[data-pre]');
        if (p) {
            try {
                sessionStorage.setItem('wsb-need', p.dataset.pre);
            } catch (x) {
                /* storage unavailable */
            }
        }
    });

    /* nav: floating bar, hides on scroll down, returns on scroll up, letters rise on first scroll */
    const nav = $('#nav');
    const nlogo = $('#navlogo');
    const burger = $('#burger');
    const menu = $('#menu');
    let lastY = scrollY;
    let popped = false;
    function setMenu(o) {
        if (!nav) return;
        nav.classList.toggle('open', o);
        menu.classList.toggle('open', o);
        document.body.classList.toggle('menu-open', o);
        burger.setAttribute('aria-expanded', o);
        burger.setAttribute('aria-label', o ? 'Close menu' : 'Open menu');
        menu.setAttribute('aria-hidden', !o);
        if (o) nav.classList.remove('hide');
    }
    burger && burger.addEventListener('click', () => setMenu(!menu.classList.contains('open')));
    $$('#menu a').forEach((a) => a.addEventListener('click', () => setMenu(false)));
    addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            setMenu(false);
            closeLb();
        }
    });
    function navTick() {
        if (!nav) return;
        const y = scrollY;
        const dy = y - lastY;
        const sc = y > 24;
        nav.classList.toggle('scrolled', sc);
        if (sc && !popped && !reduce) {
            popped = true;
            nlogo.classList.add('go');
        }
        if (y > 520 && dy > 8) nav.classList.add('hide');
        else if (dy < -6 || y <= 520) nav.classList.remove('hide');
        if (Math.abs(dy) > 2) lastY = y;
    }

    /* cursor ring */
    const ring = $('#ring');
    let rx = -100, ry = -100, rtx = -100, rty = -100, tpx = 0, tpy = 0;
    if (ring) {
        addEventListener('pointermove', (e) => {
            rtx = e.clientX;
            rty = e.clientY;
            tpx = (e.clientX / innerWidth - 0.5) * 2;
            tpy = (e.clientY / innerHeight - 0.5) * 2;
        }, { passive: true });
        document.addEventListener('pointerover', (e) => {
            const t = e.target.closest && e.target.closest('a,button,label,summary,.chips li,.pcard,.teaser,.val');
            ring.classList.toggle('big', !!t);
        });
    }

    /* parallax inside frames */
    const pars = $$('[data-par]');
    function parTick() {
        if (reduce) return;
        pars.forEach((p) => {
            const r = p.parentNode.getBoundingClientRect();
            if (r.bottom < -50 || r.top > innerHeight + 50) return;
            const k = (r.top + r.height / 2 - innerHeight / 2) / innerHeight;
            p.style.transform = 'translate3d(0,' + (k * -34).toFixed(1) + 'px,0)';
        });
    }

    /* scrubbed headline */
    const sh = $('#scrub');
    const sw = [];
    if (sh) {
        const t = sh.textContent.trim().split(/\s+/);
        sh.setAttribute('aria-label', sh.textContent.trim());
        sh.textContent = '';
        t.forEach((w, i) => {
            const s = document.createElement('span');
            s.className = 'w';
            s.textContent = w;
            sh.appendChild(s);
            sw.push(s);
            if (i < t.length - 1) sh.appendChild(document.createTextNode(' '));
        });
    }
    function scrubTick() {
        if (reduce || !sh) return;
        const r = sh.getBoundingClientRect();
        const p = clamp((innerHeight * 0.9 - r.top) / (r.height + innerHeight * 0.35), 0, 1);
        const n = sw.length;
        sw.forEach((w, i) => (w.style.opacity = clamp(0.2 + ((p * 1.2 * n - i) / 2.5) * 0.8, 0.2, 1)));
    }

    /* process steps light up as you reach them */
    const steps = $$('.step');
    function stepTick() {
        const line = innerHeight * 0.68;
        steps.forEach((s) => s.classList.toggle('done', reduce || s.getBoundingClientRect().top < line));
    }

    /* work filter with FLIP */
    const cards = $$('.pcard');
    const fc = $('#fcount');
    const fbs = $$('.fchip');
    function filter(f) {
        fbs.forEach((b) => b.setAttribute('aria-pressed', b.dataset.f === f));
        const first = new Map();
        cards.forEach((c) => {
            if (!c.hidden) first.set(c, c.getBoundingClientRect());
        });
        cards.forEach((c) => (c.hidden = !(f === 'all' || c.dataset.cat === f)));
        const vis = cards.filter((c) => !c.hidden);
        if (!reduce) {
            vis.forEach((c) => {
                const a = first.get(c);
                const b = c.getBoundingClientRect();
                if (a) c.animate([{ transform: 'translate(' + (a.left - b.left) + 'px,' + (a.top - b.top) + 'px)' }, { transform: 'none' }], { duration: 700, easing: EASE });
                else c.animate([{ opacity: 0, transform: 'translateY(30px) scale(.95)' }, { opacity: 1, transform: 'none' }], { duration: 650, easing: EASE });
            });
        }
        if (fc) fc.textContent = f === 'all' ? 'Showing all projects.' : 'Showing ' + vis.length + (vis.length === 1 ? ' project' : ' projects') + ' for ' + (f === 'software' ? 'software' : 'Studio') + '.';
    }
    fbs.forEach((b) => b.addEventListener('click', () => filter(b.dataset.f)));
    if (fbs.length) {
        const q = new URLSearchParams(location.search).get('type');
        if (q === 'software' || q === 'studio') filter(q);
    }

    /* preview lightbox */
    const lb = $('#lb');
    const lbBox = $('#lb-img');
    let lastFocus = null;
    function openLb(card) {
        lastFocus = document.activeElement;
        const scene = card.dataset.scene;
        const img = card.dataset.image;
        lbBox.innerHTML = '';
        lbBox.style.backgroundImage = 'none';
        if (img) {
            lbBox.style.backgroundImage = 'url("' + img + '")';
            lbBox.style.backgroundSize = 'cover';
            lbBox.style.backgroundPosition = 'top center';
        } else if (scene === 'studio') {
            lbBox.style.backgroundImage = 'var(--img-studio)';
            lbBox.style.backgroundSize = 'cover';
            lbBox.style.backgroundPosition = '30% 40%';
        } else if (scene) {
            lbBox.innerHTML = '<svg viewBox="0 0 800 560" preserveAspectRatio="xMidYMid slice" style="width:100%;height:100%;display:block"><use href="#scene-' + scene + '"/></svg>';
        }
        $('#lb-t').textContent = card.dataset.title;
        $('#lb-st').textContent = card.dataset.status;
        $('#lb-d').textContent = card.dataset.description || '';
        $('#lb-n').textContent = card.dataset.disclaimer || '';
        lb.classList.add('open');
        document.body.style.overflow = 'hidden';
        $('#lb-x').focus();
    }
    function closeLb() {
        if (!lb || !lb.classList.contains('open')) return;
        lb.classList.remove('open');
        document.body.style.overflow = '';
        if (lastFocus) lastFocus.focus();
    }
    if (lb) {
        $$('[data-open]').forEach((b) => b.addEventListener('click', () => openLb(b.closest('.pcard'))));
        $('#lb-x').addEventListener('click', closeLb);
        lb.addEventListener('click', (e) => {
            if (e.target === lb) closeLb();
        });
    }

    /* contact form: client-side hints, preselect need, magnetic submit */
    const form = $('#brief');
    if (form) {
        try {
            const pre = sessionStorage.getItem('wsb-need');
            if (pre && !$('input[name=need]:checked[data-touched]')) {
                const r = $(pre === 'studio' ? '#n-studio' : pre === 'both' ? '#n-both' : '#n-web');
                if (r && !form.dataset.hasOld) r.checked = true;
                sessionStorage.removeItem('wsb-need');
            }
        } catch (x) {
            /* storage unavailable */
        }
        form.addEventListener('submit', (e) => {
            let ok = true;
            const name = form.name.value.trim();
            const email = form.email.value.trim();
            $('#w-name').classList.toggle('bad', !name);
            if (!name) ok = false;
            const em = /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email);
            $('#w-email').classList.toggle('bad', !em);
            if (!em) ok = false;
            if (!ok) e.preventDefault();
        });
    }
    const mg = $('#magnet');
    if (mg && !reduce) {
        mg.addEventListener('pointermove', (e) => {
            const r = mg.getBoundingClientRect();
            mg.style.transform = 'translate(' + (e.clientX - r.left - r.width / 2) * 0.12 + 'px,' + (e.clientY - r.top - r.height / 2) * 0.25 + 'px)';
        });
        mg.addEventListener('pointerleave', () => (mg.style.transform = ''));
    }

    /* footer wordmark, same extruded style as the logo */
    function Wordmark(svg, text, size) {
        const fit = el('g');
        const sk = el('g', { transform: 'skewX(-7)' });
        fit.appendChild(sk);
        svg.appendChild(fit);
        const layers = [];
        const limeW = size * 0.26;
        const blackW = size * 0.13;
        const EX = 14;
        const GR = 4;
        function layer(fill, stroke, sw, type, k) {
            const g = el('g');
            const a = { x: 0, y: size * 0.82, fill, 'font-family': "'Big Shoulders Display','Arial Narrow',Impact,sans-serif", 'font-weight': 900, 'font-size': size };
            if (stroke) {
                a.stroke = stroke;
                a['stroke-width'] = sw;
                a['stroke-linejoin'] = 'round';
            }
            const t = el('text', a);
            t.textContent = text;
            g.appendChild(t);
            sk.appendChild(g);
            layers.push({ g, type, k });
        }
        [0, 0.5, 1].forEach((k) => layer('#a6ff5e', '#a6ff5e', limeW, 'e', k));
        for (let i = EX; i >= 1; i--) layer('#000', '#000', blackW, 'e', i / EX);
        layer('#000', '#000', blackW, 'e', 0);
        for (let i = GR; i >= 0; i--) layer('#8c8c8c', null, 0, 'g', (i + 1) / (GR + 1));
        layer('#fff', null, 0, 'f', 0);
        let cur = [0, 0, 0, 0];
        function apply(ex, ey, gx, gy) {
            cur = [ex, ey, gx, gy];
            layers.forEach((l) => {
                let x = 0, y = 0;
                if (l.type === 'e') { x = ex * l.k; y = ey * l.k; }
                else if (l.type === 'g') { x = gx * l.k; y = gy * l.k; }
                l.g.setAttribute('transform', 'translate(' + x.toFixed(2) + ' ' + y.toFixed(2) + ')');
            });
        }
        function refit() {
            const k = cur;
            apply(0, 0, 0, 0);
            try {
                const b = fit.getBBox();
                const px = limeW / 2 + size * 0.16;
                const py = limeW / 2 + size * 0.18;
                svg.setAttribute('viewBox', b.x - px + ' ' + (b.y - py) + ' ' + (b.width + px * 2 + size * 0.1) + ' ' + (b.height + py * 2 + size * 0.1));
            } catch (e) {
                /* not rendered yet */
            }
            apply(k[0], k[1], k[2], k[3]);
        }
        return { svg, size, apply, refit, visible: false, d: reduce ? 1 : 0, px: 0, py: 0 };
    }
    const wmEl = $('#wm-foot');
    const fwm = wmEl ? Wordmark(wmEl, 'WASSABII', 200) : null;
    if (fwm) {
        fwm.refit();
        fwm.apply(fwm.size * 0.02, fwm.size * 0.085, fwm.size * 0.03, fwm.size * 0.035);
        if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => fwm.refit());
        if ('IntersectionObserver' in window) new IntersectionObserver((e) => (fwm.visible = e[0].isIntersecting)).observe(fwm.svg);
    }

    /* animation loop */
    function frame() {
        if (!reduce) {
            if (ring) {
                rx += (rtx - rx) * 0.22;
                ry += (rty - ry) * 0.22;
                ring.style.transform = 'translate3d(' + rx + 'px,' + ry + 'px,0)';
            }
            if (fwm && fwm.visible) {
                fwm.px += (tpx - fwm.px) * 0.08;
                fwm.py += (tpy - fwm.py) * 0.08;
                if (fwm.d < 1) fwm.d = Math.min(1, fwm.d + 0.016);
                const e = 1 - Math.pow(1 - fwm.d, 3);
                const s = fwm.size;
                fwm.apply((s * 0.02 + fwm.px * s * 0.07) * e, (s * 0.085 + fwm.py * s * 0.05) * e, (s * 0.03 + fwm.px * s * 0.03) * e, (s * 0.035 + fwm.py * s * 0.02) * e);
            }
        }
        requestAnimationFrame(frame);
    }
    requestAnimationFrame(frame);

    /* scroll */
    let ticking = false;
    const progress = $('#progress');
    function onScroll() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            ticking = false;
            const h = document.documentElement;
            if (progress) progress.style.transform = 'scaleX(' + h.scrollTop / Math.max(1, h.scrollHeight - innerHeight) + ')';
            navTick();
            parTick();
            scrubTick();
            stepTick();
        });
    }
    addEventListener('scroll', onScroll, { passive: true });
    addEventListener('resize', () => { onScroll(); fwm && fwm.refit(); });
    addEventListener('load', () => { fwm && fwm.refit(); onScroll(); });
    onScroll();

    /* reveals */
    if ('IntersectionObserver' in window) {
        const rio = new IntersectionObserver((es) => es.forEach((e) => {
            if (e.isIntersecting) {
                e.target.classList.add('in');
                rio.unobserve(e.target);
            }
        }), { threshold: 0.12 });
        $$('.r').forEach((n) => {
            if (n.getBoundingClientRect().top > innerHeight) rio.observe(n);
            else n.classList.add('in');
        });
    } else {
        $$('.r').forEach((n) => n.classList.add('in'));
    }
})();
