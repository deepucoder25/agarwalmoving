document.addEventListener("DOMContentLoaded", function () {
    // Inject custom validation styles
    if (!document.getElementById("validation-custom-styles")) {
        const style = document.createElement("style");
        style.id = "validation-custom-styles";
        style.innerHTML = `
            .input-error-highlight {
                border: 2px solid #ff3333 !important;
                box-shadow: 0 0 10px rgba(255, 51, 51, 0.5) !important;
                transition: all 0.3s ease-in-out !important;
            }
            .field-error-msg {
                color: #ff3333 !important;
                font-size: 0.75rem !important;
                font-weight: bold !important;
                margin-top: 5px !important;
                margin-bottom: 5px !important;
                text-align: left !important;
                padding-left: 10px !important;
                display: flex !important;
                align-items: center !important;
                gap: 5px !important;
                animation: fieldErrorFadeIn 0.3s ease-out !important;
            }
            .field-wrap .field-ico {
                top: 14px !important;
            }
            .field-wrap.top-ico .field-ico {
                top: 14px !important;
            }
            @keyframes fieldErrorFadeIn {
                from { opacity: 0; transform: translateY(-5px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    }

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
                
                // Force wrap if wrapper is a flex container
                const computedStyle = window.getComputedStyle(wrapper);
                if (computedStyle.display === "flex") {
                    wrapper.style.flexWrap = "wrap";
                }
                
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
                resultBox.innerHTML = "<p style='color:orange; font-weight:bold; font-size:0.9rem; padding: 10px;'>Please wait...</p>";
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
                    data = `
                        <div class='alert alert-success' style='margin-top: 15px;'>
                        <p style='color:green; font-weight:bold; margin-bottom: 0;'>Thank you! Your request has been submitted successfully.</p>
                        </div>
                    `;
                    form.reset();
                }

                if (resultBox) {
                    resultBox.innerHTML = data;
                    setTimeout(() => resultBox.innerHTML = "", 8000);
                }
            })
            .catch(err => {
                if (resultBox) {
                    resultBox.innerHTML = "<p style='color:red; font-weight:bold;'>Something went wrong! Please refresh the page and try again.</p>";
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
        var pos = 0, hover = false, held = false, last = 0, visible = true, dragX = 0, dragStart = 0, moved = false;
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
    function place(f) {
        var el = f.el, cs = W.getComputedStyle(el), s = f.label.style;
        if (!el.offsetWidth) return;                              // hidden (closed modal): ResizeObserver retries
        var x = el.offsetLeft + parseFloat(cs.paddingLeft) + parseFloat(cs.borderLeftWidth);
        var y = el.tagName === 'TEXTAREA'
            ? el.offsetTop + parseFloat(cs.borderTopWidth) + parseFloat(cs.paddingTop) + (parseFloat(cs.lineHeight) || parseFloat(cs.fontSize) * 1.4) / 2
            : el.offsetTop + el.offsetHeight / 2;
        var bg = cs.backgroundColor, ph = f.color;
        if (!bg || bg === 'transparent' || bg === 'rgba(0, 0, 0, 0)') bg = '#fff';
        if (!ph) { try { ph = W.getComputedStyle(el, '::placeholder').color; } catch (e) {} }
        s.setProperty('--fl-x', x + 'px');
        s.setProperty('--fl-y', y + 'px');
        s.setProperty('--fl-top', el.offsetTop + 'px');
        s.setProperty('--fl-bg', bg);
        if (ph && ph !== 'transparent' && ph !== 'rgba(0, 0, 0, 0)') s.setProperty('--fl-color', ph);
        s.fontFamily = cs.fontFamily;
        s.fontSize = cs.fontSize;
        s.maxWidth = Math.max(40, el.offsetWidth - (x - el.offsetLeft) - 14) + 'px';
    }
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
        if (W.getComputedStyle(box).position === 'static') box.style.position = 'relative';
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
        place(f); state(f);
        if ('ResizeObserver' in W) new ResizeObserver(function () { place(f); }).observe(el);
    });
})();
