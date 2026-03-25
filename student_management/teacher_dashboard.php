<?php
// teacher_dashboard.php
require_once 'config.php';
requireRole('teacher');

$user_id = $_SESSION['user_id'];

// Get teacher info with error handling
$teacher_query = $conn->query("SELECT * FROM teachers WHERE user_id = $user_id");
if (!$teacher_query || $teacher_query->num_rows == 0) {
    die("Error: Teacher record not found. Please contact administrator.");
}
$teacher = $teacher_query->fetch_assoc();

// Get statistics
$students_query = $conn->query("SELECT COUNT(*) as count FROM students");
$total_students = $students_query ? $students_query->fetch_assoc()['count'] : 0;

$today = date('Y-m-d');
$attendance_query = $conn->query("SELECT COUNT(DISTINCT student_id) as count FROM attendance WHERE date='$today' AND marked_by=$user_id");
$attendance_marked = $attendance_query ? $attendance_query->fetch_assoc()['count'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Teacher</h3>
                <p><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="teacher_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="mark_attendance.php"><i class="fas fa-calendar-check"></i> Mark Attendance</a></li>
                <li><a href="upload_marks.php"><i class="fas fa-upload"></i> Upload Marks</a></li>
                <li><a href="view_students.php"><i class="fas fa-users"></i> View Students</a></li>
                <li><a href="my_schedule.php"><i class="fas fa-calendar-alt"></i> My Schedule</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-home"></i> Teacher Dashboard</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <div class="alert alert-success">
                    <strong>Welcome back, <?php echo htmlspecialchars($_SESSION['full_name']); ?>!</strong><br>
                    Subject: <?php echo htmlspecialchars($teacher['subject']); ?> | Employee ID: <?php echo htmlspecialchars($teacher['employee_id']); ?>
                </div>

                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon blue">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $total_students; ?></h3>
                            <p>Total Students</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon green">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $attendance_marked; ?></h3>
                            <p>Attendance Marked Today</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon orange">
                            <i class="fas fa-book"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo htmlspecialchars($teacher['subject']); ?></h3>
                            <p>Your Subject</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon red">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo date('d M'); ?></h3>
                            <p>Today's Date</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                    </div>
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                            <a href="mark_attendance.php" class="btn btn-primary" style="text-align: center;">
                                <i class="fas fa-calendar-check"></i> Mark Attendance
                            </a>
                            <a href="upload_marks.php" class="btn btn-success" style="text-align: center;">
                                <i class="fas fa-upload"></i> Upload Marks
                            </a>
                            <a href="view_students.php" class="btn btn-secondary" style="text-align: center;">
                                <i class="fas fa-users"></i> View Students
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Today's Classes -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-clock"></i> Today's Schedule</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Subject</th>
                                        <th>Room</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>09:00 - 10:00</td>
                                        <td>10</td>
                                        <td>A</td>
                                        <td><?php echo htmlspecialchars($teacher['subject']); ?></td>
                                        <td>Room 101</td>
                                    </tr>
                                    <tr>
                                        <td>11:00 - 12:00</td>
                                        <td>10</td>
                                        <td>B</td>
                                        <td><?php echo htmlspecialchars($teacher['subject']); ?></td>
                                        <td>Room 102</td>
                                    </tr>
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