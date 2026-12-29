/* AATech Integrated Solutions Ltd - front-end behaviours */
(function () {
    'use strict';

    // Sticky navbar shadow on scroll
    var nav = document.querySelector('.site-nav');
    if (nav) {
        var onScroll = function () {
            if (window.scrollY > 12) { nav.classList.add('scrolled'); }
            else { nav.classList.remove('scrolled'); }
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // Admin sidebar toggle (mobile)
    var toggle = document.querySelector('[data-admin-toggle]');
    var sidebar = document.querySelector('.admin-sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    // Auto-dismiss alerts after 6 seconds
    document.querySelectorAll('.alert-autohide').forEach(function (el) {
        setTimeout(function () {
            el.classList.add('fade');
            setTimeout(function () { el.remove(); }, 400);
        }, 6000);
    });

    // Image preview for file inputs with data-preview
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.getAttribute('data-preview'));
            if (target && input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    target.src = e.target.result;
                    target.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        });
    });

    // Confirm before destructive actions
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-confirm'))) { e.preventDefault(); }
        });
    });

    // Copy-to-clipboard buttons
    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var value = btn.getAttribute('data-copy');
            navigator.clipboard && navigator.clipboard.writeText(value);
            var original = btn.textContent;
            btn.textContent = 'Copied!';
            setTimeout(function () { btn.textContent = original; }, 1500);
        });
    });
})();
