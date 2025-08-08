<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WanderPH - Login & Register</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <style>
        /* Your existing CSS from paste.txt */
        /* Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";
            line-height: 1.6;
            color: #1b1b18;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            body {
                color: #ededec;
                background: linear-gradient(135deg, #0a0a0a 0%, #161615 100%);
            }
        }

        /* Container */
        .auth-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }

        /* Header */
        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 700;
            color: #f53003;
            margin-bottom: 0.5rem;
        }

        .tagline {
            color: #706f6c;
            font-size: 1rem;
            font-weight: 400;
        }

        @media (prefers-color-scheme: dark) {
            .logo {
                color: #ff4433;
            }
            
            .tagline {
                color: #a1a09a;
            }
        }

        /* Auth Card */
        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 
                0 4px 6px -1px rgba(0, 0, 0, 0.1),
                0 2px 4px -1px rgba(0, 0, 0, 0.06),
                inset 0 0 0 1px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
            position: relative;
        }

        @media (prefers-color-scheme: dark) {
            .auth-card {
                background: #161615;
                box-shadow: 
                    0 4px 6px -1px rgba(0, 0, 0, 0.3),
                    0 2px 4px -1px rgba(0, 0, 0, 0.2),
                    inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            }
        }

        /* Tab Navigation */
        .tab-navigation {
            display: flex;
            border-bottom: 1px solid #e3e3e0;
        }

        @media (prefers-color-scheme: dark) {
            .tab-navigation {
                border-bottom-color: #3e3e3a;
            }
        }

        .tab-button {
            flex: 1;
            padding: 1rem 1.5rem;
            background: none;
            border: none;
            font-size: 1rem;
            font-weight: 500;
            color: #706f6c;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            font-family: inherit;
        }

        .tab-button:hover {
            color: #1b1b18;
            background: rgba(0, 0, 0, 0.02);
        }

        .tab-button.active {
            color: #f53003;
            background: rgba(245, 48, 3, 0.05);
        }

        .tab-button.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #f53003;
        }

        @media (prefers-color-scheme: dark) {
            .tab-button {
                color: #a1a09a;
            }
            
            .tab-button:hover {
                color: #ededec;
                background: rgba(255, 255, 255, 0.05);
            }
            
            .tab-button.active {
                color: #ff4433;
                background: rgba(255, 68, 51, 0.1);
            }
            
            .tab-button.active::after {
                background: #ff4433;
            }
        }

        /* Form Container */
        .form-container {
            padding: 2rem;
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }

        .form-container.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Header */
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h2 {
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1b1b18;
        }

        .form-header p {
            color: #706f6c;
            font-size: 0.9rem;
        }

        @media (prefers-color-scheme: dark) {
            .form-header h2 {
                color: #ededec;
            }
            
            .form-header p {
                color: #a1a09a;
            }
        }

        /* Form Styles */
        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .form-row {
            display: flex;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .form-group label {
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #1b1b18;
            font-size: 0.9rem;
        }

        .form-group input {
            padding: 0.875rem 1rem;
            width: 100%;
            border: 1px solid #e3e3e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.2s ease;
            background: white;
            color: #1b1b18;
            font-family: inherit;
        }

        .form-group input:focus {
            outline: none;
            border-color: #f53003;
            box-shadow: 0 0 0 3px rgba(245, 48, 3, 0.1);
        }

        .password-hint {
            color: #706f6c;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        @media (prefers-color-scheme: dark) {
            .form-group label {
                color: #ededec;
            }
            
            .form-group input {
                background: #0a0a0a;
                border-color: #3e3e3a;
                color: #ededec;
            }
            
            .form-group input:focus {
                border-color: #ff4433;
                box-shadow: 0 0 0 3px rgba(255, 68, 51, 0.1);
            }
            
            .password-hint {
                color: #a1a09a;
            }
        }

        /* Form Options */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            color: #706f6c;
            cursor: pointer;
        }

        .checkbox-label input {
            display: none;
        }

        .checkmark {
            width: 18px;
            height: 18px;
            border: 1px solid #e3e3e0;
            border-radius: 4px;
            margin-right: 0.5rem;
            position: relative;
            transition: all 0.2s ease;
        }

        .checkbox-label input:checked + .checkmark {
            background: #f53003;
            border-color: #f53003;
        }

        .checkbox-label input:checked + .checkmark::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 12px;
            font-weight: bold;
        }

        .forgot-link,
        .terms-link {
            color: #f53003;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.2s ease;
        }

        .forgot-link:hover,
        .terms-link:hover {
            color: #d63f00;
            text-decoration: underline;
        }

        @media (prefers-color-scheme: dark) {
            .checkbox-label {
                color: #a1a09a;
            }
            
            .checkmark {
                border-color: #3e3e3a;
                background: #0a0a0a;
            }
            
            .checkbox-label input:checked + .checkmark {
                background: #ff4433;
                border-color: #ff4433;
            }
            
            .forgot-link,
            .terms-link {
                color: #ff4433;
            }
            
            .forgot-link:hover,
            .terms-link:hover {
                color: #ff6b5a;
            }
        }

        /* Submit Button */
        .submit-btn {
            background: #f53003;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            font-family: inherit;
            margin-top: 0.5rem;
        }

        .submit-btn:hover {
            background: #d63f00;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(245, 48, 3, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        @media (prefers-color-scheme: dark) {
            .submit-btn {
                background: #ff4433;
            }
            
            .submit-btn:hover {
                background: #ff6b5a;
                box-shadow: 0 4px 8px rgba(255, 68, 51, 0.3);
            }
        }

        /* Footer */
        .auth-footer {
            margin-top: 2rem;
            text-align: center;
            color: #706f6c;
            font-size: 0.8rem;
        }

        @media (prefers-color-scheme: dark) {
            .auth-footer {
                color: #a1a09a;
            }
        }

        /* Responsive Design */
        @media (max-width: 640px) {
            .auth-container {
                padding: 0.5rem;
            }
            
            .auth-header {
                margin-bottom: 1.5rem;
            }
            
            .logo {
                font-size: 2rem;
            }
            
            .form-container {
                padding: 1.5rem;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .tab-button {
                padding: 0.875rem 1rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .auth-card {
                border-radius: 12px;
                margin: 0 0.5rem;
            }
            
            .logo {
                font-size: 1.75rem;
            }
            
            .form-header h2 {
                font-size: 1.5rem;
            }
        }

        /* Error Styles */
        .form-group input.error {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        .error-message {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.25rem;
            display: block;
        }

        /* Laravel Error Messages */
        .laravel-errors {
            background: #fee2e2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .laravel-errors ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .laravel-errors li {
            color: #dc2626;
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }

        .laravel-errors li:last-child {
            margin-bottom: 0;
        }

        @media (prefers-color-scheme: dark) {
            .form-group input.error {
                border-color: #ef4444;
                box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
            }
            
            .error-message {
                color: #ef4444;
            }

            .laravel-errors {
                background: #3f1f1f;
                border-color: #5f2f2f;
            }

            .laravel-errors li {
                color: #ef4444;
            }
        }

        /* Loading State */
        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .submit-btn:disabled:hover {
            background: #f53003;
            transform: none;
            box-shadow: none;
        }

        @media (prefers-color-scheme: dark) {
            .submit-btn:disabled:hover {
                background: #ff4433;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <!-- Header -->
        <header class="auth-header">
            <div class="logo-section">
                <h1 class="logo">WanderPH</h1>
                <p class="tagline">Your Gateway to Honest Resort Feedback in the Philippines</p>
            </div>
        </header>

        <!-- Main Auth Card -->
        <main class="auth-main">
            <div class="auth-card">
                <!-- Tab Navigation -->
                <div class="tab-navigation">
                    <button class="tab-button active" data-tab="login">Login</button>
                    <button class="tab-button" data-tab="register">Register</button>
                </div>

                <!-- Login Form -->
                <div class="form-container active" id="login-form">
                    <div class="form-header">
                        <h2>Welcome Back</h2>
                        <p>Sign in to browse resort feedback and plan with confidence</p>
                    </div>

                    <!-- Display Laravel Validation Errors -->
                    <div id="login-errors" class="laravel-errors" style="display: none;">
                        <ul id="login-error-list"></ul>
                    </div>
                    
                    <form class="auth-form" action="/login" method="POST" id="loginForm">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-group">
                            <label for="login-email">Email Address</label>
                            <input type="email" id="login-email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="login-password">Password</label>
                            <input type="password" id="login-password" name="password" required>
                        </div>
                        
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remember">
                                <span class="checkmark"></span>
                                Remember me
                            </label>
                            <a href="/forgot-password" class="forgot-link">Forgot Password?</a>
                        </div>
                        
                        <button type="submit" class="submit-btn">Sign In</button>
                    </form>
                </div>

                <!-- Register Form -->
                <div class="form-container" id="register-form">
                    <div class="form-header">
                        <h2>Create Account</h2>
                        <p>Explore genuine reviews before your next getaway</p>
                    </div>

                    <!-- Display Laravel Validation Errors -->
                    <div id="register-errors" class="laravel-errors" style="display: none;">
                        <ul id="register-error-list"></ul>
                    </div>
                    
                    <form class="auth-form" action="/register" method="POST" id="registerForm">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first-name">First Name</label>
                                <input type="text" id="first-name" name="first_name" required>
                            </div>
                            <div class="form-group">
                                <label for="last-name">Last Name</label>
                                <input type="text" id="last-name" name="last_name" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="register-email">Email Address</label>
                            <input type="email" id="register-email" name="email" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="register-password">Password</label>
                            <input type="password" id="register-password" name="password" required>
                            <small class="password-hint">At least 8 characters</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm-password">Confirm Password</label>
                            <input type="password" id="confirm-password" name="password_confirmation" required>
                        </div>
                        
                        <div class="form-options">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms" required id="terms-checkbox">
                                <span class="checkmark"></span>
                                I agree to the <a href="/terms" class="terms-link">Terms of Service </a> and <a href="/privacy" class="terms-link"> Privacy Policy</a>
                            </label>
                        </div>
                        
                        <button type="submit" class="submit-btn">Create Account</button>
                    </form>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="auth-footer">
            <p>&copy; 2025 WanderPH. All rights reserved.</p>
        </footer>
    </div>

    <script>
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

                    // Clear any previous error messages when switching tabs
                    clearAllErrors();
                });
            });
            
            // Form validation and submission
            const loginForm = document.getElementById('loginForm');
            const registerForm = document.getElementById('registerForm');
            
            // Login form submission
            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    clearAllErrors();
                    
                    if (validateLoginForm()) {
                        submitForm(this, 'login');
                    }
                });
            }

            // Register form submission
            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    clearAllErrors();
                    
                    if (validateRegisterForm()) {
                        submitForm(this, 'register');
                    }
                });
            }
            
            // Real-time validation
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });
                
                input.addEventListener('input', function() {
                    clearFieldError(this);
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

            // Auto-focus first input when tab is switched
            tabButtons.forEach(button => {
                button.addEventListener('click', function() {
                    setTimeout(() => {
                        const activeForm = document.querySelector('.form-container.active');
                        const firstInput = activeForm.querySelector('input[type="email"], input[type="text"]');
                        if (firstInput) {
                            firstInput.focus();
                        }
                    }, 100);
                });
            });
        });

        // Form submission function
        async function submitForm(form, formType) {
            const submitBtn = form.querySelector('.submit-btn');
            const originalText = submitBtn.textContent;
            
            // Show loading state
            submitBtn.textContent = 'Please wait...';
            submitBtn.disabled = true;
            
            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });

                if (response.ok) {
                    // Success - redirect to dashboard
                    window.location.href = '/dashboard';
                } else {
                    const data = await response.json();
                    if (data.errors) {
                        displayLaravelErrors(data.errors, formType);
                    } else if (data.message) {
                        displayGenericError(data.message, formType);
                    } else {
                        displayGenericError('An error occurred. Please try again.', formType);
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                displayGenericError('Network error. Please check your connection and try again.', formType);
            } finally {
                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        }

        // Display Laravel validation errors
        function displayLaravelErrors(errors, formType) {
            const errorDiv = document.getElementById(formType + '-errors');
            const errorList = document.getElementById(formType + '-error-list');
            
            errorList.innerHTML = '';
            
            Object.keys(errors).forEach(field => {
                errors[field].forEach(message => {
                    const li = document.createElement('li');
                    li.textContent = message;
                    errorList.appendChild(li);
                });
            });
            
            errorDiv.style.display = 'block';
        }

        // Display generic error message
        function displayGenericError(message, formType) {
            const errorDiv = document.getElementById(formType + '-errors');
            const errorList = document.getElementById(formType + '-error-list');
            
            errorList.innerHTML = `<li>${message}</li>`;
            errorDiv.style.display = 'block';
        }

        // Validation functions
        function validateLoginForm() {
            let isValid = true;
            
            const email = document.getElementById('login-email');
            const password = document.getElementById('login-password');
            
            if (!validateField(email)) isValid = false;
            if (!validateField(password)) isValid = false;
            
            return isValid;
        }

        function validateRegisterForm() {
            let isValid = true;
            
            const firstName = document.getElementById('first-name');
            const lastName = document.getElementById('last-name');
            const email = document.getElementById('register-email');
            const password = document.getElementById('register-password');
            const confirmPassword = document.getElementById('confirm-password');
            const termsCheckbox = document.getElementById('terms-checkbox');
            
            if (!validateField(firstName)) isValid = false;
            if (!validateField(lastName)) isValid = false;
            if (!validateField(email)) isValid = false;
            if (!validateField(password)) isValid = false;
            if (!validateField(confirmPassword)) isValid = false;
            if (!validatePasswordConfirmation()) isValid = false;
            
            // Check terms checkbox
            if (!termsCheckbox.checked) {
                showFieldError(termsCheckbox, 'You must agree to the Terms of Service and Privacy Policy.');
                isValid = false;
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
            if ((name === 'password' || field.id === 'register-password') && value && field.id !== 'login-password') {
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

        function clearAllErrors() {
            // Clear all field errors
            document.querySelectorAll('.error').forEach(field => {
                field.classList.remove('error');
            });
            document.querySelectorAll('.error-message').forEach(msg => {
                msg.remove();
            });
            
            // Clear Laravel error displays
            document.querySelectorAll('.laravel-errors').forEach(errorDiv => {
                errorDiv.style.display = 'none';
            });
        }
    </script>
</body>
</html>