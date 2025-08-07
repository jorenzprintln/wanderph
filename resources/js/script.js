// Tab switching functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.tab-button');
    const formContainers = document.querySelectorAll('.form-container');
    
    // Tab switching
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all tabs and forms
            tabButtons.forEach(btn => btn.classList.remove('active'));
            formContainers.forEach(container => container.classList.remove('active'));
            
            // Add active class to clicked tab and corresponding form
            this.classList.add('active');
            document.getElementById(targetTab + '-form').classList.add('active');
        });
    });
    
    // Form validation
    const forms = document.querySelectorAll('.auth-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
        
        // Real-time validation
        const inputs = form.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });
    });
    
    // Password confirmation validation for register form
    const confirmPassword = document.getElementById('confirm-password');
    const registerPassword = document.getElementById('register-password');
    
    if (confirmPassword && registerPassword) {
        confirmPassword.addEventListener('input', function() {
            validatePasswordConfirmation();
        });
        
        registerPassword.addEventListener('input', function() {
            if (confirmPassword.value) {
                validatePasswordConfirmation();
            }
        });
    }
});

// Validation functions
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    // Special validation for register form
    if (form.querySelector('#confirm-password')) {
        if (!validatePasswordConfirmation()) {
            isValid = false;
        }
    }
    
    return isValid;
}

function validateField(field) {
    const value = field.value.trim();
    const type = field.type;
    const name = field.name;
    
    // Clear previous errors
    clearFieldError(field);
    
    // Required field validation
    if (field.hasAttribute('required') && !value) {
        showFieldError(field, 'This field is required.');
        return false;
    }
    
    // Email validation
    if (type === 'email' && value) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showFieldError(field, 'Please enter a valid email address.');
            return false;
        }
    }
    
    // Password validation
    if ((name === 'password' || field.id === 'register-password') && value) {
        if (value.length < 8) {
            showFieldError(field, 'Password must be at least 8 characters long.');
            return false;
        }
    }
    
    // Name validation
    if ((name === 'first_name' || name === 'last_name') && value) {
        const nameRegex = /^[a-zA-Z\s]+$/;
        if (!nameRegex.test(value)) {
            showFieldError(field, 'Please enter a valid name (letters only).');
            return false;
        }
    }
    
    return true;
}

function validatePasswordConfirmation() {
    const password = document.getElementById('register-password');
    const confirmPassword = document.getElementById('confirm-password');
    
    if (!password || !confirmPassword) return true;
    
    clearFieldError(confirmPassword);
    
    if (confirmPassword.value && password.value !== confirmPassword.value) {
        showFieldError(confirmPassword, 'Passwords do not match.');
        return false;
    }
    
    return true;
}

function showFieldError(field, message) {
    // Remove existing error
    clearFieldError(field);
    
    // Add error styling
    field.classList.add('error');
    
    // Create error message element
    const errorElement = document.createElement('span');
    errorElement.className = 'error-message';
    errorElement.textContent = message;
    
    // Insert after the field
    field.parentNode.insertBefore(errorElement, field.nextSibling);
}

function clearFieldError(field) {
    field.classList.remove('error');
    const errorMessage = field.parentNode.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
}

// Enhanced user experience features
document.addEventListener('DOMContentLoaded', function() {
    // Auto-focus first input when tab is switched
    const tabButtons = document.querySelectorAll('.tab-button');
    
    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            setTimeout(() => {
                const activeForm = document.querySelector('.form-container.active');
                const firstInput = activeForm.querySelector('input');
                if (firstInput) {
                    firstInput.focus();
                }
            }, 100);
        });
    });
    
    // Show/hide password functionality (if needed in future)
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        // Add eye icon container if you want to implement show/hide password
        // This is a placeholder for future enhancement
    });
    
    // Form submission loading state
    const submitButtons = document.querySelectorAll('.submit-btn');
    submitButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            if (validateForm(form)) {
                // Add loading state
                this.textContent = 'Please wait...';
                this.disabled = true;
                
                // Re-enable after a delay (remove this in production)
                setTimeout(() => {
                    this.textContent = this.closest('#login-form') ? 'Sign In' : 'Create Account';
                    this.disabled = false;
                }, 2000);
            }
        });
    });
});