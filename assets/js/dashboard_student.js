// assets/js/student_dashboard.js

document.addEventListener('DOMContentLoaded', function() {
    loadStudentScores();
});

function loadStudentScores() {
    // Load student info
    fetch("api/get_account_info.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(studentInfo => {
            updateStudentInfo(studentInfo);
        })
        .catch(error => {
            console.error('Error loading student info:', error);
            showMessage('Lỗi tải thông tin học sinh', 'error');
        });

    // Load points data
    fetch("api/get_my_points.php")
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            updateScores(data.points || []);
        })
        .catch(error => {
            console.error('Error loading points:', error);
            showMessage('Lỗi tải điểm số', 'error');
        });
}

function updateStudentInfo(studentInfo) {
    document.getElementById('studentName').textContent = studentInfo.fullname || '--';
    document.getElementById('studentClass').textContent = studentInfo.class_name || '--';
    document.getElementById('studentGroup').textContent = studentInfo.student_code || '--';
    document.getElementById('classRank').textContent = '--'; // TODO: Calculate rank
}

function updateScores(points) {
    if (points.length > 0) {
        const currentMonth = 'Tháng ' + (new Date().getMonth() + 1);
        const currentMonthData = points.find(p => p.month === currentMonth);
        
        // Monthly score
        if (currentMonthData) {
            document.getElementById('monthlyScore').textContent = currentMonthData.score || '--';
            document.getElementById('currentMonth').textContent = currentMonth;
            document.getElementById('monthlyAverage').textContent = currentMonthData.score || '--';
        } else {
            document.getElementById('monthlyScore').textContent = '--';
            document.getElementById('currentMonth').textContent = currentMonth;
            document.getElementById('monthlyAverage').textContent = '--';
        }

        // Cumulative score
        const totalScore = points.reduce((sum, p) => sum + parseFloat(p.score || 0), 0);
        const cumulativeAvg = points.length > 0 ? (totalScore / points.length).toFixed(1) : '--';
        document.getElementById('cumulativeScore').textContent = cumulativeAvg;
        document.getElementById('yearToDate').textContent = 'Từ đầu năm';
        document.getElementById('overallAverage').textContent = cumulativeAvg;

        // Weekly score (not available in current data)
        document.getElementById('weeklyScore').textContent = '--';
        document.getElementById('currentWeek').textContent = '--';
        document.getElementById('weeklyAverage').textContent = '--';
    } else {
        // No data available
        resetScoreDisplays();
    }
}

function resetScoreDisplays() {
    const elements = [
        'weeklyScore', 'currentWeek', 'weeklyAverage',
        'monthlyScore', 'currentMonth', 'monthlyAverage',
        'cumulativeScore', 'yearToDate', 'overallAverage'
    ];
    
    elements.forEach(id => {
        document.getElementById(id).textContent = '--';
    });
}