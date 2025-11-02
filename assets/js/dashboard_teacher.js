// assets/js/teacher_dashboard.js

document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('classSelect');
    if (classSelect) {
        classSelect.addEventListener('change', function() {
            const selectedClass = this.value;
            if (selectedClass) {
                loadStudentsByClass(selectedClass);
            } else {
                showEmptyState();
            }
        });
    }
});

function loadStudentsByClass(className) {
    fetch("api/get_students.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(students => {
            const filteredStudents = students.filter(student => 
                student.class_name === className
            );
            updateStudentsTable(filteredStudents, className);
        })
        .catch(error => {
            console.error('Error loading students:', error);
            showMessage('Lỗi tải danh sách học sinh', 'error');
            showErrorState();
        });
}

function updateStudentsTable(students, className) {
    const tbody = document.getElementById('studentsTableBody');
    if (!tbody) return;

    if (students && students.length > 0) {
        tbody.innerHTML = students.map(student => `
            <tr>
                <td>${escapeHtml(student.fullname || 'N/A')}</td>
                <td>${escapeHtml(student.class_name || 'N/A')}</td>
                <td id="score-${student.id}">
                    <span class="score-display">${student.conduct_score || '0'}</span>
                </td>
                <td>
                    <button class="btn btn-primary btn-sm" onclick="editScore(${student.id}, ${student.conduct_score || 0})">Sửa điểm</button>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="btn btn-primary btn-sm" onclick="viewStudent(${student.id})">Xem</button>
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
                        <p class="empty-state-text">Không có học sinh nào trong lớp ${className}</p>
                    </div>
                </td>
            </tr>
        `;
    }
}

function editScore(studentId, currentScore) {
    const scoreCell = document.getElementById(`score-${studentId}`);
    
    scoreCell.innerHTML = `
        <input type="number" class="score-input" id="input-${studentId}" 
               value="${currentScore}" min="0" max="10" step="0.1">
        <div class="action-buttons" style="margin-top: 5px;">
            <button class="btn btn-success btn-sm" onclick="saveScore(${studentId})">Lưu</button>
            <button class="btn btn-secondary btn-sm" onclick="cancelEdit(${studentId}, ${currentScore})">Hủy</button>
        </div>
    `;
    
    document.getElementById(`input-${studentId}`).focus();
}

function saveScore(studentId) {
    const input = document.getElementById(`input-${studentId}`);
    const newScore = parseFloat(input.value);
    
    if (isNaN(newScore) || newScore < 0 || newScore > 10) {
        input.classList.add('invalid');
        showMessage('Điểm phải từ 0 đến 10', 'error');
        return;
    }
    
    // Save to database
    fetch('api/update_points.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            student_id: studentId,
            conduct_score: newScore,
            month: 'Tháng ' + (new Date().getMonth() + 1),
            comment: 'Điểm được cập nhật bởi giáo viên'
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const scoreCell = document.getElementById(`score-${studentId}`);
            scoreCell.innerHTML = `<span class="score-display">${newScore}</span>`;
            showMessage('Cập nhật điểm thành công!');
        } else {
            showMessage('Lỗi khi cập nhật điểm: ' + data.error, 'error');
        }
    })
    .catch(error => {
        console.error('Error saving score:', error);
        showMessage('Lỗi khi lưu điểm!', 'error');
    });
}

function cancelEdit(studentId, originalScore) {
    const scoreCell = document.getElementById(`score-${studentId}`);
    scoreCell.innerHTML = `<span class="score-display">${originalScore}</span>`;
}

function viewStudent(id) {
    alert(`Xem chi tiết học sinh ID: ${id}`);
}

function showEmptyState() {
    const tbody = document.getElementById('studentsTableBody');
    if (!tbody) return;

    tbody.innerHTML = `
        <tr>
            <td colspan="5">
                <div class="empty-state">
                    <div class="empty-state-icon">📚</div>
                    <p class="empty-state-text">Vui lòng chọn lớp để xem danh sách học sinh</p>
                </div>
            </td>
        </tr>
    `;
}

function showErrorState() {
    const tbody = document.getElementById('studentsTableBody');
    if (!tbody) return;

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
}

function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}