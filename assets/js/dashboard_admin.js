// assets/js/admin_dashboard.js

document.addEventListener('DOMContentLoaded', function() {
    loadAdminDashboard();

    // Add student button event
    const addStudentBtn = document.getElementById('addStudentBtn');
    if (addStudentBtn) {
        addStudentBtn.addEventListener('click', openAddStudentModal);
    }
});

function loadAdminDashboard() {
    // Load statistics from get_admin_stats.php
    fetch("api/get_admin_dashboard.php")
        .then(res => res.json())
        .then(stats => {
            document.getElementById("totalStudents").textContent = stats.total_students;
            document.getElementById("activeStudents").textContent = stats.active_students;
            document.getElementById("averageScore").textContent = stats.average_score;
            document.getElementById("totalClasses").textContent = stats.total_classes;
        })
        .catch(err => {
            console.error("Lỗi load statistics:", err);
            // Set default values if error
            document.getElementById("totalStudents").textContent = "0";
            document.getElementById("activeStudents").textContent = "0";
            document.getElementById("averageScore").textContent = "0";
            document.getElementById("totalClasses").textContent = "0";
        });

    // Load students list
    fetch("api/get_students.php")
        .then(res => res.json())
        .then(students => {
            const tbody = document.getElementById("studentsTableBody");
            if (students && students.length > 0) {
                tbody.innerHTML = students.map(student => `
                    <tr>
                        <td>${student.fullname || 'N/A'}</td>
                        <td>${student.class_name || 'N/A'}</td>
                        <td>${student.conduct_score || '0'}</td>
                        <td>
                            <span class="status-badge ${student.status === 'active' ? 'status-active' : 'status-inactive'}">
                                ${student.status === 'active' ? 'Đang học' : 'Tạm nghỉ'}
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-primary btn-sm" onclick="viewStudent(${student.id})">Xem</button>
                                <button class="btn btn-secondary btn-sm" onclick="editStudent(${student.id})">Sửa</button>
                                <button class="btn btn-danger btn-sm" onclick="deleteStudent(${student.id})">Xóa</button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } else {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <div class="empty-state-icon">👥</div>
                                <p class="empty-state-text">Không có dữ liệu học sinh</p>
                            </div>
                        </td>
                    </tr>
                `;
            }
        })
        .catch(err => {
            console.error("Lỗi load students:", err);
            const tbody = document.getElementById("studentsTableBody");
            tbody.innerHTML = `
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon">❌</div>
                            <p class="empty-state-text">Lỗi tải dữ liệu học sinh</p>
                        </div>
                    </td>
                </tr>
            `;
        });
}
function updateStatistics(stats) {
    if (stats) {
        document.getElementById('totalStudents').textContent = stats.total_students || 0;
        document.getElementById('activeStudents').textContent = stats.active_students || 0;
        document.getElementById('averageScore').textContent = stats.average_score ? stats.average_score.toFixed(1) : 0;
        document.getElementById('totalClasses').textContent = stats.total_classes || 0;
    }
}

function updateStudentsTable(students) {
    const tbody = document.getElementById('studentsTableBody');
    if (!tbody) return;

    if (students && students.length > 0) {
        tbody.innerHTML = students.map(student => `
            <tr>
                <td>${escapeHtml(student.fullname || 'N/A')}</td>
                <td>${escapeHtml(student.class_name || 'N/A')}</td>
                <td>${student.score || 0}</td>
                <td>
                    <span class="status-badge ${student.status === 'active' ? 'status-active' : 'status-inactive'}">
                        ${student.status === 'active' ? 'Đang học' : 'Tạm nghỉ'}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-primary btn-sm" onclick="viewStudent(${student.id})">Xem</button>
                        <button class="btn btn-secondary btn-sm" onclick="editStudent(${student.id})">Sửa</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteStudent(${student.id})">Xóa</button>
                    </div>
                </td>
            </tr>
        `).join('');
    } else {
        tbody.innerHTML = `
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <div class="empty-state-icon">👥</div>
                        <p class="empty-state-text">Không có dữ liệu học sinh</p>
                    </div>
                </td>
            </tr>
        `;
    }
}

function viewStudent(id) {
    alert(`Xem chi tiết học sinh ID: ${id}`);
    // Implement view student details
}

function editStudent(id) {
    alert(`Chỉnh sửa học sinh ID: ${id}`);
    // Implement edit student
}

function deleteStudent(id) {
    if (confirm('Bạn có chắc chắn muốn xóa học sinh này?')) {
        fetch('api/user_action.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=delete&user_id=${id}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.ok) {
                showMessage('Đã xóa học sinh thành công!');
                loadAdminDashboard();
            } else {
                showMessage('Lỗi khi xóa học sinh!', 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting student:', error);
            showMessage('Lỗi khi xóa học sinh!', 'error');
        });
    }
}

function openAddStudentModal() {
    alert('Mở form thêm học sinh mới');
    // Implement add student modal
}

// Utility function to escape HTML
function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}