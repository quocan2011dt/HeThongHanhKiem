// assets/js/reset_password.js

document.addEventListener('DOMContentLoaded', function() {
    const resetForm = document.getElementById('resetForm');
    if (resetForm) {
        resetForm.addEventListener('submit', handleResetSubmit);
    }

    const usernameEmailInput = document.getElementById('username_email');
    if (usernameEmailInput) {
        usernameEmailInput.addEventListener('input', validateUsernameEmail);
    }
});

function validateUsernameEmail() {
    const input = document.getElementById('username_email');
    const value = input.value.trim();
    
    if (value.length > 0) {
        const isValid = validateInput(value);
        input.classList.toggle('valid', isValid);
    } else {
        input.classList.remove('valid');
    }
}

function validateInput(input) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const usernameRegex = /^[a-zA-Z0-9_]{3,20}$/;
    
    return emailRegex.test(input) || usernameRegex.test(input);
}

function handleResetSubmit(e) {
    e.preventDefault();
    
    const usernameOrEmail = document.getElementById('username_email').value.trim();
    const resetBtn = document.getElementById('resetBtn');
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');
    
    // Hide previous messages
    if (errorMessage) errorMessage.style.display = 'none';
    if (successMessage) successMessage.style.display = 'none';
    
    // Validate input
    if (!usernameOrEmail) {
        showError('Vui lòng nhập tên đăng nhập hoặc email');
        return;
    }
    
    if (!validateInput(usernameOrEmail)) {
        showError('Tên đăng nhập hoặc email không hợp lệ');
        return;
    }
    
    // Show loading state
    setButtonLoading(resetBtn, true);
    
    // Send reset request
    fetch('api/reset_password.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ username_email: usernameOrEmail })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccess('Yêu cầu đặt lại mật khẩu đã được gửi thành công! Admin sẽ xem xét và liên hệ với bạn sớm nhất có thể.');
            // Clear form after success
            setTimeout(() => {
                document.getElementById('resetForm').reset();
                document.getElementById('username_email').classList.remove('valid');
            }, 2000);
        } else {
            showError(data.error || 'Có lỗi xảy ra khi gửi yêu cầu');
        }
    })
    .catch(error => {
        console.error('Password reset error:', error);
        showError('Có lỗi xảy ra. Vui lòng thử lại sau.');
    })
    .finally(() => {
        setButtonLoading(resetBtn, false);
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