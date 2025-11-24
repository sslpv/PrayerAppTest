/**
 * ═══════════════════════════════════════════════════════════
 * PRAYERAPP - INTERACTIONS v2.0
 * JavaScript moderne avec micro-interactions subtiles
 * ═══════════════════════════════════════════════════════════
 */

(function() {
    'use strict';

    // ═══════════════════════════════════════════════════════════
    // MOBILE MENU
    // ═══════════════════════════════════════════════════════════
    const initMobileMenu = () => {
        const toggle = document.getElementById('mobileMenuToggle');
        const menu = document.getElementById('navMenu');
        
        if (!toggle || !menu) return;
        
        toggle.addEventListener('click', () => {
            const isOpen = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', !isOpen);
            menu.classList.toggle('is-open');
        });
        
        // Fermer au clic extérieur
        document.addEventListener('click', (e) => {
            if (!toggle.contains(e.target) && !menu.contains(e.target)) {
                toggle.setAttribute('aria-expanded', 'false');
                menu.classList.remove('is-open');
            }
        });
        
        // Fermer avec Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && menu.classList.contains('is-open')) {
                toggle.setAttribute('aria-expanded', 'false');
                menu.classList.remove('is-open');
            }
        });
    };

    // ═══════════════════════════════════════════════════════════
    // PROGRESS CIRCLE - Animation
    // ═══════════════════════════════════════════════════════════
    const initProgressCircles = () => {
        const circles = document.querySelectorAll('.progress-circle');
        
        circles.forEach(circle => {
            const percentage = circle.dataset.percentage || 0;
            circle.style.setProperty('--percentage', percentage);
        });
    };

    // ═══════════════════════════════════════════════════════════
    // PROGRESS BARS - Animation au scroll
    // ═══════════════════════════════════════════════════════════
    const initProgressBars = () => {
        const bars = document.querySelectorAll('.progress-fill');
        if (!bars.length) return;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const width = entry.target.style.width;
                    entry.target.style.width = '0%';
                    
                    setTimeout(() => {
                        entry.target.style.width = width;
                    }, 100);
                    
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        
        bars.forEach(bar => observer.observe(bar));
    };

    // ═══════════════════════════════════════════════════════════
    // SCROLL ANIMATIONS - Fade In
    // ═══════════════════════════════════════════════════════════
    const initScrollAnimations = () => {
        const elements = document.querySelectorAll('.card, .event-banner');
        if (!elements.length) return;
        
        // Si IntersectionObserver n'est pas supporté, tout afficher
        if (!('IntersectionObserver' in window)) {
            elements.forEach(el => el.style.opacity = '1');
            return;
        }
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        elements.forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });
    };

    // ═══════════════════════════════════════════════════════════
    // PRAYER TOGGLE - Interactions AJAX
    // ═══════════════════════════════════════════════════════════
    const initPrayerToggles = () => {
        const buttons = document.querySelectorAll('[data-prayer-toggle]');
        if (!buttons.length) return;
        
        buttons.forEach(button => {
            button.addEventListener('click', async function() {
                const prayerId = this.dataset.prayerId;
                const prayerName = this.dataset.prayerName;
                const card = this.closest('.prayer-card');
                
                if (!prayerId || !prayerName) return;
                
                try {
                    this.disabled = true;
                    
                    // Optimistic UI
                    card?.classList.toggle('completed');
                    
                    const response = await fetch(`/prayer/${prayerId}/toggle/${prayerName}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    
                    if (!response.ok) throw new Error('Network error');
                    
                    const data = await response.json();
                    
                    // Update UI
                    this.textContent = data.completed ? '✓ Accomplie' : 'Marquer';
                    this.classList.toggle('btn-success', data.completed);
                    this.classList.toggle('btn-secondary', !data.completed);
                    
                    // Micro-feedback
                    if (data.completed) {
                        this.style.transform = 'scale(1.1)';
                        setTimeout(() => {
                            this.style.transform = 'scale(1)';
                        }, 200);
                    }
                    
                } catch (error) {
                    // Rollback on error
                    card?.classList.toggle('completed');
                    console.error('Prayer toggle error:', error);
                    showNotification('Une erreur est survenue', 'error');
                } finally {
                    this.disabled = false;
                }
            });
        });
    };

    // ═══════════════════════════════════════════════════════════
    // DHIKR COUNTER - Increment
    // ═══════════════════════════════════════════════════════════
    const initDhikrCounters = () => {
        const buttons = document.querySelectorAll('[data-dhikr-increment]');
        if (!buttons.length) return;
        
        buttons.forEach(button => {
            button.addEventListener('click', async function() {
                const dhikrId = this.dataset.dhikrId;
                const counterEl = document.querySelector(`[data-dhikr-counter="${dhikrId}"]`);
                
                if (!dhikrId || !counterEl) return;
                
                try {
                    this.disabled = true;
                    
                    const response = await fetch(`/dhikr/${dhikrId}/increment`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    
                    if (!response.ok) throw new Error('Network error');
                    
                    const data = await response.json();
                    
                    // Animate counter
                    counterEl.style.transform = 'scale(1.15)';
                    counterEl.textContent = data.count;
                    
                    setTimeout(() => {
                        counterEl.style.transform = 'scale(1)';
                    }, 200);
                    
                    // Update progress bar
                    const progressBar = document.querySelector(`[data-dhikr-progress="${dhikrId}"]`);
                    if (progressBar && data.goal) {
                        const percentage = Math.min((data.count / data.goal) * 100, 100);
                        progressBar.style.width = `${percentage}%`;
                    }
                    
                    // Haptic feedback
                    if ('vibrate' in navigator) {
                        navigator.vibrate(10);
                    }
                    
                } catch (error) {
                    console.error('Dhikr increment error:', error);
                    showNotification('Une erreur est survenue', 'error');
                } finally {
                    this.disabled = false;
                }
            });
        });
    };

    // ═══════════════════════════════════════════════════════════
    // NOTIFICATIONS (Toast)
    // ═══════════════════════════════════════════════════════════
    let toastContainer = null;

    const createToastContainer = () => {
        if (toastContainer) return toastContainer;
        
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container';
        toastContainer.style.cssText = `
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 1080;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 400px;
        `;
        toastContainer.setAttribute('aria-live', 'polite');
        document.body.appendChild(toastContainer);
        
        return toastContainer;
    };

    const showNotification = (message, type = 'info') => {
        const container = createToastContainer();
        
        const toast = document.createElement('div');
        toast.className = `alert alert-${type}`;
        toast.style.cssText = `
            opacity: 0;
            transform: translateX(100%);
            transition: all 200ms cubic-bezier(0.4, 0, 0.2, 1);
        `;
        
        const icons = {
            success: '✓',
            error: '✗',
            warning: '⚠',
            info: 'ℹ'
        };
        
        toast.innerHTML = `
            <span class="alert-icon">${icons[type] || icons.info}</span>
            <span class="alert-message">${message}</span>
        `;
        
        container.appendChild(toast);
        
        // Animate in
        requestAnimationFrame(() => {
            toast.style.opacity = '1';
            toast.style.transform = 'translateX(0)';
        });
        
        // Auto dismiss
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 200);
        }, 4000);
    };

    // Expose globally
    window.showNotification = showNotification;

    // ═══════════════════════════════════════════════════════════
    // FORM VALIDATION - Real-time feedback
    // ═══════════════════════════════════════════════════════════
    const initFormValidation = () => {
        const forms = document.querySelectorAll('form[data-validate]');
        if (!forms.length) return;
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Remove previous errors
                this.querySelectorAll('.form-error').forEach(el => el.remove());
                this.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                
                // Validate required fields
                const required = this.querySelectorAll('[required]');
                required.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                        
                        const error = document.createElement('span');
                        error.className = 'form-error';
                        error.textContent = 'Ce champ est requis';
                        field.parentNode.appendChild(error);
                        
                        // Micro animation
                        field.style.animation = 'shake 0.3s';
                        setTimeout(() => {
                            field.style.animation = '';
                        }, 300);
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    const firstError = this.querySelector('.is-invalid');
                    firstError?.focus();
                    showNotification('Veuillez remplir tous les champs requis', 'error');
                }
            });
        });
    };

    // ═══════════════════════════════════════════════════════════
    // KEYBOARD SHORTCUTS
    // ═══════════════════════════════════════════════════════════
    const initKeyboardShortcuts = () => {
        document.addEventListener('keydown', (e) => {
            // Skip if typing in input
            if (e.target.matches('input, textarea, select')) return;
            
            // Alt + H = Home
            if (e.altKey && e.key === 'h') {
                e.preventDefault();
                window.location.href = '/dashboard';
            }
            
            // Alt + P = Prayers
            if (e.altKey && e.key === 'p') {
                e.preventDefault();
                window.location.href = '/prayer';
            }
        });
    };

    // ═══════════════════════════════════════════════════════════
    // INITIALIZATION
    // ═══════════════════════════════════════════════════════════
    const init = () => {
        // Wait for DOM
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
            return;
        }
        
        // Initialize features
        initMobileMenu();
        initProgressCircles();
        initProgressBars();
        initScrollAnimations();
        initPrayerToggles();
        initDhikrCounters();
        initFormValidation();
        initKeyboardShortcuts();
        
        console.log('✓ PrayerApp v2.0 initialized');
    };

    // Start
    init();

})();

// ═══════════════════════════════════════════════════════════
// CSS ANIMATIONS (inline for shake effect)
// ═══════════════════════════════════════════════════════════
if (!document.getElementById('app-animations')) {
    const style = document.createElement('style');
    style.id = 'app-animations';
    style.textContent = `
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }
    `;
    document.head.appendChild(style);
}
