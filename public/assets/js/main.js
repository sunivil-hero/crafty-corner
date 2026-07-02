/**
 * CraftyCorner - Main JavaScript Functions (Pure JS - No Framework)
 * Handles interactions, animations, and dynamic behaviors
 */

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initNavbar();
    initCounters();
    initSmoothScrolling();
    initLoadingAnimations();
    initSearchFunctionality();
    initProductCards();
});

/**
 * Mobile menu toggle function
 */
function toggleMobileMenu() {
    const mobileMenuPanel = document.getElementById('mobileMenuPanel');
    const menuTrigger = document.querySelector('.mobile-menu-trigger');
    
    if (mobileMenuPanel) {
        if (mobileMenuPanel.classList.contains('show')) {
            mobileMenuPanel.classList.remove('show');
            if (menuTrigger) {
                menuTrigger.classList.remove('active');
            }
        } else {
            mobileMenuPanel.classList.add('show');
            if (menuTrigger) {
                menuTrigger.classList.add('active');
            }
        }
    }
}

/**
 * Mobile dropdown toggle function
 */
function toggleMobileDropdown(button) {
    const content = button.nextElementSibling;
    const arrow = button.querySelector('.mobile-dropdown-arrow');
    
    if (content) {
        if (content.classList.contains('show')) {
            content.classList.remove('show');
            if (arrow) arrow.style.transform = 'rotate(0deg)';
        } else {
            // Close other dropdowns first
            document.querySelectorAll('.mobile-dropdown-content.show').forEach(item => {
                if (item !== content) {
                    item.classList.remove('show');
                    const otherArrow = item.previousElementSibling.querySelector('.mobile-dropdown-arrow');
                    if (otherArrow) otherArrow.style.transform = 'rotate(0deg)';
                }
            });
            
            content.classList.add('show');
            if (arrow) arrow.style.transform = 'rotate(180deg)';
        }
    }
}

/**
 * Navbar functionality
 */
function initNavbar() {
    const headerWrapper = document.querySelector('.header-wrapper');
    
    if (headerWrapper) {
        // Add scroll effect to navbar
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                headerWrapper.classList.add('scrolled');
            } else {
                headerWrapper.classList.remove('scrolled');
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(e) {
            const mobileMenuPanel = document.getElementById('mobileMenuPanel');
            const menuTrigger = document.querySelector('.mobile-menu-trigger');
            
            if (mobileMenuPanel && mobileMenuPanel.classList.contains('show')) {
                if (!headerWrapper.contains(e.target)) {
                    mobileMenuPanel.classList.remove('show');
                    if (menuTrigger) {
                        menuTrigger.classList.remove('active');
                    }
                }
            }
        });
        
        // Handle desktop dropdown menus
        const dropdowns = document.querySelectorAll('.dropdown-wrapper');
        dropdowns.forEach(dropdown => {
            const trigger = dropdown.querySelector('.dropdown-trigger');
            const panel = dropdown.querySelector('.dropdown-panel');
            
            if (trigger && panel) {
                // For mobile, convert hover to click
                if (window.innerWidth <= 768) {
                    trigger.addEventListener('click', function(e) {
                        e.preventDefault();
                        const isVisible = panel.style.opacity === '1';
                        
                        // Close all other dropdowns
                        document.querySelectorAll('.dropdown-panel').forEach(p => {
                            if (p !== panel) {
                                p.style.opacity = '0';
                                p.style.visibility = 'hidden';
                                p.style.transform = 'translateY(-8px)';
                            }
                        });
                        
                        if (isVisible) {
                            panel.style.opacity = '0';
                            panel.style.visibility = 'hidden';
                            panel.style.transform = 'translateY(-8px)';
                        } else {
                            panel.style.opacity = '1';
                            panel.style.visibility = 'visible';
                            panel.style.transform = 'translateY(0)';
                        }
                    });
                }
            }
        });
        
        // Handle user dropdown button click
        const userButton = document.querySelector('.user-button');
        if (userButton) {
            userButton.addEventListener('click', function(e) {
                e.preventDefault();
                const panel = this.nextElementSibling;
                if (panel && panel.classList.contains('dropdown-panel')) {
                    const isVisible = panel.style.opacity === '1';
                    
                    if (isVisible) {
                        panel.style.opacity = '0';
                        panel.style.visibility = 'hidden';
                        panel.style.transform = 'translateY(-8px)';
                    } else {
                        panel.style.opacity = '1';
                        panel.style.visibility = 'visible';
                        panel.style.transform = 'translateY(0)';
                    }
                }
            });
        }
        
        // Close dropdowns when clicking elsewhere
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown-wrapper')) {
                document.querySelectorAll('.dropdown-panel').forEach(panel => {
                    panel.style.opacity = '0';
                    panel.style.visibility = 'hidden';
                    panel.style.transform = 'translateY(-8px)';
                });
            }
        });
    }
}

/**
 * Animated counters for statistics
 */
function initCounters() {
    const counters = document.querySelectorAll('.counter');
    const options = {
        threshold: 0.5,
        rootMargin: '0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, options);
    
    counters.forEach(counter => {
        observer.observe(counter);
    });
}

/**
 * Animate counter numbers
 */
function animateCounter(element) {
    const target = parseInt(element.getAttribute('data-target') || element.textContent);
    const duration = 2000;
    const step = target / (duration / 16);
    let current = 0;
    
    const timer = setInterval(() => {
        current += step;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current).toLocaleString();
    }, 16);
}

/**
 * Smooth scrolling for anchor links
 */
function initSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                e.preventDefault();
                const navbarHeight = document.querySelector('.navbar')?.offsetHeight || 0;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - navbarHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

/**
 * Loading animations on scroll
 */
function initLoadingAnimations() {
    const animatedElements = document.querySelectorAll('.fade-in-up, .fade-in');
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    animatedElements.forEach(element => {
        // Set initial state
        element.style.opacity = '0';
        if (element.classList.contains('fade-in-up')) {
            element.style.transform = 'translateY(30px)';
        }
        element.style.transition = 'opacity 0.8s ease-out, transform 0.8s ease-out';
        
        observer.observe(element);
    });
}

/**
 * Search functionality
 */
function initSearchFunctionality() {
    const searchInput = document.querySelector('.search-input');
    const searchButton = document.querySelector('.search-button');
    
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
        
        // Add search suggestions (placeholder for future implementation)
        searchInput.addEventListener('input', function() {
            const query = this.value;
            // TODO: Implement search suggestions
            console.log('Search query:', query);
        });
    }
    
    if (searchButton) {
        searchButton.addEventListener('click', performSearch);
    }
}

/**
 * Perform search (placeholder)
 */
function performSearch() {
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        const query = searchInput.value.trim();
        if (query) {
            // TODO: Implement actual search functionality
            console.log('Performing search for:', query);
            // For now, redirect to products page
            window.location.href = `/products?search=${encodeURIComponent(query)}`;
        }
    }
}

/**
 * Product card interactions
 */
function initProductCards() {
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        // Add to wishlist functionality (placeholder)
        const wishlistBtn = card.querySelector('.wishlist-btn');
        if (wishlistBtn) {
            wishlistBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                this.classList.toggle('active');
                const isActive = this.classList.contains('active');
                
                // TODO: Implement actual wishlist functionality
                console.log(isActive ? 'Added to wishlist' : 'Removed from wishlist');
                
                // Visual feedback
                this.innerHTML = isActive ? '❤️' : '🤍';
            });
        }
        
        // Quick view functionality (placeholder)
        const quickViewBtn = card.querySelector('.quick-view-btn');
        if (quickViewBtn) {
            quickViewBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const productId = this.getAttribute('data-product-id');
                // TODO: Implement quick view modal
                console.log('Quick view for product:', productId);
            });
        }
        
        // Add hover effects
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

/**
 * Shopping cart functionality (placeholder)
 */
function addToCart(productId, quantity = 1) {
    // TODO: Implement actual cart functionality
    console.log(`Adding product ${productId} to cart (quantity: ${quantity})`);
    
    // Show feedback
    showToast('Product added to cart!', 'success');
}

/**
 * Toast notification system
 */
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    
    // Style the toast
    Object.assign(toast.style, {
        position: 'fixed',
        top: '20px',
        right: '20px',
        background: type === 'success' ? '#2E8B57' : type === 'error' ? '#DC143C' : '#4682B4',
        color: 'white',
        padding: '12px 20px',
        borderRadius: '8px',
        boxShadow: '0 4px 6px rgba(0, 0, 0, 0.1)',
        zIndex: '9999',
        opacity: '0',
        transform: 'translateX(100%)',
        transition: 'all 0.3s ease-out'
    });
    
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateX(0)';
    }, 10);
    
    // Remove after delay
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3000);
}

/**
 * Newsletter subscription (placeholder)
 */
function subscribeNewsletter() {
    const emailInput = document.querySelector('.newsletter-email');
    if (emailInput) {
        const email = emailInput.value.trim();
        if (isValidEmail(email)) {
            // TODO: Implement actual newsletter subscription
            console.log('Subscribing email:', email);
            showToast('Thank you for subscribing!', 'success');
            emailInput.value = '';
        } else {
            showToast('Please enter a valid email address.', 'error');
        }
    }
}

/**
 * Email validation
 */
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Image lazy loading
 */
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

/**
 * Form validation utilities
 */
function validateForm(formElement) {
    const inputs = formElement.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            showFieldError(input, 'This field is required');
            isValid = false;
        } else {
            clearFieldError(input);
        }
        
        // Email validation
        if (input.type === 'email' && input.value && !isValidEmail(input.value)) {
            showFieldError(input, 'Please enter a valid email address');
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Show field error
 */
function showFieldError(input, message) {
    clearFieldError(input);
    
    input.classList.add('is-invalid');
    const errorElement = document.createElement('div');
    errorElement.className = 'invalid-feedback';
    errorElement.textContent = message;
    input.parentNode.appendChild(errorElement);
}

/**
 * Clear field error
 */
function clearFieldError(input) {
    input.classList.remove('is-invalid');
    const errorElement = input.parentNode.querySelector('.invalid-feedback');
    if (errorElement) {
        errorElement.remove();
    }
}

/**
 * Utility functions
 */
const Utils = {
    // Format price
    formatPrice: function(price) {
        return new Intl.NumberFormat('en-TZ', {
            style: 'currency',
            currency: 'TZS'
        }).format(price);
    },
    
    // Format date
    formatDate: function(date) {
        return new Intl.DateTimeFormat('en-TZ').format(new Date(date));
    },
    
    // Debounce function
    debounce: function(func, delay) {
        let timeoutId;
        return function (...args) {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func.apply(this, args), delay);
        };
    },
    
    // Throttle function
    throttle: function(func, delay) {
        let inThrottle;
        return function (...args) {
            if (!inThrottle) {
                func.apply(this, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, delay);
            }
        };
    }
};

// Export for use in other files
window.CraftyCorner = {
    Utils,
    addToCart,
    showToast,
    subscribeNewsletter,
    validateForm
};