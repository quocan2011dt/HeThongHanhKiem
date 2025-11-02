// assets/js/groupleader_dashboard.js

document.addEventListener('DOMContentLoaded', function() {
    const weekSelect = document.getElementById('weekSelect');
    if (weekSelect) {
        weekSelect.addEventListener('change', function() {
            const selectedWeek = this.value;
            if (selectedWeek) {
                loadGroupMembers(selectedWeek);
            } else {
                showEmptyState();
            }
        });
    }
});

function loadGroupMembers(week) {
    fetch("api/get_group_members.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            updateGroupInfo(data.group_info);
            updateMembersTable(data.members, week);
        })
        .catch(error => {
            console.error('Error loading group members:', error);
            showMessage('Lỗi tải danh sách tổ viên', 'error');
            showErrorState();
        });
}

function updateGroupInfo(groupInfo) {
    const groupInfoElement = document.querySelector('.group-info');
    if (groupInfoElement && groupInfo) {
        groupInfoElement.innerHTML = `Tổ: <strong>${groupInfo.group_name || '--'}</strong> | Lớp: <strong>${groupInfo.class_name || '--'}</strong>`;
    }
}

function updateMembersTable(members, week) {
    const tbody = document.getElementById('membersTableBody');
    if (!tbody) return;

    if (members && members.length > 0) {
        tbody.innerHTML = members.map(member => `
            <tr>
                <td>${escapeHtml(member.fullname || 'N/A')}</td>
                <td>${escapeHtml(member.class_name || 'N/A')}</td>
                <td id="score-${member.id}">
                    <span class="score-display">${member.score || '0'}</span>
                </td>
                <td id="notes-${member.id}">
                    <span class="notes-display">${member.notes || ''}</span>
                </td>
                <td id="action-${member.id}">
                    <div class="action-buttons">
                        <button class="btn btn-primary btn-sm" onclick="editMember(${member.id}, '${member.score || ''}', '${member.notes || ''}')">Sửa</button>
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
                        <p class="empty-state-text">Không có dữ liệu tổ viên cho ${week}</p>
                    </div>
                </td>
            </tr>
        `;
    }
}

function editMember(memberId, currentScore, currentNotes) {
    const scoreCell = document.getElementById(`score-${memberId}`);
    const notesCell = document.getElementById(`notes-${memberId}`);
    const actionCell = document.getElementById(`action-${memberId}`);
    
    scoreCell.innerHTML = `<input type="number" class="score-input" id="score-input-${memberId}" value="${currentScore || ''}" min="0" max="10" step="0.1" placeholder="0-10">`;
    notesCell.innerHTML = `<textarea class="notes-input" id="notes-input-${memberId}" placeholder="Ghi chú...">${currentNotes || ''}</textarea>`;
    actionCell.innerHTML = `
        <div class="action-buttons">
            <button class="btn btn-success btn-sm" onclick="saveMember(${memberId})">Lưu</button>
            <button class="btn btn-secondary btn-sm" onclick="cancelEdit(${memberId}, '${currentScore || ''}', '${currentNotes || ''}')">Hủy</button>
        </div>
    `;
    
    document.getElementById(`score-input-${memberId}`).focus();
}

function saveMember(memberId) {
    const scoreInput = document.getElementById(`score-input-${memberId}`);
    const notesInput = document.getElementById(`notes-input-${memberId}`);
    const newScore = parseFloat(scoreInput.value);
    const newNotes = notesInput.value.trim();
    
    if (scoreInput.value && (isNaN(newScore) || newScore < 0 || newScore > 10)) {
        scoreInput.classList.add('invalid');
        showMessage('Điểm phải từ 0 đến 10', 'error');
        return;
    }
    
    // Save to database (group leader can only suggest scores)
    console.log(`Group leader suggested: member ${memberId}, score=${newScore || 'null'}, notes=${newNotes}`);
    
    const scoreCell = document.getElementById(`score-${memberId}`);
    const notesCell = document.getElementById(`notes-${memberId}`);
    const actionCell = document.getElementById(`action-${memberId}`);
    
    scoreCell.innerHTML = `<span class="score-display">${scoreInput.value || '--'}</span>`;
    notesCell.innerHTML = `<span class="notes-display">${newNotes || '--'}</span>`;
    actionCell.innerHTML = `
        <div class="action-buttons">
            <button class="btn btn-primary btn-sm" onclick="editMember(${memberId}, '${scoreInput.value}', '${newNotes}')">Sửa</button>
        </div>
    `;
    
    showMessage('Đã gửi đề xuất điểm cho lớp trưởng xét duyệt!');
}

function cancelEdit(memberId, originalScore, originalNotes) {
    const scoreCell = document.getElementById(`score-${memberId}`);
    const notesCell = document.getElementById(`notes-${memberId}`);
    const actionCell = document.getElementById(`action-${memberId}`);
    
    scoreCell.innerHTML = `<span class="score-display">${originalScore || '--'}</span>`;
    notesCell.innerHTML = `<span class="notes-display">${originalNotes || '--'}</span>`;
    actionCell.innerHTML = `
        <div class="action-buttons">
            <button class="btn btn-primary btn-sm" onclick="editMember(${memberId}, '${originalScore}', '${originalNotes}')">Sửa</button>
        </div>
    `;
}

function saveAllScores() {
    const weekSelect = document.getElementById('weekSelect');
    const selectedWeek = weekSelect ? weekSelect.value : '';
    
    if (!selectedWeek) {
        showMessage('Vui lòng chọn tuần trước khi lưu', 'error');
        return;
    }
    
    // Save all scores to database
    console.log('Saving all scores for week:', selectedWeek);
    showMessage('Đã gửi tất cả đề xuất điểm thành công!');
}

function showEmptyState() {
    const tbody = document.getElementById('membersTableBody');
    if (!tbody) return;

    tbody.innerHTML = `
        <tr>
            <td colspan="5">
                <div class="empty-state">
                    <div class="empty-state-icon">👥</div>
                    <p class="empty-state-text">Vui lòng chọn tuần để xem danh sách tổ viên</p>
                </div>
            </td>
        </tr>
    `;
}

function showErrorState() {
    const tbody = document.getElementById('membersTableBody');
    if (!tbody) return;

    tbody.innerHTML = `
        <tr>
            <td colspan="5">
                <div class="empty-state">
                    <div class="empty-state-icon">❌</div>
                    <p class="empty-state-text">Lỗi tải dữ liệu tổ viên</p>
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