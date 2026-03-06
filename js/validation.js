// validation.js - Form validation functions

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^[0-9]{10}$/;
    return re.test(phone);
}

function validatePassword(password) {
    // At least 6 characters
    return password.length >= 6;
}

function validateName(name) {
    // At least 2 characters, only letters and spaces
    const re = /^[A-Za-z\s]{2,}$/;
    return re.test(name);
}

function validateAddress(address) {
    // At least 10 characters
    return address.length >= 10;
}

function validateForm(formData) {
    const errors = {};
    
    if (formData.name && !validateName(formData.name)) {
        errors.name = 'Please enter a valid name (minimum 2 characters)';
    }
    
    if (formData.email && !validateEmail(formData.email)) {
        errors.email = 'Please enter a valid email address';
    }
    
    if (formData.phone && !validatePhone(formData.phone)) {
        errors.phone = 'Please enter a valid 10-digit phone number';
    }
    
    if (formData.password && !validatePassword(formData.password)) {
        errors.password = 'Password must be at least 6 characters long';
    }
    
    if (formData.address && !validateAddress(formData.address)) {
        errors.address = 'Please enter a complete address (minimum 10 characters)';
    }
    
    if (formData.password && formData.confirmPassword && formData.password !== formData.confirmPassword) {
        errors.confirmPassword = 'Passwords do not match';
    }
    
    return {
        isValid: Object.keys(errors).length === 0,
        errors: errors
    };
}

function showFormErrors(formId, errors) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    // Clear previous errors
    const errorElements = form.querySelectorAll('.error-message');
    errorElements.forEach(el => el.remove());
    
    // Remove error borders
    const inputs = form.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.classList.remove('error');
    });
    
    // Add new errors
    Object.keys(errors).forEach(fieldName => {
        const input = form.querySelector(`[name="${fieldName}"]`);
        if (input) {
            input.classList.add('error');
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.textContent = errors[fieldName];
            errorDiv.style.cssText = `
                color: #dc3545;
                font-size: 14px;
                margin-top: 5px;
            `;
            
            input.parentNode.appendChild(errorDiv);
        }
    });
}

function addFormValidation(formId, fields) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = {};
        fields.forEach(field => {
            const input = form.querySelector(`[name="${field}"]`);
            if (input) {
                formData[field] = input.value;
            }
        });
        
        const validation = validateForm(formData);
        
        if (validation.isValid) {
            // Form is valid, submit it
            form.submit();
        } else {
            // Show errors
            showFormErrors(formId, validation.errors);
        }
    });
    
    // Add real-time validation
    fields.forEach(field => {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.addEventListener('blur', function() {
                const formData = { [field]: this.value };
                const validation = validateForm(formData);
                
                if (validation.errors[field]) {
                    this.classList.add('error');
                    
                    // Remove existing error message
                    const existingError = this.parentNode.querySelector('.error-message');
                    if (existingError) existingError.remove();
                    
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'error-message';
                    errorDiv.textContent = validation.errors[field];
                    errorDiv.style.cssText = `
                        color: #dc3545;
                        font-size: 14px;
                        margin-top: 5px;
                    `;
                    
                    this.parentNode.appendChild(errorDiv);
                } else {
                    this.classList.remove('error');
                    const existingError = this.parentNode.querySelector('.error-message');
                    if (existingError) existingError.remove();
                }
            });
        }
    });
}

// Add error styles to CSS
document.addEventListener('DOMContentLoaded', function() {
    const style = document.createElement('style');
    style.textContent = `
        .error {
            border-color: #dc3545 !important;
        }
        
        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
        }
    `;
    document.head.appendChild(style);
});