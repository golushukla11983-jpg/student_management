<?php
// my_attendance.php - Student's attendance page
require_once 'config.php';
requireRole('student');

$user_id = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM students WHERE user_id = $user_id")->fetch_assoc();

// Get attendance records
$attendance = $conn->query("SELECT * FROM attendance WHERE student_id = {$student['id']} ORDER BY date DESC LIMIT 30");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Attendance - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Student</h3>
                <p><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="student_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="my_attendance.php" class="active"><i class="fas fa-calendar-check"></i> My Attendance</a></li>
                <li><a href="my_marks.php"><i class="fas fa-chart-line"></i> My Marks</a></li>
                <li><a href="my_subjects.php"><i class="fas fa-book"></i> My Subjects</a></li>
                <li><a href="timetable.php"><i class="fas fa-calendar-alt"></i> Timetable</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-calendar-check"></i> My Attendance</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> Attendance Records (Last 30 Days)</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Day</th>
                                        <th>Status</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($attendance && $attendance->num_rows > 0): ?>
                                        <?php while ($record = $attendance->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo date('d M Y', strtotime($record['date'])); ?></td>
                                            <td><?php echo date('l', strtotime($record['date'])); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $record['status'] == 'present' ? 'success' : ($record['status'] == 'late' ? 'warning' : 'danger'); ?>">
                                                    <?php echo ucfirst($record['status']); ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($record['remarks'] ?? '-'); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" style="text-align: center;">No attendance records found</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

<?php
// ============================================
// my_marks.php - Student's marks page
?>
<?php
require_once 'config.php';
requireRole('student');

$user_id = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM students WHERE user_id = $user_id")->fetch_assoc();

// Get marks
$marks = $conn->query("SELECT m.*, s.subject_name, s.subject_code 
                       FROM marks m 
                       JOIN subjects s ON m.subject_id = s.id 
                       WHERE m.student_id = {$student['id']} 
                       ORDER BY m.exam_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Marks - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Student</h3>
                <p><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="student_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="my_attendance.php"><i class="fas fa-calendar-check"></i> My Attendance</a></li>
                <li><a href="my_marks.php" class="active"><i class="fas fa-chart-line"></i> My Marks</a></li>
                <li><a href="my_subjects.php"><i class="fas fa-book"></i> My Subjects</a></li>
                <li><a href="timetable.php"><i class="fas fa-calendar-alt"></i> Timetable</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-chart-line"></i> My Marks</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> All Marks</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Subject Code</th>
                                        <th>Exam Type</th>
                                        <th>Marks Obtained</th>
                                        <th>Total Marks</th>
                                        <th>Percentage</th>
                                        <th>Grade</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($marks && $marks->num_rows > 0): ?>
                                        <?php while ($mark = $marks->fetch_assoc()): 
                                            $percentage = round(($mark['marks_obtained'] / $mark['total_marks']) * 100, 2);
                                            $grade = $percentage >= 90 ? 'A+' : ($percentage >= 80 ? 'A' : ($percentage >= 70 ? 'B+' : ($percentage >= 60 ? 'B' : ($percentage >= 50 ? 'C' : 'F'))));
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($mark['subject_name']); ?></td>
                                            <td><?php echo htmlspecialchars($mark['subject_code']); ?></td>
                                            <td><?php echo htmlspecialchars($mark['exam_type']); ?></td>
                                            <td><?php echo htmlspecialchars($mark['marks_obtained']); ?></td>
                                            <td><?php echo htmlspecialchars($mark['total_marks']); ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $percentage >= 75 ? 'success' : ($percentage >= 40 ? 'warning' : 'danger'); ?>">
                                                    <?php echo $percentage; ?>%
                                                </span>
                                            </td>
                                            <td><strong><?php echo $grade; ?></strong></td>
                                            <td><?php echo date('d M Y', strtotime($mark['exam_date'])); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" style="text-align: center;">No marks available yet</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>