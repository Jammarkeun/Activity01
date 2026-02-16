// SkillSphere Main JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initAnimations();
    initNavbar();
    initCards();
    initForms();
    initModals();
    initToasts();
    
    console.log('SkillSphere initialized successfully!');
});

// Animation Functions using GSAP
function initAnimations() {
    // Check if GSAP is loaded
    if (typeof gsap === 'undefined') {
        console.warn('GSAP not loaded, falling back to CSS animations');
        return;
    }

    // Hero section animation
    gsap.from('.hero-section h1', {
        duration: 1,
        y: 50,
        opacity: 0,
        ease: 'power3.out'
    });

    gsap.from('.hero-section p', {
        duration: 1,
        y: 30,
        opacity: 0,
        delay: 0.3,
        ease: 'power3.out'
    });

    gsap.from('.hero-buttons .btn', {
        duration: 0.8,
        y: 30,
        opacity: 0,
        delay: 0.6,
        stagger: 0.2,
        ease: 'power3.out'
    });

    // Feature cards animation
    gsap.from('.feature-card', {
        duration: 0.8,
        y: 50,
        opacity: 0,
        stagger: 0.2,
        scrollTrigger: {
            trigger: '.features-section',
            start: 'top 80%',
            end: 'bottom 20%',
            toggleActions: 'play none none reverse'
        }
    });

    // Skill category cards animation
    gsap.from('.skill-category-card', {
        duration: 0.6,
        scale: 0.8,
        opacity: 0,
        stagger: 0.1,
        scrollTrigger: {
            trigger: '.popular-skills-section',
            start: 'top 80%',
            end: 'bottom 20%',
            toggleActions: 'play none none reverse'
        }
    });

    // Section titles animation
    gsap.from('.section-title', {
        duration: 1,
        y: 30,
        opacity: 0,
        scrollTrigger: {
            trigger: '.section-title',
            start: 'top 90%',
            toggleActions: 'play none none reverse'
        }
    });
}

// Navbar functionality
function initNavbar() {
    const navbar = document.querySelector('.navbar');
    const navbarToggler = document.querySelector('.navbar-toggler');
    const navbarCollapse = document.querySelector('.navbar-collapse');

    // Add scroll effect to navbar
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!navbar.contains(e.target) && navbarCollapse.classList.contains('show')) {
            navbarToggler.click();
        }
    });

    // Smooth scroll for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Card interactions
function initCards() {
    // Feature cards hover effect
    document.querySelectorAll('.feature-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            if (typeof gsap !== 'undefined') {
                gsap.to(this, {
                    duration: 0.3,
                    y: -10,
                    scale: 1.02,
                    ease: 'power2.out'
                });
            }
        });

        card.addEventListener('mouseleave', function() {
            if (typeof gsap !== 'undefined') {
                gsap.to(this, {
                    duration: 0.3,
                    y: 0,
                    scale: 1,
                    ease: 'power2.out'
                });
            }
        });
    });

    // Skill category cards click effect
    document.querySelectorAll('.skill-category-card').forEach(card => {
        card.addEventListener('click', function() {
            // Add visual feedback
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);

            // Get category from card content
            const category = this.querySelector('h5').textContent.toLowerCase();
            window.location.href = `/SkillSphere/pages/discover.php?category=${category}`;
        });
    });

    // Lesson cards interactions
    document.querySelectorAll('.lesson-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            if (typeof gsap !== 'undefined') {
                gsap.to(this, {
                    duration: 0.3,
                    y: -8,
                    boxShadow: '0 20px 40px rgba(78, 52, 46, 0.15)',
                    ease: 'power2.out'
                });
            }
        });

        card.addEventListener('mouseleave', function() {
            if (typeof gsap !== 'undefined') {
                gsap.to(this, {
                    duration: 0.3,
                    y: 0,
                    boxShadow: '0 5px 15px rgba(78, 52, 46, 0.1)',
                    ease: 'power2.out'
                });
            }
        });
    });
}

// Form enhancements
function initForms() {
    // Add floating label effect
    document.querySelectorAll('.form-control').forEach(input => {
        const label = input.previousElementSibling;
        
        if (label && label.classList.contains('form-label')) {
            input.addEventListener('focus', function() {
                label.style.color = '#4E342E';
                if (typeof gsap !== 'undefined') {
                    gsap.to(label, {
                        duration: 0.3,
                        scale: 0.9,
                        y: -5,
                        ease: 'power2.out'
                    });
                }
            });

            input.addEventListener('blur', function() {
                if (!input.value) {
                    label.style.color = '';
                    if (typeof gsap !== 'undefined') {
                        gsap.to(label, {
                            duration: 0.3,
                            scale: 1,
                            y: 0,
                            ease: 'power2.out'
                        });
                    }
                }
            });
        }
    });

    // Form validation feedback
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('.form-control[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                    
                    // Add shake animation
                    if (typeof gsap !== 'undefined') {
                        gsap.to(input, {
                            duration: 0.5,
                            x: [-5, 5, -5, 5, 0],
                            ease: 'power2.out'
                        });
                    }
                } else {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                showToast('Please fill in all required fields', 'error');
            }
        });
    });
}

// Modal functionality
function initModals() {
    // Custom modal animations
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('show.bs.modal', function() {
            const modalDialog = this.querySelector('.modal-dialog');
            if (typeof gsap !== 'undefined') {
                gsap.fromTo(modalDialog, 
                    { scale: 0.7, opacity: 0 },
                    { duration: 0.3, scale: 1, opacity: 1, ease: 'back.out(1.7)' }
                );
            }
        });

        modal.addEventListener('hide.bs.modal', function() {
            const modalDialog = this.querySelector('.modal-dialog');
            if (typeof gsap !== 'undefined') {
                gsap.to(modalDialog, {
                    duration: 0.2,
                    scale: 0.9,
                    opacity: 0,
                    ease: 'power2.in'
                });
            }
        });
    });
}

// Toast notifications
function initToasts() {
    // Create toast container if it doesn't exist
    if (!document.querySelector('.toast-container')) {
        const toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
}

function showToast(message, type = 'info', duration = 5000) {
    const toastContainer = document.querySelector('.toast-container');
    const toastId = 'toast_' + Date.now();
    
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${getToastClass(type)} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${getToastIcon(type)} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: duration });
    
    // Animate in
    if (typeof gsap !== 'undefined') {
        gsap.fromTo(toastElement, 
            { x: 300, opacity: 0 },
            { duration: 0.5, x: 0, opacity: 1, ease: 'back.out(1.7)' }
        );
    }
    
    toast.show();
    
    // Auto remove after showing
    setTimeout(() => {
        if (toastElement) {
            toastElement.remove();
        }
    }, duration + 1000);
}

function getToastClass(type) {
    const classes = {
        success: 'success',
        error: 'danger',
        warning: 'warning',
        info: 'primary'
    };
    return classes[type] || 'primary';
}

function getToastIcon(type) {
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    return icons[type] || 'info-circle';
}

// Utility functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Loading spinner functions
function showLoadingSpinner(element = document.body) {
    const spinner = document.createElement('div');
    spinner.className = 'loading-spinner';
    spinner.innerHTML = `
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="spinner-border spinner-border-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    `;
    spinner.style.cssText = `
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        z-index: 9998;
    `;
    
    element.style.position = 'relative';
    element.appendChild(spinner);
    
    if (typeof gsap !== 'undefined') {
        gsap.fromTo(spinner, 
            { opacity: 0 },
            { duration: 0.3, opacity: 1 }
        );
    }
}

function hideLoadingSpinner(element = document.body) {
    const spinner = element.querySelector('.loading-spinner');
    if (spinner) {
        if (typeof gsap !== 'undefined') {
            gsap.to(spinner, {
                duration: 0.3,
                opacity: 0,
                onComplete: () => spinner.remove()
            });
        } else {
            spinner.remove();
        }
    }
}

// Confetti animation for achievements
function showConfetti() {
    if (typeof gsap === 'undefined') return;
    
    const colors = ['#4E342E', '#FAF3E0', '#FF6B6B', '#4ECDC4', '#45B7D1'];
    const confettiContainer = document.createElement('div');
    confettiContainer.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 10000;
    `;
    document.body.appendChild(confettiContainer);
    
    for (let i = 0; i < 50; i++) {
        const confetti = document.createElement('div');
        confetti.style.cssText = `
            position: absolute;
            width: 10px;
            height: 10px;
            background: ${colors[Math.floor(Math.random() * colors.length)]};
            top: -10px;
            left: ${Math.random() * 100}%;
        `;
        confettiContainer.appendChild(confetti);
        
        gsap.to(confetti, {
            duration: Math.random() * 3 + 2,
            y: window.innerHeight + 100,
            rotation: Math.random() * 360,
            opacity: 0,
            ease: 'power2.out',
            onComplete: () => confetti.remove()
        });
    }
    
    setTimeout(() => {
        confettiContainer.remove();
    }, 5000);
}

// Search functionality
function initSearch() {
    const searchInput = document.querySelector('#searchInput');
    if (searchInput) {
        const debouncedSearch = debounce(performSearch, 300);
        searchInput.addEventListener('input', debouncedSearch);
    }
}

function performSearch(event) {
    const query = event.target.value.trim();
    if (query.length < 2) return;
    
    // Show loading spinner
    const searchResults = document.querySelector('#searchResults');
    if (searchResults) {
        showLoadingSpinner(searchResults);
        
        // Simulate API call
        setTimeout(() => {
            hideLoadingSpinner(searchResults);
            // Display results here
        }, 1000);
    }
}

// Export functions for global use
window.SkillSphere = {
    showToast,
    showLoadingSpinner,
    hideLoadingSpinner,
    showConfetti,
    debounce,
    throttle
};
