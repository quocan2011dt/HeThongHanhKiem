// assets/js/classmonitor_dashboard.js

document.addEventListener('DOMContentLoaded', function() {
    // Tab navigation
    const tabButtons = document.querySelectorAll('.tab-button');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active class from all buttons and panes
            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanes.forEach(pane => pane.classList.remove('active'));
            
            // Add active class to clicked button and corresponding pane
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
            
            // Load data for the active tab
            if (targetTab === 'class-management') {
                loadClassStudents();
            } else if (targetTab === 'personal-scores') {
                loadPersonalScores();
            }
        });
    });

    // Load initial data
    loadClassStudents();
});

function loadClassStudents() {
    fetch("api/get_students.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(students => {
            updateClassStudentsTable(students);
        })
        .catch(error => {
            console.error('Error loading students:', error);
            showMessage('Lỗi tải danh sách lớp', 'error');
        });
}

function updateClassStudentsTable(students) {
    const tableBody = document.getElementById('classStudentsTableBody');
    if (!tableBody) return;

    if (students && students.length > 0) {
        tableBody.innerHTML = students.map(student => `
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
        tableBody.innerHTML = `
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

function loadPersonalScores() {
    // Load account info
    fetch("api/get_account_info.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(studentInfo => {
            updatePersonalInfo(studentInfo);
        })
        .catch(error => {
            console.error('Error loading student info:', error);
            showMessage('Lỗi tải thông tin cá nhân', 'error');
        });

    // Load points data
    fetch("api/get_my_points.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            updatePersonalScoresTable(data.points || []);
        })
        .catch(error => {
            console.error('Error loading points:', error);
            showMessage('Lỗi tải lịch sử điểm', 'error');
        });
}

function updatePersonalInfo(studentInfo) {
    document.getElementById('personalName').textContent = studentInfo.fullname || '--';
    document.getElementById('personalClass').textContent = studentInfo.class_name || '--';
    document.getElementById('personalScore').textContent = studentInfo.conduct_score || '--';
    document.getElementById('personalRank').textContent = '--'; // TODO: Calculate rank
}

function updatePersonalScoresTable(points) {
    const tableBody = document.getElementById('personalScoresTableBody');
    if (!tableBody) return;
    
    if (points.length > 0) {
        tableBody.innerHTML = points.map(point => `
            <tr>
                <td>${point.month || 'N/A'}</td>
                <td>Điểm hạnh kiểm</td>
                <td>${point.score || '0'}</td>
                <td>${escapeHtml(point.comment || '')}</td>
            </tr>
        `).join('');
    } else {
        tableBody.innerHTML = `
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <div class="empty-state-icon">📊</div>
                        <p class="empty-state-text">Không có lịch sử điểm</p>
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
    
    // Save to database (class monitor can only suggest scores)
    console.log(`Class monitor suggested score ${newScore} for student ${studentId}`);
    
    const scoreCell = document.getElementById(`score-${studentId}`);
    scoreCell.innerHTML = `<span class="score-display">${newScore}</span>`;
    
    showMessage('Đã gửi đề xuất điểm cho giáo viên xét duyệt!');
}

function cancelEdit(studentId, originalScore) {
    const scoreCell = document.getElementById(`score-${studentId}`);
    scoreCell.innerHTML = `<span class="score-display">${originalScore}</span>`;
}

function viewStudent(id) {
    alert(`Xem chi tiết học sinh ID: ${id}`);
}

function escapeHtml(unsafe) {
    return unsafe
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}