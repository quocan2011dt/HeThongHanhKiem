// assets/js/complaints.js

document.addEventListener('DOMContentLoaded', function() {
    loadComplaints();

    // Handle complaint form submission
    const complaintForm = document.getElementById('complaintForm');
    if (complaintForm) {
        complaintForm.addEventListener('submit', handleComplaintSubmit);
    }
});

function loadComplaints() {
    fetch('api/get_complaints.php')
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(complaints => {
            updateComplaintsTable(complaints);
        })
        .catch(error => {
            console.error('Error loading complaints:', error);
            showMessage('Lỗi tải danh sách khiếu nại', 'error');
        });
}

function updateComplaintsTable(complaints) {
    const tbody = document.getElementById('complaintsTable');
    if (!tbody) return;

    if (complaints && complaints.length > 0) {
        tbody.innerHTML = complaints.map(complaint => `
            <tr>
                <td>${formatDate(complaint.created_at)}</td>
                <td>${escapeHtml(complaint.content)}</td>
                <td>
                    <span class="status-badge ${getStatusClass(complaint.status)}">
                        ${getStatusText(complaint.status)}
                    </span>
                </td>
            </tr>
        `).join('');
    } else {
        tbody.innerHTML = '<tr><td colspan="3">Không có khiếu nại nào</td></tr>';
    }
}

function handleComplaintSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    
    // Set button loading state
    setButtonLoading(submitButton, true);
    
    fetch('api/submit_complaint.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.ok) {
            showMessage('Gửi khiếu nại thành công!');
            form.reset();
            loadComplaints(); // Reload complaints list
        } else {
            showMessage('Lỗi khi gửi khiếu nại: ' + (data.error || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error submitting complaint:', error);
        showMessage('Lỗi khi gửi khiếu nại!', 'error');
    })
    .finally(() => {
        setButtonLoading(submitButton, false);
    });
}

function getStatusClass(status) {
    switch (status) {
        case 'pending': return 'status-pending';
        case 'reviewed': return 'status-reviewed';
        case 'resolved': return 'status-resolved';
        default: return 'status-pending';
    }
}

function getStatusText(status) {
    switch (status) {
        case 'pending': return 'Đang chờ';
        case 'reviewed': return 'Đã xem xét';
        case 'resolved': return 'Đã giải quyết';
        default: return status;
    }
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
    return new Date(dateString).toLocaleDateString('vi-VN', options);
}

function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}