// Custom JavaScript cho Shop Online

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== CART FUNCTIONALITY =====
    
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const quantityInput = document.getElementById('quantity');
            const quantity = quantityInput ? quantityInput.value : 1;
            
            // Disable button and show loading
            const originalText = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<i class="bi bi-spinner-border" style="animation: spin 1s linear infinite;"></i> Đang thêm...';
            
            // Send AJAX request
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&quantity=${quantity}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count
                    updateCartCount(data.cartCount);
                    
                    // Show success notification
                    showNotification(data.message, 'success');
                    
                    // Reset button
                    this.innerHTML = originalText;
                    this.disabled = false;
                } else {
                    showNotification(data.message, 'error');
                    this.innerHTML = originalText;
                    this.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Có lỗi xảy ra, vui lòng thử lại', 'error');
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    });
    
    // Cart quantity controls
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const action = this.dataset.action;
            const itemId = this.dataset.itemId;
            const input = document.querySelector(`.quantity-input[data-item-id="${itemId}"]`);
            
            let newQuantity = parseInt(input.value);
            
            if (action === 'increase') {
                newQuantity++;
            } else if (action === 'decrease' && newQuantity > 1) {
                newQuantity--;
            }
            
            input.value = newQuantity;
            updateCartItem(itemId, newQuantity);
        });
    });
    
    // Cart quantity input change
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', function() {
            const itemId = this.dataset.itemId;
            const quantity = parseInt(this.value);
            
            if (quantity > 0) {
                updateCartItem(itemId, quantity);
            }
        });
    });
    
    // Remove cart item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) {
                const itemId = this.dataset.itemId;
                removeCartItem(itemId);
            }
        });
    });
    
    // ===== SEARCH FUNCTIONALITY =====
    
    // Auto-suggest search (simple implementation)
    const searchInput = document.querySelector('input[name="q"]');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    // This could be enhanced with AJAX auto-suggest
                    console.log('Searching for:', query);
                }, 300);
            }
        });
    }
    
    // ===== FORM VALIDATION =====
    
    // Enhanced form validation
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
    
    // Real-time validation for specific fields
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateEmail(this);
        });
    });
    
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('blur', function() {
            validatePhone(this);
        });
    });
    
    // ===== UI ENHANCEMENTS =====
    
    // Smooth scrolling for anchor links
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
    
    // Image lazy loading fallback
    const images = document.querySelectorAll('img[data-src]');
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    }
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.classList.contains('show')) {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 150);
            }
        }, 5000);
    });
    
    // Initialize tooltips if Bootstrap is available
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});

// ===== HELPER FUNCTIONS =====

function updateCartItem(itemId, quantity) {
    fetch('/cart/update', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `item_id=${itemId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count and total
            updateCartCount(data.cartCount);
            updateCartTotal(data.cartTotal);
            
            // Update item total
            const itemElement = document.querySelector(`[data-item-id="${itemId}"]`);
            if (itemElement) {
                const itemRow = itemElement.closest('tr');
                if (itemRow) {
                    const priceElement = itemRow.querySelector('[data-price]');
                    if (priceElement) {
                        const price = parseFloat(priceElement.dataset.price);
                        const itemTotal = itemRow.querySelector('.item-total');
                        if (itemTotal) {
                            itemTotal.textContent = formatPrice(price * quantity);
                        }
                    }
                }
            }
            
            showNotification(data.message, 'success');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Có lỗi xảy ra', 'error');
    });
}

function removeCartItem(itemId) {
    fetch('/cart/remove', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `item_id=${itemId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove item row
            const itemRow = document.querySelector(`[data-item-id="${itemId}"]`).closest('tr');
            if (itemRow) {
                itemRow.remove();
            }
            
            // Update cart count and total
            updateCartCount(data.cartCount);
            updateCartTotal(data.cartTotal);
            
            // Check if cart is empty
            const remainingItems = document.querySelectorAll('.quantity-input').length;
            if (remainingItems === 0) {
                location.reload(); // Reload to show empty cart message
            }
            
            showNotification(data.message, 'success');
        } else {
            showNotification(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Có lỗi xảy ra', 'error');
    });
}

function updateCartCount(count) {
    const cartCountElements = document.querySelectorAll('#cart-count');
    cartCountElements.forEach(element => {
        element.textContent = count;
        if (count > 0) {
            element.style.display = 'inline';
        } else {
            element.style.display = 'none';
        }
    });
}

function updateCartTotal(total) {
    const cartTotalElements = document.querySelectorAll('#cart-total, #cart-subtotal');
    cartTotalElements.forEach(element => {
        element.textContent = total;
    });
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    
    const icon = type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-triangle' : 'info-circle');
    
    notification.innerHTML = `
        <i class="bi bi-${icon}"></i> ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 4 seconds
    setTimeout(() => {
        if (notification.classList.contains('show')) {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 150);
        }
    }, 4000);
}

function validateEmail(input) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const isValid = emailRegex.test(input.value);
    
    if (input.value && !isValid) {
        input.setCustomValidity('Email không đúng định dạng');
        input.classList.add('is-invalid');
    } else {
        input.setCustomValidity('');
        input.classList.remove('is-invalid');
        if (input.value) input.classList.add('is-valid');
    }
}

function validatePhone(input) {
    const phoneRegex = /^[0-9+\-\s()]{10,15}$/;
    const isValid = phoneRegex.test(input.value);
    
    if (input.value && !isValid) {
        input.setCustomValidity('Số điện thoại không đúng định dạng');
        input.classList.add('is-invalid');
    } else {
        input.setCustomValidity('');
        input.classList.remove('is-invalid');
        if (input.value) input.classList.add('is-valid');
    }
}

function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN', {
        style: 'currency',
        currency: 'VND'
    }).format(price);
}

// ===== PERFORMANCE OPTIMIZATIONS =====

// Debounce function for performance
function debounce(func, wait, immediate) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            timeout = null;
            if (!immediate) func(...args);
        };
        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
        if (callNow) func(...args);
    };
}

// Throttle function for scroll events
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

// ===== LOADING STATES =====

function showLoading(element) {
    element.classList.add('loading');
    element.style.pointerEvents = 'none';
}

function hideLoading(element) {
    element.classList.remove('loading');
    element.style.pointerEvents = 'auto';
}

// ===== ACCESSIBILITY IMPROVEMENTS =====

// Keyboard navigation for custom elements
document.addEventListener('keydown', function(e) {
    // Handle Enter key on buttons
    if (e.key === 'Enter' && e.target.tagName === 'BUTTON') {
        e.target.click();
    }
    
    // Handle Escape key to close modals/notifications
    if (e.key === 'Escape') {
        const alerts = document.querySelectorAll('.alert.show');
        alerts.forEach(alert => {
            const closeButton = alert.querySelector('.btn-close');
            if (closeButton) closeButton.click();
        });
    }
});

// Focus management
function trapFocus(element) {
    const focusableElements = element.querySelectorAll(
        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];
    
    element.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            if (e.shiftKey) {
                if (document.activeElement === firstElement) {
                    lastElement.focus();
                    e.preventDefault();
                }
            } else {
                if (document.activeElement === lastElement) {
                    firstElement.focus();
                    e.preventDefault();
                }
            }
        }
    });
}

// ===== SIDEBAR TOGGLE FUNCTIONALITY =====
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const leftMenuContainer = document.querySelector('.col-lg-3.col-md-4');
    const mainContent = document.querySelector('.col-lg-9.col-md-8');
    
    console.log('Sidebar toggle elements:', { sidebarToggle, leftMenuContainer, mainContent });
    
    if (sidebarToggle && leftMenuContainer && mainContent) {
        sidebarToggle.addEventListener('click', function() {
            console.log('Sidebar toggle clicked!');
            
            // Toggle sidebar visibility
            leftMenuContainer.classList.toggle('sidebar-collapsed');
            
            // Adjust main content width
            if (leftMenuContainer.classList.contains('sidebar-collapsed')) {
                mainContent.classList.remove('col-lg-9', 'col-md-8');
                mainContent.classList.add('col-12');
                // Change icon to show expand
                sidebarToggle.querySelector('i').className = 'bi bi-chevron-right';
                console.log('Sidebar collapsed');
            } else {
                mainContent.classList.remove('col-12');
                mainContent.classList.add('col-lg-9', 'col-md-8');
                // Change icon back to list
                sidebarToggle.querySelector('i').className = 'bi bi-list';
                console.log('Sidebar expanded');
            }
        });
    } else {
        console.error('Sidebar toggle elements not found!');
    }
});
