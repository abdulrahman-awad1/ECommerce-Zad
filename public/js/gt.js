/* =====================================================================
   Golden Touch Furniture — جافا سكريبت واجهة اليوزر
   الأدراج (القائمة والسلة)، البحث، تسجيل الدخول، القوايم المنسدلة،
   التنبيهات، أنيميشن الظهور، معرض صور المنتج، الكمية، الفلاتر.
   ===================================================================== */
(function () {
    'use strict';

    document.documentElement.classList.add('js');

    const $  = (sel, ctx = document) => ctx.querySelector(sel);
    const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));
    const scrim = $('[data-scrim]');
    let openLayer = null;
    let lastFocus = null;

    /* ---------- فتح وقفل الطبقات (درج / بحث / مودال / فلاتر) ---------- */
    function openPanel(id, trigger) {
        const el = document.getElementById(id);
        if (!el) return;
        if (openLayer && openLayer !== el) closePanel(false);
        lastFocus = trigger || document.activeElement;
        el.classList.add('is-open');
        el.setAttribute('aria-hidden', 'false');
        if (!el.classList.contains('search-panel') && !el.classList.contains('modal')) scrim?.classList.add('is-visible');
        document.body.classList.add('is-locked');
        openLayer = el;
        // على الكمبيوتر نركّز على أول خانة كتابة، وعلى الموبايل على الكارت نفسه عشان الكيبورد ما يفتحش لوحده
        const touch = window.matchMedia('(hover: none)').matches;
        const focusTarget = (!touch && (el.querySelector('.is-active input:not([type=hidden])') || el.querySelector('input:not([type=hidden])')))
            || el.querySelector('.modal__card') || el.querySelector('button, a');
        setTimeout(() => focusTarget && focusTarget.focus({ preventScroll: true }), 80);
    }

    function closePanel(restoreFocus = true) {
        if (!openLayer) return;
        openLayer.classList.remove('is-open');
        openLayer.setAttribute('aria-hidden', 'true');
        scrim?.classList.remove('is-visible');
        document.body.classList.remove('is-locked');
        openLayer = null;
        if (restoreFocus && lastFocus) lastFocus.focus?.({ preventScroll: true });
    }

    document.addEventListener('click', (e) => {
        const opener = e.target.closest('[data-open]');
        if (opener) {
            e.preventDefault();
            const tab = opener.getAttribute('data-auth-tab');
            if (tab) switchAuth(tab);
            openPanel(opener.getAttribute('data-open'), opener);
            return;
        }
        if (e.target.closest('[data-close]') || e.target === scrim) { closePanel(); return; }
        if (openLayer && openLayer.classList.contains('modal') && e.target === openLayer) closePanel();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') { closePanel(); closeDropdowns(); }
        // اختصار البحث: "/" أو Ctrl+K
        const typing = /input|textarea|select/i.test(document.activeElement?.tagName || '');
        if (!typing && (e.key === '/' || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k'))) {
            e.preventDefault();
            openPanel('searchPanel');
        }
    });

    /* ---------- القوايم المنسدلة ---------- */
    function closeDropdowns(except) {
        $$('[data-dropdown].is-open').forEach(d => { if (d !== except) d.classList.remove('is-open'); });
    }
    document.addEventListener('click', (e) => {
        const toggle = e.target.closest('[data-dropdown-toggle]');
        if (toggle) {
            const dd = toggle.closest('[data-dropdown]');
            closeDropdowns(dd);
            dd.classList.toggle('is-open');
            return;
        }
        if (!e.target.closest('[data-dropdown]')) closeDropdowns();
    });

    /* ---------- الهيدر عند السكرول ---------- */
    const header = $('#siteHeader');
    const onScroll = () => header && header.classList.toggle('is-scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    /* ---------- تسجيل الدخول / حساب جديد ---------- */
    function switchAuth(mode) {
        $$('.tabs [data-auth-switch]').forEach(b => b.classList.toggle('is-active', b.dataset.authSwitch === mode));
        $$('[data-auth-pane]').forEach(p => p.classList.toggle('is-active', p.dataset.authPane === mode));
    }
    $$('[data-auth-switch]').forEach(b => b.addEventListener('click', () => {
        switchAuth(b.dataset.authSwitch);
        if (!window.matchMedia('(hover: none)').matches) {
            $(`[data-auth-pane="${b.dataset.authSwitch}"] input:not([type=hidden])`)?.focus();
        }
    }));

    /* إظهار/إخفاء كلمة المرور */
    document.addEventListener('click', (e) => {
        const t = e.target.closest('[data-pw-toggle]');
        if (!t) return;
        const input = t.parentElement.querySelector('input');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        t.querySelector('i').className = show ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        t.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
    });
    const authModal = $('#authModal');
    if (authModal && authModal.dataset.autopen) {
        switchAuth(authModal.dataset.autopen);
        openPanel('authModal');
    }

    /* ---------- التنبيهات ---------- */
    function dismissToast(t) {
        if (!t || t.classList.contains('is-leaving')) return;
        t.classList.add('is-leaving');
        setTimeout(() => t.remove(), 350);
    }
    $$('[data-toast]').forEach(t => {
        t.querySelector('[data-toast-close]')?.addEventListener('click', () => dismissToast(t));
        setTimeout(() => dismissToast(t), 4500);
    });

    /* ---------- البحث المباشر ---------- */
    const searchInput = $('#searchInput');
    const results = $('#searchResults');
    if (searchInput && results) {
        const url = searchInput.dataset.searchUrl;
        let timer, controller;
        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
        const hint = (msg) => { results.innerHTML = `<p class="search-panel__hint">${msg}</p>`; };

        searchInput.addEventListener('input', () => {
            const q = searchInput.value.trim();
            clearTimeout(timer);
            if (q.length < 2) { hint('اكتب حرفين على الأقل للبحث'); return; }
            hint('<i class="fa-solid fa-spinner fa-spin"></i> جاري البحث...');
            timer = setTimeout(() => {
                controller?.abort();
                controller = new AbortController();
                fetch(`${url}?q=${encodeURIComponent(q)}`, { signal: controller.signal, headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(data => {
                        if (!data.length) { hint(`مفيش نتائج لـ "<strong>${esc(q)}</strong>"، جرّب كلمة تانية.`); return; }
                        results.innerHTML = data.map((room, i) => `
                            <a class="s-result" href="${esc(room.url)}" style="animation-delay:${i * 40}ms">
                                <img src="${esc(room.image || '/images/logo-full.jpg')}" alt="" loading="lazy">
                                <div><h4>${esc(room.name)}</h4><p>${esc(room.description)}</p></div>
                                <strong>${room.price ? esc(room.price) + ' ج.م' : 'السعر عند الاستفسار'}</strong>
                            </a>`).join('');
                    })
                    .catch(err => { if (err.name !== 'AbortError') hint('حصلت مشكلة في البحث، حاول تاني.'); });
            }, 250);
        });
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') { e.preventDefault(); results.querySelector('a')?.focus(); }
        });
        results.addEventListener('keydown', (e) => {
            const items = $$('a', results);
            const idx = items.indexOf(document.activeElement);
            if (e.key === 'ArrowDown' && idx < items.length - 1) { e.preventDefault(); items[idx + 1].focus(); }
            if (e.key === 'ArrowUp') { e.preventDefault(); (idx > 0 ? items[idx - 1] : searchInput).focus(); }
        });
    }

    /* ---------- أنيميشن الظهور ---------- */
    const revealEls = $$('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const siblings = el.parentElement ? $$(':scope > [data-reveal]', el.parentElement) : [];
                el.style.transitionDelay = `${Math.min(siblings.indexOf(el), 6) * 70}ms`;
                el.classList.add('is-in');
                io.unobserve(el);
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
        revealEls.forEach(el => io.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('is-in'));
    }

    /* ---------- عداد الكمية ---------- */
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-qty]');
        if (!btn) return;
        const wrap = btn.closest('.qty');
        const input = wrap?.querySelector('input');
        if (!input) return;
        const min = parseInt(input.min || '1', 10);
        const max = parseInt(input.max || '999', 10);
        const next = Math.min(max, Math.max(min, (parseInt(input.value, 10) || 1) + parseInt(btn.dataset.qty, 10)));
        if (next === parseInt(input.value, 10)) return;
        input.value = next;
        input.dispatchEvent(new Event('change', { bubbles: true }));
        // في صفحة السلة: احفظ التعديل تلقائياً
        const form = btn.closest('form[data-autosubmit]');
        if (form) {
            clearTimeout(form._t);
            form._t = setTimeout(() => form.submit(), 450);
        }
    });

    /* ---------- معرض صور المنتج ---------- */
    const gallery = $('[data-gallery]');
    if (gallery) {
        const main = $('.gallery__main', gallery);
        const mainImg = $('img', main);
        const thumbs = $$('.gallery__thumb', gallery);
        const counter = $('.gallery__count', gallery);
        let current = 0;

        const show = (i) => {
            if (!thumbs.length) return;
            current = (i + thumbs.length) % thumbs.length;
            const src = thumbs[current].dataset.src;
            mainImg.style.opacity = '0';
            setTimeout(() => { mainImg.src = src; mainImg.style.opacity = '1'; }, 150);
            thumbs.forEach((t, k) => t.classList.toggle('is-active', k === current));
            thumbs[current].scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
            if (counter) counter.textContent = `${current + 1} / ${thumbs.length}`;
        };
        thumbs.forEach((t, i) => t.addEventListener('click', () => show(i)));
        $('.gallery__nav--prev', gallery)?.addEventListener('click', (e) => { e.stopPropagation(); show(current - 1); });
        $('.gallery__nav--next', gallery)?.addEventListener('click', (e) => { e.stopPropagation(); show(current + 1); });

        // زووم بالماوس على الديسكتوب
        if (window.matchMedia('(hover: hover)').matches) {
            main.addEventListener('click', () => main.classList.toggle('is-zoom'));
            main.addEventListener('mousemove', (e) => {
                const r = main.getBoundingClientRect();
                main.style.setProperty('--zx', `${((e.clientX - r.left) / r.width) * 100}%`);
                main.style.setProperty('--zy', `${((e.clientY - r.top) / r.height) * 100}%`);
            });
            main.addEventListener('mouseleave', () => main.classList.remove('is-zoom'));
        }

        // السحب على الموبايل
        let startX = null;
        main.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        main.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) show(current + (dx > 0 ? 1 : -1)); // RTL: السحب لليمين = التالي
            startX = null;
        });
    }

    /* ---------- زرار الشراء الثابت على الموبايل ---------- */
    const stickyBuy = $('[data-sticky-buy]');
    const buyForm = $('#buyForm');
    if (stickyBuy && buyForm && 'IntersectionObserver' in window) {
        new IntersectionObserver(([entry]) => {
            const on = !entry.isIntersecting && entry.boundingClientRect.top < 0;
            stickyBuy.classList.toggle('is-visible', on);
            document.body.classList.toggle('sticky-on', on);
        }).observe(buyForm);
    }

    /* ---------- عرض المزيد (تحميل الصفحة الجاية من غير reload) ---------- */
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-load-more]');
        const grid = $('[data-products-grid]');
        if (!btn || !grid) return;
        e.preventDefault();
        if (btn.classList.contains('is-loading')) return;

        btn.classList.add('is-loading');
        try {
            const res = await fetch(btn.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!res.ok) throw new Error(res.status);
            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');

            const cards = $$('[data-products-grid] > *', doc);
            cards.forEach(card => {
                card.querySelectorAll('[data-reveal]').forEach(el => el.classList.add('is-in'));
                card.classList.add('is-in');
                grid.appendChild(document.importNode(card, true));
            });

            // استبدال شريط الصفحات بالجديد (بيشيل الزرار لو دي آخر صفحة)
            const nextPager = $('[data-pager]', doc);
            const pager = btn.closest('[data-pager]');
            if (nextPager) pager.replaceWith(document.importNode(nextPager, true));
            else pager.remove();

            // تركيز على أول منتج جديد عشان مستخدمي الكيبورد وقارئ الشاشة
            grid.children[grid.children.length - cards.length]?.querySelector('a')?.focus({ preventScroll: true });
        } catch (err) {
            window.location.href = btn.href; // لو حصل خطأ، نفتح الصفحة الجاية عادي
        }
    });

    /* ---------- فلاتر المعرض ---------- */
    $$('[data-autosort]').forEach(sel => sel.addEventListener('change', () => sel.form.submit()));

    /* ---------- منع الضغط المتكرر على أزرار الإرسال ---------- */
    document.addEventListener('submit', (e) => {
        const form = e.target;
        const btn = form.querySelector('button[type=submit]');
        if (!btn || form.dataset.noLock !== undefined) return;
        if (form._submitted) { e.preventDefault(); return; }
        form._submitted = true;
        btn.setAttribute('aria-busy', 'true');
        btn.style.opacity = '.75';
        btn.style.pointerEvents = 'none';
    });

    /* ---------- الرجوع بالـ Back يعيد تحميل الصفحة (عشان السلة تبقى محدثة) ---------- */
    window.addEventListener('pageshow', (e) => { if (e.persisted) window.location.reload(); });
})();
