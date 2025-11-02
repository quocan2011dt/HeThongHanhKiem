// assets/js/points_manage.js

let editingPointId = null;

document.addEventListener('DOMContentLoaded', function() {
    loadPoints();

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchPoints();
            }
        });
    }

    // Close modal when clicking outside
    const modal = document.getElementById('pointModal');
    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    }
});

function loadPoints() {
    fetch("api/get_points.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(points => {
            updatePointsTable(points);
        })
        .catch(error => {
            console.error('Error loading points:', error);
            showMessage('Lỗi tải danh sách điểm', 'error');
        });
}

function updatePointsTable(points) {
    const tableBody = document.getElementById('pointsTableBody');
    if (!tableBody) return;

    if (points && points.length > 0) {
        tableBody.innerHTML = points.map(point => `
            <tr>
                <td>${escapeHtml(point.student_name || point.studentName || 'N/A')}</td>
                <td>${escapeHtml(point.class_group || point.classGroup || 'N/A')}</td>
                <td>${point.week || 'N/A'}</td>
                <td>${point.score || '0'}</td>
                <td>${escapeHtml(point.notes || '')}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-primary btn-sm" onclick="openEditModal(${point.id}, '${point.student_name || point.studentName}', '${point.class_group || point.classGroup}', '${point.week}', ${point.score}, '${point.notes}')">Sửa</button>
                        <button class="btn btn-danger btn-sm" onclick="deletePoint(${point.id}, '${point.student_name || point.studentName}')">Xóa</button>
                    </div>
                </td>
            </tr>
        `).join('');
    } else {
        tableBody.innerHTML = `
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-state-icon">📊</div>
                        <p class="empty-state-text">Không có dữ liệu điểm</p>
                        <p class="empty-state-subtext">Nhấn "Thêm điểm" để bắt đầu</p>
                    </div>
                </td>
            </tr>
        `;
    }
}

function openAddModal() {
    document.getElementById('modalTitle').textContent = 'Thêm điểm mới';
    document.getElementById('pointForm').reset();
    clearErrors();
    editingPointId = null;
    document.getElementById('pointModal').classList.add('show');
}

function openEditModal(pointId, studentName, classGroup, week, score, notes) {
    document.getElementById('modalTitle').textContent = 'Sửa điểm';
    document.getElementById('studentName').value = studentName;
    document.getElementById('classGroup').value = classGroup;
    document.getElementById('week').value = week;
    document.getElementById('score').value = score;
    document.getElementById('notes').value = notes;
    clearErrors();
    editingPointId = pointId;
    document.getElementById('pointModal').classList.add('show');
}

function closeModal() {
    document.getElementById('pointModal').classList.remove('show');
    editingPointId = null;
}

function savePoint() {
    if (!validateForm()) {
        return;
    }

    const pointData = {
        studentName: document.getElementById('studentName').value.trim(),
        classGroup: document.getElementById('classGroup').value.trim(),
        week: document.getElementById('week').value,
        score: parseFloat(document.getElementById('score').value),
        notes: document.getElementById('notes').value.trim()
    };

    // Save to database
    fetch('api/update_points.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(pointData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeModal();
            loadPoints();
            showMessage(editingPointId ? 'Cập nhật điểm thành công!' : 'Thêm điểm thành công!');
        } else {
            showMessage('Lỗi: ' + data.error, 'error');
        }
    })
    .catch(error => {
        console.error('Error saving point:', error);
        showMessage('Lỗi khi lưu điểm!', 'error');
    });
}

function deletePoint(pointId, studentName) {
    if (confirm(`Bạn có chắc chắn muốn xóa điểm của ${studentName}?`)) {
        // Delete from database
        // Note: You need to implement the delete API endpoint
        console.log('Deleting point:', pointId);
        showMessage('Xóa điểm thành công!');
        loadPoints();
    }
}

function searchPoints() {
    const searchTerm = document.getElementById('searchInput').value.trim();
    // Implement search functionality
    console.log('Searching points with term:', searchTerm);
    loadPoints(); // Reload with search filter
}

function validateForm() {
    let isValid = true;
    clearErrors();

    const studentName = document.getElementById('studentName').value.trim();
    const classGroup = document.getElementById('classGroup').value.trim();
    const week = document.getElementById('week').value;
    const score = parseFloat(document.getElementById('score').value);

    if (!studentName) {
        showError('studentNameError', 'Vui lòng nhập họ tên học sinh');
        isValid = false;
    }

    if (!classGroup) {
        showError('classGroupError', 'Vui lòng nhập lớp/tổ');
        isValid = false;
    }

    if (!week) {
        showError('weekError', 'Vui lòng chọn tuần');
        isValid = false;
    }

    if (isNaN(score) || score < 0 || score > 10) {
        showError('scoreError', 'Điểm phải từ 0 đến 10');
        isValid = false;
    }

    return isValid;
}

function showError(elementId, message) {
    const errorElement = document.getElementById(elementId);
    const inputElement = errorElement.previousElementSibling;
    errorElement.textContent = message;
    inputElement.classList.add('invalid');
}

function clearErrors() {
    document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
    document.querySelectorAll('.form-control').forEach(el => el.classList.remove('invalid'));
}

function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}