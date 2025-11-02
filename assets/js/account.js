// assets/js/account.js

document.addEventListener('DOMContentLoaded', function() {
    loadAccountInfo();

    // Change password button
    const changePasswordBtn = document.getElementById('changePasswordBtn');
    if (changePasswordBtn) {
        changePasswordBtn.addEventListener('click', changePassword);
    }
});

function loadAccountInfo() {
    fetch('api/get_account_info.php')
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            updateAccountInfo(data);
        })
        .catch(error => {
            console.error('Error loading account info:', error);
            showMessage('Lỗi tải thông tin tài khoản', 'error');
        });
}

function updateAccountInfo(accountInfo) {
    document.getElementById('fullname').textContent = accountInfo.fullname || 'N/A';
    document.getElementById('username').textContent = accountInfo.username || 'N/A';
    document.getElementById('email').textContent = accountInfo.email || 'N/A';
    document.getElementById('role').textContent = accountInfo.role || 'N/A';
}

function changePassword() {
    window.location.href = 'reset_password.php';
}