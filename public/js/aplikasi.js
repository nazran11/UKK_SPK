(function () {
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    var app = document.querySelector('.app');

    // Clock
    var time = document.querySelector('[data-time]');
    var date = document.querySelector('[data-date]');
    var greeting = document.querySelector('[data-greet]');

    function updateClock() {
        var now = new Date();

        if (time) {
            time.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false,
                timeZone: 'Asia/Jakarta'
            }).replace(/\./g, ':');
        }

        if (date) {
            date.textContent = now.toLocaleDateString('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
                timeZone: 'Asia/Jakarta'
            }) + ' WIB';
        }

        if (greeting) {
            var hour = Number(now.toLocaleString('en-GB', { hour: '2-digit', hour12: false, timeZone: 'Asia/Jakarta' }));
            greeting.textContent = hour < 11 ? 'Selamat pagi' : hour < 15 ? 'Selamat siang' : hour < 18 ? 'Selamat sore' : 'Selamat malam';
        }
    }

    updateClock();
    setInterval(updateClock, 1000);

    // Count-up
    function animateCount(element) {
        var target = Number(element.dataset.count || 0);
        if (reduceMotion) {
            element.textContent = target;
            return;
        }

        var started = performance.now();
        function run(now) {
            var progress = Math.min((now - started) / 900, 1);
            element.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3)));
            if (progress < 1) requestAnimationFrame(run);
        }
        requestAnimationFrame(run);
    }

    // Bars and progress
    document.querySelectorAll('.bars').forEach(function (bars) {
        bars.classList.add('go');
    });

    document.querySelectorAll('[data-w]').forEach(function (progress) {
        progress.style.width = progress.dataset.w;
    });

    document.querySelectorAll('[data-count]').forEach(animateCount);

    document.querySelectorAll('img[data-image-fallback], img[src*="/lampiran/"]').forEach(function (image) {
        var fallback = document.createElement('div');
        var title = document.createElement('b');
        var existingFallback = image.nextElementSibling;
        if (existingFallback && (existingFallback.classList.contains('image-fallback') || existingFallback.classList.contains('avatar-fallback'))) {
            fallback = existingFallback;
        } else {
            fallback.className = 'empty image-fallback';
            fallback.hidden = true;
            title.textContent = 'Foto tidak dapat dimuat';
            fallback.appendChild(title);
            fallback.appendChild(document.createTextNode(' File lampiran tidak tersedia.'));
            image.insertAdjacentElement('afterend', fallback);
        }

        function showFallback() {
            image.hidden = true;
            fallback.hidden = false;
        }

        image.addEventListener('error', showFallback);
        if (image.complete && !image.naturalWidth) showFallback();
    });

    // Password visibility
    document.querySelectorAll('[data-pw]').forEach(function (button) {
        var input = document.getElementById(button.dataset.pw);
        if (!input) return;

        button.setAttribute('aria-pressed', 'false');
        button.setAttribute('aria-label', 'Tampilkan kata sandi');

        button.addEventListener('click', function () {
            var willShow = input.type === 'password';
            input.type = willShow ? 'text' : 'password';
            button.setAttribute('aria-pressed', willShow ? 'true' : 'false');
            button.setAttribute('aria-label', willShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

            var text = button.querySelector('[data-pw-text]');
            if (text) text.textContent = willShow ? 'Sembunyikan' : 'Tampilkan';
        });
    });

    // Sidebar
    if (app) {
        document.querySelectorAll('button[data-collapse]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (window.innerWidth < 900) {
                    app.classList.toggle('open');
                } else {
                    app.classList.toggle('col');
                }
            });
        });

        document.querySelectorAll('.side a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 900) app.classList.remove('open');
            });
        });
    }

    // Dropdown
    function closeDropdowns() {
        document.querySelectorAll('.dd.open').forEach(function (item) {
            item.classList.remove('open');
        });
    }

    document.querySelectorAll('[data-dd]').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            var dropdown = button.closest('.dd');
            var shouldOpen = dropdown && !dropdown.classList.contains('open');
            closeDropdowns();
            if (shouldOpen) dropdown.classList.add('open');
        });
    });

    document.addEventListener('click', closeDropdowns);

    // Toast
    window.toast = function (message) {
        var container = document.querySelector('#toasts');
        if (!container) return;

        var toast = document.createElement('div');
        toast.className = 'toast';
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        container.appendChild(toast);

        setTimeout(function () {
            toast.classList.add('out');
            setTimeout(function () { toast.remove(); }, 300);
        }, 3200);
    };

    document.querySelectorAll('[data-toast]').forEach(function (button) {
        button.addEventListener('click', function () {
            window.toast(button.dataset.toast);
        });
    });

    document.querySelectorAll('[data-auto-toast]').forEach(function (toast) {
        toast.querySelector('.toast-close').addEventListener('click', function () {
            toast.classList.add('out');
            setTimeout(function () { toast.remove(); }, 300);
        });
        setTimeout(function () {
            toast.classList.add('out');
            setTimeout(function () { toast.remove(); }, 300);
        }, 4200);
    });

    window.closeBootstrapModal = function (modal) {
        if (!modal) return;
        var instance = typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal
            ? window.bootstrap.Modal.getInstance(modal)
            : null;
        if (instance) instance.hide();
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        modal.removeAttribute('aria-modal');
        modal.style.display = 'none';
        document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) { backdrop.remove(); });
        document.body.classList.remove('modal-open');
        document.body.style.paddingRight = '0px';
        document.body.style.overflow = '';
    };

    window.openBootstrapModal = function (modal) {
        if (!modal || typeof window.bootstrap === 'undefined' || !window.bootstrap.Modal) return false;
        document.querySelectorAll('.modal.show').forEach(function (openModal) {
            if (openModal === modal) return;
            var openInstance = window.bootstrap.Modal.getInstance(openModal);
            if (openInstance) openInstance.hide();
            openModal.classList.remove('show');
            openModal.setAttribute('aria-hidden', 'true');
        });
        var instance = window.bootstrap.Modal.getOrCreateInstance(modal);
        if (instance._scrollBar) {
            instance._scrollBar.hide = function () {};
            instance._scrollBar.reset = function () {};
        }
        document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
            backdrop.remove();
        });
        document.body.classList.remove('modal-open');
        document.body.style.paddingRight = '0px';
        instance.show();
        return true;
    };

    // Logout confirmation
    var logoutModal = document.getElementById('logout-confirm-modal');
    var logoutForm = document.getElementById('logout-confirm-form');

    document.querySelectorAll('form[action]').forEach(function (form) {
        if (!/\/logout(?:\/)?$/.test(form.action)) return;

        var submitButton = form.querySelector('button[type="submit"]');
        if (!submitButton) return;

        submitButton.type = 'button';
        submitButton.addEventListener('click', function (event) {
            event.preventDefault();
            if (!logoutModal || !logoutForm) return;

            closeDropdowns();
            logoutForm.action = form.action;
            if (!window.openBootstrapModal || !window.openBootstrapModal(logoutModal)) {
                logoutModal.classList.add('open');
                document.body.style.overflow = 'hidden';
            }
        });
    });

    // Modal
    function openModal(modal) {
        if (!modal) return;
        if (modal.classList.contains('modal')) {
            if (window.openBootstrapModal(modal)) return;
        }
        document.body.style.overflow = 'hidden';
        document.querySelectorAll('.ov.open').forEach(function (openModal) {
            openModal.classList.remove('open');
        });
        modal.classList.add('open');
        modal.querySelector('.md')?.setAttribute('tabindex', '-1');
    }

    window.openAppModal = openModal;

    document.addEventListener('shown.bs.modal', function () {
        document.body.style.paddingRight = '0px';
    });

    document.addEventListener('hidden.bs.modal', function () {
        document.body.style.paddingRight = '0px';
        if (!document.querySelector('.ov.open')) document.body.style.overflow = '';
    });

    document.addEventListener('pointerdown', function (event) {
        var trigger = event.target.closest('[data-open], [data-detail], [data-edit], [data-delete]');
        if (!trigger) return;
        var side = document.getElementById('side');
        window.__modalScrollState = {
            x: window.scrollX,
            y: window.scrollY,
            sideTop: side ? side.scrollTop : 0,
            paddingRight: document.body.style.paddingRight
        };
    }, true);

    function closeModal(modal) {
        modal.classList.remove('open');
        var remainingModal = document.querySelector('.ov.open');
        if (remainingModal) return;
        document.body.style.overflow = '';
        document.body.style.paddingRight = '0px';
    }

    document.querySelectorAll('[data-open]').forEach(function (button) {
        button.addEventListener('click', function () {
            var modal = document.getElementById(button.dataset.open);
            if (!modal) return;
            closeDropdowns();
            openModal(modal);
        });
    });

    document.querySelectorAll('.ov').forEach(function (overlay) {
        overlay.addEventListener('click', function (event) {
            if (event.target === overlay || event.target.closest('[data-close]')) {
                closeModal(overlay);
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (event.target && event.target.classList.contains('modal-backdrop')) {
            var openModal = document.querySelector('.modal.show');
            if (openModal) window.closeBootstrapModal(openModal);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;
        var bootstrapModal = document.querySelector('.modal.show');
        if (bootstrapModal && typeof window.bootstrap !== 'undefined' && window.bootstrap.Modal) {
            var instance = window.bootstrap.Modal.getInstance(bootstrapModal);
            if (instance) instance.hide();
            window.closeBootstrapModal(bootstrapModal);
            return;
        }
        var modal = document.querySelector('.ov.open');
        if (modal) closeModal(modal);
        else if (app) app.classList.remove('open');
    });

    // Keep route-active dropdown open; submenu navigation does not close it.
    document.querySelectorAll('.side details').forEach(function (details) {
        var summary = details.querySelector('summary');
        if (!summary) return;

        if (details.querySelector('.sub a.on')) {
            details.open = true;
        }

        function syncDropdownState() {
            summary.setAttribute('aria-expanded', details.open ? 'true' : 'false');
            details.classList.toggle('is-open', details.open);
        }

        syncDropdownState();
        details.addEventListener('toggle', syncDropdownState);

        details.querySelectorAll('.sub a').forEach(function (link) {
            link.addEventListener('click', function () {
                details.open = true;
            });
        });
    });
})();
