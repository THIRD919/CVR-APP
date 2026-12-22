(function () {
    'use strict';

    /* ---------- Sticky nav shadow + mobile menu ---------- */
    var nav = document.querySelector('[data-nav]');
    var toggle = document.querySelector('[data-nav-toggle]');
    var menu = document.querySelector('[data-nav-menu]');

    window.addEventListener('scroll', function () {
        nav.toggleAttribute('data-scrolled', window.scrollY > 10);
    }, { passive: true });

    function setMenu(open) {
        menu.toggleAttribute('data-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'ปิดเมนู' : 'เปิดเมนู');
    }
    toggle.addEventListener('click', function () {
        setMenu(!menu.hasAttribute('data-open'));
    });
    menu.addEventListener('click', function (e) {
        if (e.target.closest('a')) setMenu(false);
    });
    document.addEventListener('click', function (e) {
        if (!nav.contains(e.target)) setMenu(false);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && menu.hasAttribute('data-open')) {
            setMenu(false);
            toggle.focus();
        }
    });
    // ตรงกับ breakpoint "nav" (≥1121px) ใน @theme
    window.matchMedia('(min-width: 1121px)').addEventListener('change', function (mq) {
        if (mq.matches) setMenu(false);
    });

    /* ---------- Dialog (เช่น หน้าต่าง "เข้าสู่ระบบ — Coming Soon") ---------- */
    document.querySelectorAll('[data-dialog-open]').forEach(function (btn) {
        var dlg = document.getElementById(btn.getAttribute('data-dialog-open'));
        if (!dlg || typeof dlg.showModal !== 'function') return;
        btn.addEventListener('click', function () { dlg.showModal(); });
    });
    document.querySelectorAll('dialog').forEach(function (dlg) {
        dlg.addEventListener('click', function (e) {
            // ปิดเมื่อกดปุ่มปิด หรือคลิกพื้นหลังนอกกล่อง
            if (e.target === dlg || e.target.closest('[data-dialog-close]')) dlg.close();
        });
    });

    /* ---------- Reveal on scroll ---------- */
    var targets = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        targets.forEach(function (el) { el.classList.add('reveal'); io.observe(el); });
    }
})();
