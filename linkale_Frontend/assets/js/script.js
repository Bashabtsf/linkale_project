// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.navbar')) {
            navLinks.classList.remove('active');
        }
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#e74c3c';
                    
                    // Add error message if not exists
                    if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('field-error')) {
                        const error = document.createElement('span');
                        error.className = 'field-error';
                        error.style.color = '#e74c3c';
                        error.style.fontSize = '0.85rem';
                        error.textContent = 'This field is required';
                        field.parentNode.insertBefore(error, field.nextSibling);
                    }
                } else {
                    field.style.borderColor = '#ddd';
                    
                    // Remove error message if exists
                    if (field.nextElementSibling && field.nextElementSibling.classList.contains('field-error')) {
                        field.nextElementSibling.remove();
                    }
                }
            });
            
            if (!isValid) {
                event.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Password strength indicator
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        input.addEventListener('input', function() {
            const strength = checkPasswordStrength(this.value);
            const indicator = this.parentNode.querySelector('.password-strength');
            
            if (!indicator) {
                const div = document.createElement('div');
                div.className = 'password-strength';
                this.parentNode.appendChild(div);
            }
            
            const indicatorDiv = this.parentNode.querySelector('.password-strength');
            indicatorDiv.textContent = `Strength: ${strength}`;
            indicatorDiv.style.color = strength === 'Weak' ? '#e74c3c' : 
                                     strength === 'Medium' ? '#f39c12' : '#27ae60';
        });
    });
    
    // Deal expiration countdown
    const expiryDates = document.querySelectorAll('.expiry-date');
    expiryDates.forEach(element => {
        const expiryDate = new Date(element.dataset.expiry);
        const now = new Date();
        const diffTime = expiryDate - now;
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        if (diffDays > 0) {
            element.textContent = `Expires in ${diffDays} day${diffDays !== 1 ? 's' : ''}`;
        } else if (diffDays === 0) {
            element.textContent = 'Expires today!';
            element.style.color = '#e74c3c';
            element.style.fontWeight = 'bold';
        } else {
            element.textContent = 'Expired';
            element.style.color = '#95a5a6';
        }
    });
    
    // Follow/Unfollow business toggle
    const followButtons = document.querySelectorAll('.follow-btn');
    followButtons.forEach(button => {
        button.addEventListener('click', function() {
            const businessId = this.dataset.businessId;
            const isFollowing = this.dataset.following === 'true';
            
            // Toggle UI
            if (isFollowing) {
                this.innerHTML = '<i class="far fa-heart"></i> Follow';
                this.dataset.following = 'false';
                this.classList.remove('following');
            } else {
                this.innerHTML = '<i class="fas fa-heart"></i> Following';
                this.dataset.following = 'true';
                this.classList.add('following');
            }
            
            // Send AJAX request
            fetch('ajax/follow.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `business_id=${businessId}&action=${isFollowing ? 'unfollow' : 'follow'}`
            })
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    // Revert UI if request failed
                    if (isFollowing) {
                        this.innerHTML = '<i class="fas fa-heart"></i> Following';
                        this.dataset.following = 'true';
                        this.classList.add('following');
                    } else {
                        this.innerHTML = '<i class="far fa-heart"></i> Follow';
                        this.dataset.following = 'false';
                        this.classList.remove('following');
                    }
                    alert(data.message || 'Operation failed. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Network error. Please try again.');
            });
        });
    });
});

// Password strength checker
function checkPasswordStrength(password) {
    if (password.length < 6) return 'Weak';
    
    const hasUpperCase = /[A-Z]/.test(password);
    const hasLowerCase = /[a-z]/.test(password);
    const hasNumbers = /\d/.test(password);
    const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(password);
    
    let score = 0;
    if (hasUpperCase) score++;
    if (hasLowerCase) score++;
    if (hasNumbers) score++;
    if (hasSpecial) score++;
    if (password.length >= 8) score++;
    
    if (score < 2) return 'Weak';
    if (score < 4) return 'Medium';
    return 'Strong';
}

// Image preview for file inputs
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    const file = input.files[0];
    const reader = new FileReader();
    
    reader.onloadend = function() {
        preview.src = reader.result;
    };
    
    if (file) {
        reader.readAsDataURL(file);
    } else {
        preview.src = '';
    }
}

// Auto-expire deals check
function checkDealExpiry() {
    const dealCards = document.querySelectorAll('.deal-card');
    const now = new Date();
    
    dealCards.forEach(card => {
        const expiryElement = card.querySelector('.expiry-date');
        if (expiryElement && expiryElement.dataset.expiry) {
            const expiryDate = new Date(expiryElement.dataset.expiry);
            if (expiryDate < now) {
                card.style.opacity = '0.7';
                card.querySelector('.btn-deal').textContent = 'Expired';
                card.querySelector('.btn-deal').style.backgroundColor = '#95a5a6';
                card.querySelector('.btn-deal').style.cursor = 'not-allowed';
                card.querySelector('.btn-deal').removeAttribute('href');
            }
        }
    });
}

// Initialize expiry check
window.addEventListener('load', checkDealExpiry);