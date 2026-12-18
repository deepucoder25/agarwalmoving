document.addEventListener("DOMContentLoaded", function () {

    // Attach submit handler to ALL forms with class .ajax-form
    document.querySelectorAll(".ajax-form").forEach(form => {

        form.addEventListener("submit", function (e) {
            e.preventDefault();

            // Clear previous errors and highlights
            form.querySelectorAll(".input-error-highlight").forEach(el => el.classList.remove("input-error-highlight"));
            form.querySelectorAll(".field-error-msg").forEach(el => el.remove());

            const url = this.getAttribute("data-url");
            const resultBoxId = this.getAttribute("data-result");
            const resultBox = document.getElementById(resultBoxId);
            
            // Get fields
            const nameInput = form.querySelector('input[name="name"]');
            const phoneInput = form.querySelector('input[name="phone"]');

            let hasErrors = false;

            // Helper to show field error
            function showError(inputEl, message) {
                if (!inputEl) return;
                inputEl.classList.add("input-error-highlight");
                
                const errorDiv = document.createElement("div");
                errorDiv.className = "field-error-msg";
                errorDiv.innerHTML = `<i class="bi bi-exclamation-circle-fill"></i> ${message}`;
                
                // Find the wrapper (either .field-wrap, .form-group, or parent)
                const wrapper = inputEl.closest(".field-wrap") || inputEl.closest(".form-group") || inputEl.parentElement;
                // Append inside the wrapper
                wrapper.appendChild(errorDiv);
            }

            // Validate Name
            if (nameInput) {
                const val = nameInput.value.trim();
                if (!val) {
                    showError(nameInput, "The Name field is required.");
                    hasErrors = true;
                }
            }

            // Validate Phone
            if (phoneInput) {
                const val = phoneInput.value.trim();
                if (!val) {
                    showError(phoneInput, "The Mobile field is required.");
                    hasErrors = true;
                } else if (!/^\d+$/.test(val)) {
                    showError(phoneInput, "The Mobile field must contain only numbers.");
                    hasErrors = true;
                } else if (val.length !== 10) {
                    showError(phoneInput, "The Mobile field must be exactly 10 digits.");
                    hasErrors = true;
                }
            }

            if (hasErrors) {
                if (resultBox) {
                    resultBox.innerHTML = ""; // Clear loader/previous messages
                }
                return; // Stop form submission
            }

            const formData = new FormData(this);

            // Show loader
            if (resultBox) {
                resultBox.innerHTML = "<p class='ag-form-wait'>Sending, please wait...</p>";
            }

            fetch(url, {
                method: "POST",
                body: formData,
                headers: { "X-Requested-With": "XMLHttpRequest" }
            })
            .then(res => {
                if (!res.ok) throw new Error(res.status);
                return res.text();
            })
            .then(data => {

                if (data.trim() === "1") {
                    data = "<div class='ag-alert ag-alert-ok'><i class='bi bi-check-circle-fill'></i><div>Thank you. We have your request and will call you shortly.</div></div>";
                    form.reset();
                }

                if (resultBox) {
                    resultBox.innerHTML = data;
                    setTimeout(() => resultBox.innerHTML = "", 8000);
                }
            })
            .catch(err => {
                if (resultBox) {
                    resultBox.innerHTML = "<div class='ag-alert ag-alert-err'><i class='bi bi-exclamation-triangle-fill'></i><div>Something went wrong. Please refresh the page and try again, or call us.</div></div>";
                }
            });

        });

    });

});

/* ================= Site UI: menu, sticky nav, road truck, reveal, reviews slider, floating labels ================= */
(function () {
    'use strict';
    var doc = document, body = doc.body, W = window;
    var reduce = W.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function $$(s, r) { return (r || doc).querySelectorAll(s); }
    function on(el, ev, fn, opt) { el.addEventListener(ev, fn, opt); }

    /* Mobile menu */
    $$('[data-ag-open]').forEach(function (b) { on(b, 'click', function () { body.classList.add('ag-menu-open'); }); });
    $$('[data-ag-close]').forEach(function (b) { on(b, 'click', function () { body.classList.remove('ag-menu-open'); }); });
    on(doc, 'keydown', function (e) { if (e.key === 'Escape') body.classList.remove('ag-menu-open'); });
    $$('.ag-drop-wrap > a').forEach(function (a) {
        on(a, 'click', function (e) {
            if (W.matchMedia('(max-width: 991px)').matches) { e.preventDefault(); a.parentElement.classList.toggle('is-open'); }
        });
    });

    /* Sticky nav shadow + road truck that follows scroll */
    var nav = doc.getElementById('agNav'), road = doc.getElementById('agRoad');
    var roadEl = road && road.querySelector('.ag-road'), truck = road && road.querySelector('.ag-road-truck');
    var stuck = false, ticking = false, target = 0, cur = 0, looping = false;
    function truckLoop() {
        var d = target - cur;
        cur = (reduce || Math.abs(d) < 0.0005) ? target : cur + d * 0.08;
        truck.style.setProperty('--tx', (cur * Math.max(0, roadEl.clientWidth - 140)).toFixed(1) + 'px');
        road.classList.toggle('is-moving', Math.abs(d) > 0.002);
        if (cur !== target) W.requestAnimationFrame(truckLoop); else looping = false;
    }
    function kick() { if (truck && roadEl && !looping) { looping = true; W.requestAnimationFrame(truckLoop); } }
    function onScroll() {
        var s = W.scrollY > 30;
        if (nav && s !== stuck) { stuck = s; nav.classList.toggle('is-stuck', s); }
        if (truck && roadEl) {
            var r = road.getBoundingClientRect(), vh = W.innerHeight;
            if (r.bottom > 0 && r.top < vh) {
                target = reduce ? 1 : Math.max(0, Math.min(1, (vh - r.top) / (vh + r.height * 0.6)));
                kick();
            }
        }
        ticking = false;
    }
    on(W, 'scroll', function () { if (!ticking) { ticking = true; W.requestAnimationFrame(onScroll); } }, { passive: true });
    on(W, 'resize', kick, { passive: true });
    onScroll();

    /* Reset buttons also clear the form's result and field errors */
    $$('[data-clear-result]').forEach(function (b) {
        on(b, 'click', function () {
            var r = doc.getElementById(b.getAttribute('data-clear-result'));
            if (r) r.innerHTML = '';
            if (b.form) {
                $$('.field-error-msg', b.form).forEach(function (m) { m.parentNode.removeChild(m); });
                $$('.input-error-highlight', b.form).forEach(function (m) { m.classList.remove('input-error-highlight'); });
            }
        });
    });

    /* Modals: data-bs-toggle="modal" opens, data-bs-dismiss="modal", backdrop or Esc closes */
    var openModal = null, lastFocus = null, backdrop = null;
    function modalOpen(m) {
        if (!m || openModal === m) return;
        if (openModal) modalClose(openModal, true);
        lastFocus = doc.activeElement;
        openModal = m;
        backdrop = doc.createElement('div');
        backdrop.className = 'modal-backdrop fade';
        body.appendChild(backdrop);
        body.classList.add('modal-open');
        m.classList.add('is-open');
        placeAll(fields.filter(function (f) { return m.contains(f.el); }));   // its labels were measured while hidden
        m.removeAttribute('aria-hidden');
        m.setAttribute('aria-modal', 'true');
        m.setAttribute('role', 'dialog');
        void m.offsetWidth;
        m.classList.add('show');
        backdrop.classList.add('show');
        setTimeout(function () { var f = m.querySelector('input:not([type="hidden"]), select, textarea, button'); if (f) f.focus(); }, reduce ? 0 : 200);
    }
    function modalClose(m, quick) {
        if (!m || openModal !== m) return;
        openModal = null;
        m.classList.remove('show');
        var bd = backdrop; backdrop = null;
        if (bd) bd.classList.remove('show');
        setTimeout(function () {
            m.classList.remove('is-open');
            m.setAttribute('aria-hidden', 'true');
            m.removeAttribute('aria-modal');
            if (bd && bd.parentNode) bd.parentNode.removeChild(bd);
            if (!openModal) body.classList.remove('modal-open');
        }, quick ? 0 : 400);
        if (!quick && lastFocus && lastFocus.focus) lastFocus.focus();
    }
    on(doc, 'click', function (e) {
        var t = e.target.closest ? e.target.closest('[data-bs-toggle="modal"]') : null;
        if (t) { e.preventDefault(); modalOpen(doc.querySelector(t.getAttribute('data-bs-target') || t.getAttribute('href'))); return; }
        if (!openModal) return;
        if (e.target === openModal || (e.target.closest && e.target.closest('[data-bs-dismiss="modal"]'))) modalClose(openModal);
    });
    on(doc, 'keydown', function (e) { if (e.key === 'Escape' && openModal) modalClose(openModal); });

    /* FAQ accordions (.ag-faq): the answer slides open and closed, and opening one question
       closes the others in the same list. */
    function faqSlide(d, open) {
        var b = d.querySelector('details > div');
        if (d._anim) { d._anim.cancel(); d._anim = null; }
        clearTimeout(d._timer);
        d._closing = false;
        if (!b || !b.animate) { d.open = open; return; }
        if (open) d.open = true;
        var h = b.scrollHeight + 'px';
        b.style.overflow = 'hidden';
        var a = b.animate(open
            ? [{ height: '0px', opacity: 0 }, { height: h, opacity: 1 }]
            : [{ height: h, opacity: 1 }, { height: '0px', opacity: 0 }],
            { duration: 380, easing: 'cubic-bezier(.22, .8, .24, 1)' });
        d._anim = a;
        d._closing = !open;
        function done() {
            if (d._anim !== a) return;              // a newer click took over
            clearTimeout(d._timer);
            d._anim = null; d._closing = false; b.style.overflow = '';
            if (!open) d.open = false;
        }
        a.onfinish = done;
        d._timer = setTimeout(done, 420);           // in case the animation never reports back (hidden tab)
        a.oncancel = function () { b.style.overflow = ''; };
    }
    on(doc, 'click', function (e) {
        var s = e.target.closest ? e.target.closest('.ag-faq > details > summary') : null;
        if (!s) return;
        e.preventDefault();
        var d = s.parentNode, opening = !d.open || d._closing;
        if (opening) {
            Array.prototype.forEach.call(d.parentNode.children, function (x) {
                if (x !== d && x.tagName === 'DETAILS' && x.open && !x._closing) faqSlide(x, false);
            });
        }
        faqSlide(d, opening);
    });

    /* Close buttons for alerts: data-hide="id" */
    on(doc, 'click', function (e) {
        var b = e.target.closest ? e.target.closest('[data-hide]') : null;
        var t = b && doc.getElementById(b.getAttribute('data-hide'));
        if (t) t.classList.add('is-hidden');
    });

    /* Review form: posts with photos, then adds the new card to the list */
    function esc(v) { var d = doc.createElement('div'); d.textContent = v == null ? '' : String(v); return d.innerHTML; }
    function alertHtml(tone, icon, msg) { return '<div class="ag-alert ag-alert-' + tone + '"><i class="bi ' + icon + '"></i><div>' + msg + '</div></div>'; }
    function reviewCard(r) {
        var n = parseInt(r.stars, 10) || 5, stars = '', mail = '';
        for (var i = 1; i <= 5; i++) stars += '<i class="bi bi-star' + (i <= n ? '-fill' : '') + '"></i>';
        if (r.email) {
            var p = String(r.email).split('@'), u = p[0], dm = p[1] || '';
            mail = u.length > 3 ? u.substr(0, 2) + new Array(u.length - 2).join('*') + u.slice(-1) + '@' + dm : '***@' + dm;
        }
        var el = doc.createElement('article');
        el.className = 'ag-card ag-rcard is-new';
        el.setAttribute('data-stars', n);
        el.innerHTML =
            '<div class="ag-rcard-top"><span class="ag-stars" role="img" aria-label="' + n + ' out of 5 stars">' + stars + '</span><span class="ag-rcard-new">Just now</span></div>' +
            (r.city ? '<h3 class="ag-rcard-place"><i class="bi bi-geo-alt-fill"></i>' + esc(r.city) + '</h3>' : '') +
            '<p class="ag-rcard-text">' + esc(r.r_desc) + '</p>' +
            '<div class="ag-rcard-who"><span class="ag-avatar" aria-hidden="true">' + esc((r.name || 'C').charAt(0).toUpperCase()) + '</span>' +
            '<div><b>' + esc(r.name || 'Customer') + '</b><small>' + esc(mail) + '</small></div></div>';
        return el;
    }
    $$('form.ag-review-form').forEach(function (form) {
        var box = doc.getElementById(form.getAttribute('data-result'));
        var btn = form.querySelector('[type="submit"]');
        on(form, 'submit', function (e) {
            e.preventDefault();
            var need = ['name', 'email', 'review'].filter(function (k) { var f = form.elements[k]; return !f || !f.value.trim(); });
            if (need.length) { box.innerHTML = alertHtml('err', 'bi-exclamation-triangle-fill', 'Please fill in your name, email and review.'); return; }
            var fd = new FormData(form);
            fd.append('ajax', '1');
            btn.disabled = true;
            box.innerHTML = '<p class="ag-form-wait">Sending your review...</p>';
            fetch(form.getAttribute('data-url'), { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (res) { return res.json(); })
                .then(function (d) {
                    btn.disabled = false;
                    if (d.status !== 'success') { box.innerHTML = alertHtml('err', 'bi-exclamation-triangle-fill', esc(d.message || 'Your review could not be sent.')); return; }
                    var msg = esc(d.message || 'Thank you. Your review has been posted.');
                    box.innerHTML = alertHtml('ok', 'bi-check-circle-fill', msg);
                    var page = doc.getElementById('pageSuccessAlert'), txt = doc.getElementById('pageSuccessText');
                    if (page && txt) { txt.innerHTML = msg; page.classList.remove('is-hidden'); }
                    var list = doc.getElementById('reviewsList'), empty = doc.getElementById('initialEmptyAlert');
                    if (empty) empty.classList.add('is-hidden');
                    if (list && d.review) list.insertBefore(reviewCard(d.review), list.firstChild);
                    form.reset();
                    setTimeout(function () {
                        modalClose(doc.getElementById('reviewModal'));
                        box.innerHTML = '';
                    }, 1400);
                })
                .catch(function () {
                    btn.disabled = false;
                    box.innerHTML = alertHtml('err', 'bi-exclamation-triangle-fill', 'Your review could not be sent. Please try again.');
                });
        });
    });

    /* Shipment tracking */
    var track = doc.getElementById('trackingForm');
    if (track) {
        var tLoad = doc.getElementById('trackingLoader'), tErr = doc.getElementById('trackingError'),
            tRes = doc.getElementById('trackingResult'), tBtn = track.querySelector('[type="submit"]');
        var setText = function (id, v) { var el = doc.getElementById(id); if (el) el.textContent = v || '-'; };
        var showErr = function (msg) { tErr.textContent = msg; tErr.classList.remove('is-hidden'); };
        on(track, 'submit', function (e) {
            e.preventDefault();
            var val = track.elements.trackingNumber.value.trim();
            if (!val) { showErr('Please enter your tracking ID or LR number.'); return; }
            tLoad.classList.remove('is-hidden');
            tErr.classList.add('is-hidden');
            tRes.classList.add('is-hidden');
            tBtn.disabled = true;
            fetch(track.getAttribute('data-url'), { method: 'POST', body: new FormData(track), headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (res) { return res.json(); })
                .then(function (d) {
                    tLoad.classList.add('is-hidden');
                    tBtn.disabled = false;
                    if (d.status !== 'success' || !d.main) { showErr(d.message || 'We could not find that number.'); return; }
                    var m = d.main;
                    setText('resLrNo', m.lr_no || m.tracking_id || val);
                    setText('resCustomer', m.c_name);
                    setText('resFrom', m.ship_from);
                    setText('resTo', m.ship_to);
                    setText('resDeliveryDate', m.ex_del_date);
                    var tl = doc.getElementById('timelineList'), steps = d.timeline || [];
                    tl.innerHTML = '';
                    if (!steps.length) tl.innerHTML = '<li class="is-last"><p>We have your booking. Updates will show here once the goods are on the move.</p></li>';
                    steps.forEach(function (s, i) {
                        var li = doc.createElement('li');
                        if (i === steps.length - 1) li.className = 'is-last';
                        li.innerHTML = '<div class="ag-tl-top"><b>' + esc(s.place || 'Update') + '</b><small>' + esc((s.date || '') + ' ' + (s.time || '')) + '</small></div>' +
                            '<p>' + esc(s.remarks || 'Status updated.') + '</p>';
                        tl.appendChild(li);
                    });
                    tRes.classList.remove('is-hidden');
                })
                .catch(function () {
                    tLoad.classList.add('is-hidden');
                    tBtn.disabled = false;
                    showErr('Tracking details could not be loaded. Please try again.');
                });
        });
    }

    /* Broken images fall back to their data-fallback picture */
    $$('img[data-fallback]').forEach(function (img) {
        function swap() { var f = img.getAttribute('data-fallback'); img.removeAttribute('data-fallback'); if (f) img.src = f; }
        if (img.complete && img.naturalWidth === 0 && img.getAttribute('src')) swap();
        else on(img, 'error', swap);
    });

    /* Back to top */
    $$('.ag-to-top').forEach(function (a) {
        on(a, 'click', function (e) { e.preventDefault(); W.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }); });
    });

    /* Reveal on scroll */
    var reveal = $$('[data-reveal]');
    if (!('IntersectionObserver' in W) || reduce) {
        reveal.forEach(function (el) { el.classList.add('is-in'); });
    } else {
        body.classList.add('ag-js');
        var io = new IntersectionObserver(function (list) {
            list.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        reveal.forEach(function (el) { io.observe(el); });
    }

    /* Reviews: slow auto-scroll; swipe, drag or arrows take over, auto resumes after 3s idle.
       The track holds the reviews twice, so jumping by one set's width loops seamlessly. */
    $$('[data-notes]').forEach(function (box) {
        var notes = box.querySelector('.ag-notes-track').children;
        if (notes.length < 2) return;
        var sec = box.closest('section') || doc;
        var pos = 0, hover = false, held = false, last = 0, visible = !('IntersectionObserver' in W), dragX = 0, dragStart = 0, moved = false;
        function half() { return notes[notes.length / 2].offsetLeft - notes[0].offsetLeft; }
        function step() { return notes[1].offsetLeft - notes[0].offsetLeft; }
        function idle() { return Date.now() - last > 3000; }
        function poke() { last = Date.now(); }
        function wrap() {
            var h = half();
            if (h > 0 && box.scrollLeft >= h) box.scrollLeft -= h;
            else if (h > 0 && box.scrollLeft <= 0) box.scrollLeft += h;
        }
        (function auto() {
            if (visible && !hover && !held && idle()) { pos += 0.45; box.scrollLeft = pos; if (box.scrollLeft >= half()) { wrap(); pos = box.scrollLeft; } }
            else pos = box.scrollLeft;
            W.requestAnimationFrame(auto);
        })();
        on(box, 'scroll', function () { if (held || !idle()) wrap(); }, { passive: true });
        on(box, 'wheel', poke, { passive: true });
        on(box, 'touchstart', function () { held = true; poke(); }, { passive: true });
        on(box, 'touchend', function () { held = false; poke(); }, { passive: true });
        on(box, 'mouseenter', function () { hover = true; });
        on(box, 'mouseleave', function () { hover = false; });
        on(box, 'pointerdown', function (e) {
            if (e.pointerType !== 'mouse' || e.button !== 0) return;
            held = true; moved = false; dragX = e.clientX; dragStart = box.scrollLeft;
            box.setPointerCapture(e.pointerId);
        });
        on(box, 'pointermove', function (e) {
            if (!held || e.pointerType !== 'mouse') return;
            var dx = e.clientX - dragX;
            if (Math.abs(dx) > 4) { moved = true; box.classList.add('is-dragging'); }
            box.scrollLeft = dragStart - dx; wrap();
            dragStart = box.scrollLeft + dx;   // stays correct after a loop jump
        });
        function endDrag(e) { if (e.pointerType === 'mouse') { held = false; poke(); box.classList.remove('is-dragging'); } }
        on(box, 'pointerup', endDrag);
        on(box, 'pointercancel', endDrag);
        on(box, 'click', function (e) { if (moved) { e.preventDefault(); e.stopPropagation(); moved = false; } }, true);
        function go(dir) {
            poke();
            var h = half(), st = step();
            if (dir < 0 && box.scrollLeft - st <= 0) box.scrollLeft += h;   // move to the other copy first,
            if (dir > 0 && box.scrollLeft + st >= h) box.scrollLeft -= h;   // so the smooth scroll never crosses the seam
            box.scrollBy({ left: dir * st, behavior: 'smooth' });
        }
        var p = sec.querySelector('[data-notes-prev]'), n = sec.querySelector('[data-notes-next]');
        if (p) on(p, 'click', function () { go(-1); });
        if (n) on(n, 'click', function () { go(1); });
        if ('IntersectionObserver' in W) new IntersectionObserver(function (en) { visible = en[0].isIntersecting; }).observe(box);
    });

    /* Floating labels: the field's placeholder (or the hero's small caption) sits in the box
       and floats onto the top border on focus / when filled. Fields with their own <label> are skipped. */
    var SKIP = /^(hidden|checkbox|radio|submit|button|reset|file|range|color|image)$/i, fields = [];
    function sentence(s) {
        s = (s || '').replace(/\s+/g, ' ').trim();
        return s && s === s.toUpperCase() ? s.charAt(0) + s.slice(1).toLowerCase() : s;
    }
    function measure(f) {                                         // reads only
        var el = f.el;
        if (!el.offsetWidth) return null;                         // hidden (closed modal): ResizeObserver retries
        var cs = W.getComputedStyle(el);
        var x = el.offsetLeft + parseFloat(cs.paddingLeft) + parseFloat(cs.borderLeftWidth);
        var y = el.tagName === 'TEXTAREA'
            ? el.offsetTop + parseFloat(cs.borderTopWidth) + parseFloat(cs.paddingTop) + (parseFloat(cs.lineHeight) || parseFloat(cs.fontSize) * 1.4) / 2
            : el.offsetTop + el.offsetHeight / 2;
        var bg = cs.backgroundColor, ph = f.color;
        if (!bg || bg === 'transparent' || bg === 'rgba(0, 0, 0, 0)') bg = '#fff';
        if (!ph) { try { ph = W.getComputedStyle(el, '::placeholder').color; } catch (e) {} }
        return { x: x, y: y, top: el.offsetTop, bg: bg, ph: ph, ff: cs.fontFamily, fs: cs.fontSize, mw: Math.max(40, el.offsetWidth - (x - el.offsetLeft) - 14) };
    }
    function apply(f, v) {                                        // writes only
        if (!v) return;
        var s = f.label.style;
        s.setProperty('--fl-x', v.x + 'px');
        s.setProperty('--fl-y', v.y + 'px');
        s.setProperty('--fl-top', v.top + 'px');
        s.setProperty('--fl-bg', v.bg);
        if (v.ph && v.ph !== 'transparent' && v.ph !== 'rgba(0, 0, 0, 0)') s.setProperty('--fl-color', v.ph);
        s.fontFamily = v.ff;
        s.fontSize = v.fs;
        s.maxWidth = v.mw + 'px';
    }
    function placeAll(list) {                                     // all reads first, then all writes: one layout pass
        var vals = list.map(measure);
        list.forEach(function (f, i) { apply(f, vals[i]); });
    }
    var flRO = 'ResizeObserver' in W ? new ResizeObserver(function (entries) {
        placeAll(entries.map(function (en) { return en.target.agFl; }).filter(Boolean));
    }) : null;
    function state(f) {
        f.box.classList.toggle('ag-fl-filled', f.el.value !== '');
        f.box.classList.toggle('ag-fl-focus', doc.activeElement === f.el);
    }
    $$('form input, form textarea, form select').forEach(function (el) {
        if (SKIP.test(el.type || '') || el.closest('.input-group')) return;
        var prev = el.previousElementSibling;
        while (prev && prev.tagName === 'I') prev = prev.previousElementSibling;
        if (prev && prev.tagName === 'LABEL') return;
        var tag = el.closest('.ag-tag-field'), cap = tag && tag.querySelector('small'), sel = el.tagName === 'SELECT';
        var text = sentence(cap ? cap.textContent : sel ? (el.options[0] && el.options[0].value === '' ? el.options[0].text : '') : el.getAttribute('placeholder'));
        if (!text) return;

        var box = el.parentElement, label = doc.createElement('span');
        label.className = 'ag-fl-label';
        label.setAttribute('aria-hidden', 'true');
        label.textContent = text;
        el.insertAdjacentElement('afterend', label);
        if (!el.getAttribute('aria-label')) el.setAttribute('aria-label', text);   // caption gets hidden, keep a name
        var f = { el: el, box: box, label: label, color: sel && !cap ? W.getComputedStyle(el).color : '' };
        box.classList.add('ag-fl-box');
        if (cap) { cap.classList.add('ag-fl-caption'); box.classList.add('ag-fl-keep-ph'); }
        else if (!sel) el.setAttribute('placeholder', ' ');
        if (sel) box.classList.add('ag-fl-select');

        ['focus', 'blur', 'input', 'change'].forEach(function (ev) { on(el, ev, function () { state(f); }); });
        if (el.form && !el.form.agFl) { el.form.agFl = true; on(el.form, 'reset', function () { setTimeout(function () { fields.forEach(state); }); }); }
        fields.push(f);
        state(f);
        el.agFl = f;
        if (flRO) flRO.observe(el);                              // first callback places every label in one batch
    });
    if (!flRO) placeAll(fields);
})();
