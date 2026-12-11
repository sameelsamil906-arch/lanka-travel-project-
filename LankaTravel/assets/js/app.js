/**
 * LankaTravel - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {
    // Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const html = document.documentElement;

    // Load saved theme
    const savedTheme = localStorage.getItem('lankatravel-theme') || 'light';
    html.setAttribute('data-bs-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const current = html.getAttribute('data-bs-theme');
            const next = current === 'light' ? 'dark' : 'light';
            html.setAttribute('data-bs-theme', next);
            localStorage.setItem('lankatravel-theme', next);
            updateThemeIcon(next);
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach(function (toggle) {
        toggle.addEventListener('click', function () {
            const input = toggle.parentElement.querySelector('input');
            if (!input) return;
            const showPassword = input.type === 'password';
            input.type = showPassword ? 'text' : 'password';
            toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
            const icon = toggle.querySelector('i');
            if (icon) icon.className = showPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });

    function updateThemeIcon(theme) {
        if (themeIcon) {
            themeIcon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
        }
    }

    // Language switcher
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('lang')) {
        // Language is handled server-side via session
    }

    // Auto-dismiss alerts after 5s
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    // Form loading states
    document.querySelectorAll('form[data-loading]').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Please wait...';
            }
        });
    });

    // Seat selection (global helper)
    window.SeatSelector = {
        selected: [],
        maxSeats: 6,

        init: function (containerId, max = 6) {
            this.container = document.getElementById(containerId);
            this.maxSeats = max;
            this.selected = [];
            if (!this.container) return;

            this.container.querySelectorAll('.seat.available').forEach(seat => {
                seat.addEventListener('click', () => this.toggle(seat));
            });
        },

        toggle: function (seat) {
            const seatId = seat.dataset.seatId;
            const index = this.selected.indexOf(seatId);

            if (index > -1) {
                this.selected.splice(index, 1);
                seat.classList.remove('selected');
                seat.classList.add('available');
            } else {
                if (this.selected.length >= this.maxSeats) {
                    alert('Maximum ' + this.maxSeats + ' seats can be selected.');
                    return;
                }
                this.selected.push(seatId);
                seat.classList.remove('available');
                seat.classList.add('selected');
            }

            this.updateUI();
        },

        updateUI: function () {
            const countEl = document.getElementById('selectedCount');
            const seatsEl = document.getElementById('selectedSeats');
            const continueBtn = document.getElementById('continueBooking');

            if (countEl) countEl.textContent = this.selected.length;
            if (seatsEl) seatsEl.value = this.selected.join(',');
            if (continueBtn) continueBtn.disabled = this.selected.length === 0;
        },

        getSelected: function () {
            return this.selected;
        }
    };

    // AJAX helper
    window.api = {
        async post(url, data = {}) {
            const formData = new FormData();
            for (const key in data) {
                formData.append(key, data[key]);
            }
            // Add CSRF if available
            const csrf = document.querySelector('meta[name="csrf-token"]');
            if (csrf) formData.append('lankatravel_csrf', csrf.content);

            const response = await fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            return response.json();
        },

        async get(url) {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            return response.json();
        }
    };

    // Show loading overlay
    window.showLoading = function () {
        let overlay = document.getElementById('globalSpinner');
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'globalSpinner';
            overlay.className = 'spinner-overlay';
            overlay.innerHTML = '<div class="spinner-border text-light" style="width:3rem;height:3rem;"></div>';
            document.body.appendChild(overlay);
        }
        overlay.style.display = 'flex';
    };

    window.hideLoading = function () {
        const overlay = document.getElementById('globalSpinner');
        if (overlay) overlay.style.display = 'none';
    };
});
