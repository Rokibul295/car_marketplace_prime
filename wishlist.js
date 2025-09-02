// Wishlist Enhancement JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Add wishlist button click effects
    const wishlistButtons = document.querySelectorAll('.btn-secondary[href*="wishlist.php"]');
    
    wishlistButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Add click animation
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
            
            // Show success message
            showNotification('Car added to wishlist!', 'success');
        });
    });
    
    // Add hover effects for wishlist cards
    const wishlistCards = document.querySelectorAll('.wishlist-card');
    wishlistCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Rating system enhancement
    const ratingInputs = document.querySelectorAll('.rating-input input[type="radio"]');
    ratingInputs.forEach(input => {
        input.addEventListener('change', function() {
            const stars = this.parentElement.querySelectorAll('.star-label');
            const rating = parseInt(this.value);
            
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.style.color = '#ffd700';
                    star.style.transform = 'scale(1.1)';
                } else {
                    star.style.color = '#ddd';
                    star.style.transform = 'scale(1)';
                }
            });
        });
    });
    
    // Form validation enhancement
    const forms = document.querySelectorAll('.feature-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#ff6b6b';
                    field.style.boxShadow = '0 0 0 3px rgba(255,107,107,0.1)';
                } else {
                    field.style.borderColor = '#e9ecef';
                    field.style.boxShadow = 'none';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Please fill in all required fields', 'error');
            }
        });
    });
    
    // Smooth scrolling for anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Notification system
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
        <button class="notification-close">
            <i class="fas fa-times"></i>
        </button>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#2196F3'};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 15px;
        max-width: 400px;
        animation: slideInRight 0.3s ease-out;
    `;
    
    // Add close button functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    });
    
    // Auto-remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => notification.remove(), 300);
        }
    }, 5000);
    
    // Add to page
    document.body.appendChild(notification);
    
    // Add CSS animations
    if (!document.querySelector('#notification-styles')) {
        const style = document.createElement('style');
        style.id = 'notification-styles';
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
}

// Wishlist status checker
function checkWishlistStatus(carId) {
    // This function would typically make an AJAX call to check if a car is in the wishlist
    // For now, we'll use localStorage to simulate this functionality
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    return wishlist.includes(carId);
}

// Toggle wishlist status
function toggleWishlist(carId, button) {
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    const isInWishlist = wishlist.includes(carId);
    
    if (isInWishlist) {
        // Remove from wishlist
        const index = wishlist.indexOf(carId);
        wishlist.splice(index, 1);
        button.classList.remove('wishlist-added');
        button.title = 'Add to Wishlist';
        showNotification('Car removed from wishlist', 'info');
    } else {
        // Add to wishlist
        wishlist.push(carId);
        button.classList.add('wishlist-added');
        button.title = 'Remove from Wishlist';
        showNotification('Car added to wishlist!', 'success');
    }
    
    localStorage.setItem('wishlist', JSON.stringify(wishlist));
}

// Initialize wishlist status on page load
function initializeWishlistStatus() {
    const wishlistButtons = document.querySelectorAll('.btn-secondary[href*="wishlist.php"]');
    wishlistButtons.forEach(button => {
        const href = button.getAttribute('href');
        const carId = href.match(/car_id=(\d+)/)?.[1];
        
        if (carId && checkWishlistStatus(carId)) {
            button.classList.add('wishlist-added');
            button.title = 'Remove from Wishlist';
        }
    });
}

// Call initialization when DOM is loaded
document.addEventListener('DOMContentLoaded', initializeWishlistStatus);
