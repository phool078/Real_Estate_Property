// StaySmart - Main JavaScript File

document.addEventListener('DOMContentLoaded', function() {
    // Initialize animations
    initAnimations();
    
    // Initialize tooltips
    initTooltips();
    
    // Initialize forms
    initForms();
    
    // Initialize interactions
    initInteractions();
});

/**
 * Initialize animations on page load
 */
function initAnimations() {
    // Fade in elements with fade-in class
    const fadeElements = document.querySelectorAll('.fade-in');
    fadeElements.forEach((el, index) => {
        el.style.animationDelay = (index * 0.1) + 's';
    });
    
    // Slide up elements
    const slideElements = document.querySelectorAll('.slide-up');
    slideElements.forEach((el, index) => {
        el.style.animationDelay = (index * 0.1) + 's';
    });
    
    // Observe elements for scroll animations
    observeScrollElements();
}

/**
 * Observe elements for scroll animations
 */
function observeScrollElements() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
                observer.unobserve(entry.target);
            }
        });
    });
    
    document.querySelectorAll('.card, .feature-card').forEach(el => {
        observer.observe(el);
    });
}

/**
 * Initialize Bootstrap tooltips
 */
function initTooltips() {
    const tooltipElements = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipElements.forEach(el => {
        new bootstrap.Tooltip(el);
    });
}

/**
 * Initialize form validations
 */
function initForms() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
}

/**
 * Initialize interactions
 */
function initInteractions() {
    // Smooth scroll for anchor links
    smoothScroll();
    
    // Add hover effects to cards
    addHoverEffects();
    
    // Initialize search functionality
    initSearch();
    
    // Initialize filters
    initFilters();
}

/**
 * Smooth scroll functionality
 */
function smoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                const target = document.querySelector(href);
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

/**
 * Add hover effects to cards
 */
function addHoverEffects() {
    const cards = document.querySelectorAll('.card, .property-card, .roommate-card');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

/**
 * Initialize search functionality
 */
function initSearch() {
    const searchInput = document.querySelector('.search-form input[name="city"]');
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            const query = e.target.value.trim();
            
            if (query.length > 0) {
                // Show suggestions (can be enhanced with API)
                showSearchSuggestions(query);
            }
        });
    }
}

/**
 * Show search suggestions
 */
function showSearchSuggestions(query) {
    const suggestions = [
        'New York', 'Los Angeles', 'Chicago', 'Houston',
        'Phoenix', 'Philadelphia', 'San Antonio', 'San Diego',
        'Dallas', 'San Jose', 'Austin', 'Jacksonville'
    ];
    
    const filtered = suggestions.filter(s => 
        s.toLowerCase().includes(query.toLowerCase())
    );
    
    // You can implement a dropdown to show these suggestions
    console.log('Search suggestions:', filtered);
}

/**
 * Initialize filters
 */
function initFilters() {
    const filterForm = document.querySelector('.filter-form');
    if (filterForm) {
        const inputs = filterForm.querySelectorAll('input, select');
        
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                // Optional: Auto-submit form on filter change
                // filterForm.submit();
            });
        });
    }
}

/**
 * Format currency
 */
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

/**
 * Format date
 */
function formatDate(date) {
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }).format(new Date(date));
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    const alertClass = `alert-${type}`;
    const alertHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const alertContainer = document.querySelector('.alert') || document.querySelector('main');
    if (alertContainer) {
        alertContainer.insertAdjacentHTML('beforeend', alertHTML);
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            const newAlert = alertContainer.querySelector('.alert');
            if (newAlert) {
                newAlert.remove();
            }
        }, 5000);
    }
}

/**
 * Handle AJAX requests
 */
async function makeRequest(url, method = 'GET', data = null) {
    try {
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json'
            }
        };
        
        if (data && (method === 'POST' || method === 'PUT')) {
            options.body = JSON.stringify(data);
        }
        
        const response = await fetch(url, options);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        return await response.json();
    } catch (error) {
        console.error('Request error:', error);
        showNotification('An error occurred. Please try again.', 'danger');
        return null;
    }
}

/**
 * Add to wishlist
 */
function addToWishlist(propertyId) {
    makeRequest(`/real_estate/api/wishlist.php`, 'POST', {
        property_id: propertyId,
        action: 'add'
    }).then(response => {
        if (response && response.success) {
            showNotification('Added to wishlist!', 'success');
        }
    });
}

/**
 * Remove from wishlist
 */
function removeFromWishlist(propertyId) {
    makeRequest(`/real_estate/api/wishlist.php`, 'POST', {
        property_id: propertyId,
        action: 'remove'
    }).then(response => {
        if (response && response.success) {
            showNotification('Removed from wishlist!', 'info');
        }
    });
}

/**
 * Toggle dark mode (optional feature)
 */
function toggleDarkMode() {
    document.body.classList.toggle('dark-mode');
    localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
}

/**
 * Load dark mode preference
 */
function loadDarkModePreference() {
    if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark-mode');
    }
}

/**
 * Calculate booking cost
 */
function calculateBookingCost(pricePerNight, checkInDate, checkOutDate) {
    const checkIn = new Date(checkInDate);
    const checkOut = new Date(checkOutDate);
    const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
    
    return nights * pricePerNight;
}

/**
 * Validate date range
 */
function validateDateRange(checkInDate, checkOutDate) {
    const checkIn = new Date(checkInDate);
    const checkOut = new Date(checkOutDate);
    
    return checkOut > checkIn;
}

/**
 * Animate counter
 */
function animateCounter(element, target, duration = 2000) {
    const start = 0;
    const range = target - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const counter = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(counter);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}

/**
 * Animate all counters on page
 */
function animateAllCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-counter'));
        animateCounter(counter, target);
    });
}

/**
 * Lazy load images
 */
function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.getAttribute('data-src');
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
}

/**
 * Export functions for use in other files
 */
window.StaySmart = {
    addToWishlist,
    removeFromWishlist,
    toggleDarkMode,
    formatCurrency,
    formatDate,
    showNotification,
    makeRequest,
    calculateBookingCost,
    validateDateRange
};

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    loadDarkModePreference();
    initLazyLoading();
});
