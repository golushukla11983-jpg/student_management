<?php
// student_dashboard.php
require_once 'config.php';
requireRole('student');

$user_id = $_SESSION['user_id'];

// Get student info with error handling
$student_query = $conn->query("SELECT * FROM students WHERE user_id = $user_id");
if (!$student_query || $student_query->num_rows == 0) {
    die("Error: Student record not found. Please contact administrator.");
}
$student = $student_query->fetch_assoc();

// Get attendance stats with error handling
$total_days_query = $conn->query("SELECT COUNT(DISTINCT date) as count FROM attendance WHERE student_id = {$student['id']}");
$total_days = $total_days_query ? $total_days_query->fetch_assoc()['count'] : 0;

$present_days_query = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE student_id = {$student['id']} AND status='present'");
$present_days = $present_days_query ? $present_days_query->fetch_assoc()['count'] : 0;

$attendance_percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 2) : 0;

// Get total subjects
$subjects_query = $conn->query("SELECT COUNT(*) as count FROM subjects WHERE class='{$student['class']}'");
$total_subjects = $subjects_query ? $subjects_query->fetch_assoc()['count'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Student</h3>
                <p><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="student_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="my_attendance.php"><i class="fas fa-calendar-check"></i> My Attendance</a></li>
                <li><a href="my_marks.php"><i class="fas fa-chart-line"></i> My Marks</a></li>
                <li><a href="my_subjects.php"><i class="fas fa-book"></i> My Subjects</a></li>
                <li><a href="timetable.php"><i class="fas fa-calendar-alt"></i> Timetable</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-home"></i> Student Dashboard</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <div class="alert alert-success">
                    <strong>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</strong><br>
                    Roll Number: <?php echo htmlspecialchars($student['roll_number']); ?> | Class: <?php echo htmlspecialchars($student['class']); ?> - <?php echo htmlspecialchars($student['section']); ?>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $attendance_percentage; ?>%</h3>
                            <p>Attendance</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $present_days; ?></h3>
                            <p>Days Present</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $total_subjects; ?></h3>
                            <p>Total Subjects</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon red">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <div class="stat-info">
                            <h3>--</h3>
                            <p>Rank</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Marks -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-bar"></i> Recent Marks</h3>
                        <a href="my_marks.php" class="btn btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Exam Type</th>
                                        <th>Marks Obtained</th>
                                        <th>Total Marks</th>
                                        <th>Percentage</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $marks_query = $conn->query("SELECT s.subject_name, m.exam_type, m.marks_obtained, m.total_marks, m.exam_date 
                                                          FROM marks m 
                                                          JOIN subjects s ON m.subject_id = s.id 
                                                          WHERE m.student_id = {$student['id']} 
                                                          ORDER BY m.exam_date DESC LIMIT 5");
                                    if ($marks_query && $marks_query->num_rows > 0):
                                        while ($mark = $marks_query->fetch_assoc()):
                                            $percentage = round(($mark['marks_obtained'] / $mark['total_marks']) * 100, 2);
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($mark['subject_name']); ?></td>
                                        <td><?php echo htmlspecialchars($mark['exam_type']); ?></td>
                                        <td><?php echo htmlspecialchars($mark['marks_obtained']); ?></td>
                                        <td><?php echo htmlspecialchars($mark['total_marks']); ?></td>
                                        <td><span class="badge badge-success"><?php echo $percentage; ?>%</span></td>
                                        <td><?php echo date('d M Y', strtotime($mark['exam_date'])); ?></td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center;">No marks available yet</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Attendance Chart -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-calendar-check"></i> Attendance Overview</h3>
                    </div>
                    <div class="card-body">
                        <div style="padding: 20px; text-align: center;">
                            <div style="display: inline-block; position: relative; width: 200px; height: 200px;">
                                <svg viewBox="0 0 200 200" style="transform: rotate(-90deg);">
                                    <circle cx="100" cy="100" r="80" fill="none" stroke="#E5E7EB" stroke-width="20"/>
                                    <circle cx="100" cy="100" r="80" fill="none" stroke="#10B981" stroke-width="20"
                                            stroke-dasharray="<?php echo ($attendance_percentage * 502.4) / 100; ?> 502.4"/>
                                </svg>
                                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                    <h2 style="margin: 0; font-size: 36px; color: #10B981;"><?php echo $attendance_percentage; ?>%</h2>
                                    <p style="margin: 0; color: #6B7280;">Attendance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>