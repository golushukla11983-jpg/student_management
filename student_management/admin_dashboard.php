<?php
// admin_dashboard.php
require_once 'config.php';
requireRole('admin');

// Get Statistics with error handling
$students_query = $conn->query("SELECT COUNT(*) as count FROM students");
$total_students = $students_query ? $students_query->fetch_assoc()['count'] : 0;

$teachers_query = $conn->query("SELECT COUNT(*) as count FROM teachers");
$total_teachers = $teachers_query ? $teachers_query->fetch_assoc()['count'] : 0;

$subjects_query = $conn->query("SELECT COUNT(*) as count FROM subjects");
$total_subjects = $subjects_query ? $subjects_query->fetch_assoc()['count'] : 0;

// Get today's attendance
$today = date('Y-m-d');
$present_query = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date='$today' AND status='present'");
$present_today = $present_query ? $present_query->fetch_assoc()['count'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Admin</h3>
                <p><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="manage_students.php"><i class="fas fa-user-graduate"></i> Manage Students</a></li>
                <li><a href="manage_teachers.php"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a></li>
                <li><a href="manage_subjects.php"><i class="fas fa-book"></i> Manage Subjects</a></li>
                <li><a href="view_attendance.php"><i class="fas fa-calendar-check"></i> View Attendance</a></li>
                <li><a href="view_marks.php"><i class="fas fa-chart-bar"></i> View Marks</a></li>
                <li><a href="reports.php"><i class="fas fa-file-alt"></i> Reports</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-home"></i> Admin Dashboard</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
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
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $total_teachers; ?></h3>
                            <p>Total Teachers</p>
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
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-info">
                            <h3><?php echo $present_today; ?></h3>
                            <p>Present Today</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-clock"></i> Recent Students</h3>
                        <a href="manage_students.php" class="btn btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Roll Number</th>
                                        <th>Name</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $students = $conn->query("SELECT s.roll_number, u.full_name, s.class, s.section, u.email 
                                                              FROM students s 
                                                              JOIN users u ON s.user_id = u.id 
                                                              ORDER BY s.id DESC LIMIT 5");
                                    if ($students && $students->num_rows > 0):
                                        while ($student = $students->fetch_assoc()):
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                        <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['class']); ?></td>
                                        <td><?php echo htmlspecialchars($student['section']); ?></td>
                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center;">No students found</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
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
                            <a href="manage_students.php" class="btn btn-primary" style="text-align: center;">
                                <i class="fas fa-plus"></i> Add Student
                            </a>
                            <a href="manage_teachers.php" class="btn btn-success" style="text-align: center;">
                                <i class="fas fa-plus"></i> Add Teacher
                            </a>
                            <a href="manage_subjects.php" class="btn btn-secondary" style="text-align: center;">
                                <i class="fas fa-plus"></i> Add Subject
                            </a>
                            <a href="reports.php" class="btn btn-primary" style="text-align: center;">
                                <i class="fas fa-download"></i> Generate Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>