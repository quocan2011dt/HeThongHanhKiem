// assets/js/register.js

document.addEventListener('DOMContentLoaded', function() {
    initializePasswordValidation();
    
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegisterSubmit);
    }
});

function initializePasswordValidation() {
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const usernameInput = document.getElementById('username');
    const fullnameInput = document.getElementById('fullname');

    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            validatePassword(this.value);
            checkFormValidity();
        });
    }

    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', function() {
            validatePasswordConfirmation();
            checkFormValidity();
        });
    }

    if (usernameInput) {
        usernameInput.addEventListener('input', function() {
            validateUsername(this.value);
            checkFormValidity();
        });
    }

    if (fullnameInput) {
        fullnameInput.addEventListener('input', checkFormValidity);
    }
}

function validatePassword(password) {
    const requirements = {
        length: password.length >= 8 && password.length <= 32,
        uppercase: /[A-Z]/.test(password),
        lowercase: /[a-z]/.test(password),
        number: /[0-9]/.test(password),
        special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
    };

    // Update UI
    updateRequirement('lengthReq', requirements.length);
    updateRequirement('uppercaseReq', requirements.uppercase);
    updateRequirement('lowercaseReq', requirements.lowercase);
    updateRequirement('numberReq', requirements.number);
    updateRequirement('specialReq', requirements.special);

    const isValid = Object.values(requirements).every(req => req);
    
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        if (password.length > 0) {
            passwordInput.classList.toggle('valid', isValid);
            passwordInput.classList.toggle('invalid', !isValid);
        } else {
            passwordInput.classList.remove('valid', 'invalid');
        }
    }

    return isValid;
}

function validatePasswordConfirmation() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const confirmInput = document.getElementById('confirm_password');
    
    if (confirmPassword.length > 0) {
        const isMatch = password === confirmPassword;
        confirmInput.classList.toggle('valid', isMatch);
        confirmInput.classList.toggle('invalid', !isMatch);
        return isMatch;
    } else {
        confirmInput.classList.remove('valid', 'invalid');
        return false;
    }
}

function validateUsername(username) {
    const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
    const isValid = usernameRegex.test(username);
    
    const usernameInput = document.getElementById('username');
    if (usernameInput) {
        if (username.length > 0) {
            usernameInput.classList.toggle('valid', isValid);
            usernameInput.classList.toggle('invalid', !isValid);
        } else {
            usernameInput.classList.remove('valid', 'invalid');
        }
    }
    
    return isValid;
}

function updateRequirement(elementId, isValid) {
    const element = document.getElementById(elementId);
    if (element) {
        if (isValid) {
            element.classList.add('valid');
        } else {
            element.classList.remove('valid');
        }
    }
}

function checkFormValidity() {
    const fullname = document.getElementById('fullname').value.trim();
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    const isValid = fullname.length > 0 &&
                   validateUsername(username) &&
                   validatePassword(password) &&
                   validatePasswordConfirmation() &&
                   password === confirmPassword;

    const registerBtn = document.getElementById('registerBtn');
    if (registerBtn) {
        registerBtn.disabled = !isValid;
    }
}

function handleRegisterSubmit(e) {
    e.preventDefault();
    
    const formData = {
        fullname: document.getElementById('fullname').value.trim(),
        username: document.getElementById('username').value.trim(),
        email: document.getElementById('email').value.trim(),
        password: document.getElementById('password').value,
        confirm_password: document.getElementById('confirm_password').value
    };

    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');
    const registerBtn = document.getElementById('registerBtn');

    // Hide previous messages
    if (errorMessage) errorMessage.style.display = 'none';
    if (successMessage) successMessage.style.display = 'none';

    // Final validation
    if (!validateUsername(formData.username)) {
        showError('Tên đăng nhập không hợp lệ');
        return;
    }

    if (!validatePassword(formData.password)) {
        showError('Mật khẩu không đáp ứng yêu cầu');
        return;
    }

    if (formData.password !== formData.confirm_password) {
        showError('Mật khẩu xác nhận không khớp');
        return;
    }

    // Show loading state
    setButtonLoading(registerBtn, true);

    // Submit registration
    fetch('api/register.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Yêu cầu tạo tài khoản đã được gửi thành công! Vui lòng chờ admin phê duyệt.');
            // Reset form after success
            setTimeout(() => {
                document.getElementById('registerForm').reset();
                document.querySelectorAll('.form-input').forEach(input => {
                    input.classList.remove('valid', 'invalid');
                });
                document.querySelectorAll('.requirement').forEach(req => {
                    req.classList.remove('valid');
                });
                registerBtn.disabled = true;
            }, 2000);
        } else {
            showError(data.error || 'Có lỗi xảy ra khi đăng ký');
        }
    })
    .catch(error => {
        console.error('Registration error:', error);
        showError('Có lỗi xảy ra. Vui lòng thử lại sau.');
    })
    .finally(() => {
        setButtonLoading(registerBtn, false);
    });
}

function showError(message) {
    const errorMessage = document.getElementById('errorMessage');
    if (errorMessage) {
        errorMessage.textContent = message;
        errorMessage.style.display = 'block';
    }
}

function showSuccess(message) {
    const successMessage = document.getElementById('successMessage');
    if (successMessage) {
        successMessage.textContent = message;
        successMessage.style.display = 'block';
    }
}