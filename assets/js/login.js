// assets/js/login.js

document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLoginSubmit);
    }
});

function handleLoginSubmit(e) {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    const loginBtn = document.getElementById('loginBtn');
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');
    
    // Hide previous messages
    if (errorMessage) errorMessage.style.display = 'none';
    if (successMessage) successMessage.style.display = 'none';
    
    // Validate inputs
    if (!username || !password) {
        showError('Vui lòng nhập đầy đủ thông tin');
        return;
    }
    
    // Show loading state
    setButtonLoading(loginBtn, true);
    
    // Submit form via AJAX
    const formData = new FormData();
    formData.append('username', username);
    formData.append('password', password);
    
    fetch('api/login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.redirected) {
            window.location.href = response.url;
        } else {
            return response.text();
        }
    })
    .then(data => {
        if (data) {
            // If we get here, login failed
            showError('Tên đăng nhập hoặc mật khẩu không đúng');
        }
    })
    .catch(error => {
        console.error('Login error:', error);
        showError('Có lỗi xảy ra. Vui lòng thử lại sau.');
    })
    .finally(() => {
        setButtonLoading(loginBtn, false);
    });
}

function showError(message) {
    const errorMessage = document.getElementById('errorMessage');
    if (errorMessage) {
        errorMessage.textContent = message;
        errorMessage.style.display = 'block';
    }
}