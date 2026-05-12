/* ============================================================
   MAIN.JS — Navbar, Dark Mode, Back-to-top, Toast
   ============================================================ */

/* Restore dark mode from localStorage before page renders */
(function () {
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
})();

document.addEventListener('DOMContentLoaded', function () {

    /* ----------------------------------------------------------
       NAVBAR SCROLL EFFECT
       ---------------------------------------------------------- */
    const navbar = document.getElementById('navbar');

    if (navbar) {
        function handleNavbarScroll() {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }

        window.addEventListener('scroll', handleNavbarScroll, { passive: true });
        handleNavbarScroll();
    }

    /* ----------------------------------------------------------
       MOBILE HAMBURGER MENU
       ---------------------------------------------------------- */
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', function () {
            const isOpen = navLinks.classList.toggle('open');
            hamburger.classList.toggle('open', isOpen);
            hamburger.setAttribute('aria-expanded', isOpen);
        });

        /* Close menu when a link is clicked */
        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('open');
                hamburger.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
            });
        });

        /* Close menu on outside click */
        document.addEventListener('click', function (e) {
            if (!navbar.contains(e.target)) {
                navLinks.classList.remove('open');
                hamburger.classList.remove('open');
                hamburger.setAttribute('aria-expanded', 'false');
            }
        });
    }

    /* ----------------------------------------------------------
       DARK MODE TOGGLE
       ---------------------------------------------------------- */
    const themeToggle = document.getElementById('themeToggle');

    if (themeToggle) {
        function updateThemeIcon() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            const icon = themeToggle.querySelector('i');
            if (icon) {
                icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
            }
            themeToggle.setAttribute('aria-label', isDark ? 'Activer le mode clair' : 'Activer le mode sombre');
        }

        updateThemeIcon();

        themeToggle.addEventListener('click', function () {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) {
                document.documentElement.removeAttribute('data-theme');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            }
            updateThemeIcon();
        });
    }

    /* ----------------------------------------------------------
       BACK TO TOP
       ---------------------------------------------------------- */
    const backToTop = document.getElementById('backToTop');

    if (backToTop) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 400) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        }, { passive: true });

        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ----------------------------------------------------------
       SCROLL DOWN ARROW
       ---------------------------------------------------------- */
    const scrollDown = document.querySelector('.scroll-down');
    if (scrollDown) {
        scrollDown.addEventListener('click', function () {
            const target = document.querySelector('.services') || document.querySelector('section:nth-of-type(2)');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

});

/* ----------------------------------------------------------
   PASSWORD VISIBILITY TOGGLE
   ---------------------------------------------------------- */
document.querySelectorAll('.toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var input = btn.parentElement.querySelector('input[type="password"], input[type="text"]');
        if (!input) return;
        var isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        var icon = btn.querySelector('i');
        if (icon) {
            icon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        }
    });
});

/* ----------------------------------------------------------
   PASSWORD STRENGTH CHECKER
   ---------------------------------------------------------- */
var passwordInput = document.getElementById('password');
if (passwordInput) {
    passwordInput.addEventListener('input', function () {
        var val = passwordInput.value;
        var strength = 0;
        if (val.length >= 8) strength++;
        if (/[A-Z]/.test(val)) strength++;
        if (/[0-9]/.test(val)) strength++;
        if (/[^A-Za-z0-9]/.test(val)) strength++;
        var bar = document.getElementById('strength-bar');
        if (bar) {
            bar.className = 'strength-bar' + (strength > 0 ? ' strength-' + strength : '');
        }
    });
}

/* ----------------------------------------------------------
   USER DROPDOWN MENU
   ---------------------------------------------------------- */
var userMenuBtn = document.querySelector('.user-avatar-btn');
var dropdown = document.querySelector('.dropdown-menu');
if (userMenuBtn && dropdown) {
    userMenuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        var isOpen = dropdown.classList.toggle('open');
        userMenuBtn.setAttribute('aria-expanded', isOpen);
    });
    document.addEventListener('click', function () {
        dropdown.classList.remove('open');
        if (userMenuBtn) userMenuBtn.setAttribute('aria-expanded', 'false');
    });
}

/* ----------------------------------------------------------
   LOGIN FORM LOADING STATE
   ---------------------------------------------------------- */
var loginForm = document.getElementById('login-form');
if (loginForm) {
    loginForm.addEventListener('submit', function () {
        var btn = loginForm.querySelector('.btn-auth-submit');
        if (!btn) return;
        btn.querySelector('.btn-text').style.display = 'none';
        btn.querySelector('.btn-spinner').style.display = 'inline-flex';
        btn.disabled = true;
    });
}

/* ----------------------------------------------------------
   REGISTER FORM LOADING STATE
   ---------------------------------------------------------- */
var registerForm = document.getElementById('register-form');
if (registerForm) {
    registerForm.addEventListener('submit', function () {
        var btn = registerForm.querySelector('.btn-auth-submit');
        if (!btn) return;
        btn.querySelector('.btn-text').style.display = 'none';
        btn.querySelector('.btn-spinner').style.display = 'inline-flex';
        btn.disabled = true;
    });
}

/* ----------------------------------------------------------
   TOAST NOTIFICATIONS (global helper)
   ---------------------------------------------------------- */
function showToast(message, type) {
    type = type || 'success';
    var container = document.querySelector('.toast-container');

    if (!container) {
        container = document.createElement('div');
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    var icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', info: 'fa-info-circle' };
    var icon = icons[type] || icons.info;

    var toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = '<i class="fas ' + icon + '"></i> ' + message;

    container.appendChild(toast);

    setTimeout(function () {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(20px)';
        toast.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        setTimeout(function () {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3000);
}

/* ----------------------------------------------------------
   LIVE SEARCH — Hero search bar
   ---------------------------------------------------------- */
(function () {
    const heroSearch = document.getElementById('hero-search');
    const searchResults = document.getElementById('search-results');
    if (!heroSearch || !searchResults) return;

    let timeout;

    heroSearch.addEventListener('input', function () {
        clearTimeout(timeout);
        const q = heroSearch.value.trim();
        if (q.length < 2) {
            searchResults.classList.add('hidden');
            return;
        }
        timeout = setTimeout(async function () {
            try {
                const res = await fetch('/search?q=' + encodeURIComponent(q));
                const data = await res.json();
                if (data.length === 0) {
                    searchResults.innerHTML = '<p class="search-no-result">Aucun résultat pour "' + q + '"</p>';
                } else {
                    searchResults.innerHTML = data.map(function (p) {
                        return '<a href="' + p.url + '" class="search-result-item">' +
                            '<img src="' + p.photo + '" alt="' + p.name + '" ' +
                            'onerror="this.src=\'https://ui-avatars.com/api/?name=' + encodeURIComponent(p.name) + '&background=0f766e&color=fff&size=40\'">' +
                            '<div><strong>' + p.name + '</strong>' +
                            '<span>' + p.category + ' · ' + p.city + '</span></div>' +
                            '</a>';
                    }).join('');
                }
                searchResults.classList.remove('hidden');
            } catch (e) {
                searchResults.classList.add('hidden');
            }
        }, 300);
    });

    heroSearch.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            window.location.href = '/professionnels?q=' + encodeURIComponent(heroSearch.value.trim());
        }
    });

    document.addEventListener('click', function (e) {
        if (!heroSearch.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.classList.add('hidden');
        }
    });
})();

/* ----------------------------------------------------------
   BOOKING DATE → load time slots via AJAX
   ---------------------------------------------------------- */
(function () {
    const bookingDateInput = document.getElementById('booking-date');
    const timeSlotsContainer = document.getElementById('time-slots-container');

    if (!bookingDateInput || !timeSlotsContainer) return;

    const proIdInput = document.querySelector('input[name="professional_id"]');

    bookingDateInput.addEventListener('change', async function () {
        const date = this.value;
        if (!date || !proIdInput) return;

        const proId = proIdInput.value;

        timeSlotsContainer.innerHTML =
            '<div class="slots-loading">' +
            '<div class="slots-spinner"></div>' +
            '<span>Chargement des créneaux...</span>' +
            '</div>';

        try {
            const res = await fetch('/professionnel/' + proId + '/slots?date=' + date);

            if (!res.ok) throw new Error('Erreur réseau');

            const slots = await res.json();

            if (!slots || slots.length === 0) {
                timeSlotsContainer.innerHTML =
                    '<p class="slots-message slots-empty">Aucun créneau disponible pour cette date.</p>';
                return;
            }

            const hasAvailable = slots.some(function (s) { return s.available; });

            if (!hasAvailable) {
                timeSlotsContainer.innerHTML =
                    '<p class="slots-message slots-empty">Tous les créneaux sont réservés pour cette date.</p>';
                return;
            }

            const grid = document.createElement('div');
            grid.className = 'time-slots-grid';

            slots.forEach(function (slot, index) {
                const label = document.createElement('label');
                label.className = 'time-slot-label' + (slot.available ? '' : ' slot-disabled');
                label.innerHTML =
                    '<input type="radio" name="time" value="' + slot.time + '" ' +
                    (slot.available ? '' : 'disabled') + ' id="slot-' + index + '">' +
                    '<span class="slot-text">' + slot.time + '</span>';
                grid.appendChild(label);
            });

            timeSlotsContainer.innerHTML = '';
            timeSlotsContainer.appendChild(grid);

        } catch (error) {
            timeSlotsContainer.innerHTML =
                '<p class="slots-message slots-empty">Erreur lors du chargement. Veuillez réessayer.</p>';
            console.error('Slots error:', error);
        }
    });

    if (bookingDateInput.value) {
        bookingDateInput.dispatchEvent(new Event('change'));
    }
})();

/* ----------------------------------------------------------
   BOOKINGS TAB SWITCHING
   ---------------------------------------------------------- */
(function () {
    const tabBtns = document.querySelectorAll('.tab-btn');
    if (!tabBtns.length) return;

    tabBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabBtns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            const target = btn.dataset.tab;
            document.querySelectorAll('.tab-content').forEach(function (c) {
                c.classList.toggle('hidden', c.dataset.tab !== target);
            });
        });
    });
})();

/* ----------------------------------------------------------
   STAR RATING INPUT — Interactive hover + select
   ---------------------------------------------------------- */
(function () {
    const container = document.querySelector('.star-rating-input');
    if (!container) return;

    const labels = container.querySelectorAll('label');

    labels.forEach(function (label) {
        label.addEventListener('mouseenter', function () {
            labels.forEach(function (l) { l.style.color = ''; });
            let el = label;
            while (el) {
                el.style.color = '#f59e0b';
                el = el.nextElementSibling ? el.nextElementSibling.nextElementSibling : null;
            }
        });

        label.addEventListener('mouseleave', function () {
            labels.forEach(function (l) { l.style.color = ''; });
            const checked = container.querySelector('input:checked');
            if (checked) {
                let el = checked.nextElementSibling;
                while (el && el.tagName === 'LABEL') {
                    el.style.color = '#f59e0b';
                    const next = el.nextElementSibling;
                    el = next ? next.nextElementSibling : null;
                }
            }
        });
    });
})();

/* ----------------------------------------------------------
   FLASH MESSAGE AUTO-DISMISS after 5 seconds
   ---------------------------------------------------------- */
(function () {
    document.querySelectorAll('.flash-message').forEach(function (msg) {
        setTimeout(function () {
            msg.style.opacity = '0';
            msg.style.transform = 'translateX(20px)';
            msg.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            setTimeout(function () { if (msg.parentNode) msg.parentNode.removeChild(msg); }, 400);
        }, 5000);
    });
})();
