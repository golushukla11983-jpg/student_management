<?php
// reports.php
require_once 'config.php';
requireRole('admin');

// Get statistics for reports
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_teachers = $conn->query("SELECT COUNT(*) as count FROM teachers")->fetch_assoc()['count'];
$total_subjects = $conn->query("SELECT COUNT(*) as count FROM subjects")->fetch_assoc()['count'];

// Attendance statistics
$today = date('Y-m-d');
$present_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date='$today' AND status='present'")->fetch_assoc()['count'];
$absent_today = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date='$today' AND status='absent'")->fetch_assoc()['count'];

// Class-wise student count
$class_wise = $conn->query("SELECT class, section, COUNT(*) as count FROM students GROUP BY class, section ORDER BY class, section");

// Top performers (based on average marks)
$top_performers = $conn->query("SELECT s.roll_number, u.full_name, s.class, s.section, 
                                AVG((m.marks_obtained/m.total_marks)*100) as avg_percentage
                                FROM students s
                                JOIN users u ON s.user_id = u.id
                                LEFT JOIN marks m ON s.id = m.student_id
                                GROUP BY s.id
                                HAVING avg_percentage IS NOT NULL
                                ORDER BY avg_percentage DESC
                                LIMIT 10");

// Recent attendance trends (last 7 days)
$attendance_trends = $conn->query("SELECT date, 
                                   SUM(CASE WHEN status='present' THEN 1 ELSE 0 END) as present,
                                   SUM(CASE WHEN status='absent' THEN 1 ELSE 0 END) as absent
                                   FROM attendance
                                   WHERE date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                                   GROUP BY date
                                   ORDER BY date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .report-section { margin-bottom: 30px; }
        .print-btn { float: right; }
        @media print {
            .sidebar, .header, .print-btn { display: none; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Admin</h3>
                <p><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="admin_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="manage_students.php"><i class="fas fa-user-graduate"></i> Manage Students</a></li>
                <li><a href="manage_teachers.php"><i class="fas fa-chalkboard-teacher"></i> Manage Teachers</a></li>
                <li><a href="manage_subjects.php"><i class="fas fa-book"></i> Manage Subjects</a></li>
                <li><a href="view_attendance.php"><i class="fas fa-calendar-check"></i> View Attendance</a></li>
                <li><a href="view_marks.php"><i class="fas fa-chart-bar"></i> View Marks</a></li>
                <li><a href="reports.php" class="active"><i class="fas fa-file-alt"></i> Reports</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-file-alt"></i> Reports & Analytics</h1>
                <div class="user-info">
                    <button onclick="window.print()" class="btn btn-primary print-btn">
                        <i class="fas fa-print"></i> Print Report
                    </button>
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <!-- Overall Statistics -->
                <div class="card report-section">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-pie"></i> Overall Statistics</h3>
                    </div>
                    <div class="card-body">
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
                                    <h3><?php echo $present_today; ?>/<?php echo $present_today + $absent_today; ?></h3>
                                    <p>Present Today</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Class-wise Distribution -->
                <div class="card report-section">
                    <div class="card-header">
                        <h3><i class="fas fa-users"></i> Class-wise Student Distribution</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Number of Students</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($class_wise && $class_wise->num_rows > 0): ?>
                                        <?php while ($row = $class_wise->fetch_assoc()): ?>
                                        <tr>
                                            <td>Class <?php echo htmlspecialchars($row['class']); ?></td>
                                            <td>Section <?php echo htmlspecialchars($row['section']); ?></td>
                                            <td><?php echo htmlspecialchars($row['count']); ?></td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" style="text-align: center;">No data available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Top Performers -->
                <div class="card report-section">
                    <div class="card-header">
                        <h3><i class="fas fa-trophy"></i> Top 10 Performers</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Rank</th>
                                        <th>Roll Number</th>
                                        <th>Student Name</th>
                                        <th>Class</th>
                                        <th>Average Percentage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($top_performers && $top_performers->num_rows > 0):
                                        $rank = 1;
                                        while ($student = $top_performers->fetch_assoc()): 
                                    ?>
                                    <tr>
                                        <td>
                                            <?php if ($rank <= 3): ?>
                                                <i class="fas fa-medal" style="color: <?php echo $rank == 1 ? '#FFD700' : ($rank == 2 ? '#C0C0C0' : '#CD7F32'); ?>"></i>
                                            <?php endif; ?>
                                            <?php echo $rank++; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                        <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                        <td>Class <?php echo htmlspecialchars($student['class']); ?>-<?php echo htmlspecialchars($student['section']); ?></td>
                                        <td>
                                            <span class="badge badge-success">
                                                <?php echo number_format($student['avg_percentage'], 2); ?>%
                                            </span>
                                        </td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center;">No marks data available</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Attendance Trends -->
                <div class="card report-section">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-line"></i> Attendance Trends (Last 7 Days)</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Present</th>
                                        <th>Absent</th>
                                        <th>Attendance Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($attendance_trends && $attendance_trends->num_rows > 0): ?>
                                        <?php while ($trend = $attendance_trends->fetch_assoc()): 
                                            $total = $trend['present'] + $trend['absent'];
                                            $rate = $total > 0 ? round(($trend['present'] / $total) * 100, 2) : 0;
                                        ?>
                                        <tr>
                                            <td><?php echo date('d M Y', strtotime($trend['date'])); ?></td>
                                            <td><span class="badge badge-success"><?php echo $trend['present']; ?></span></td>
                                            <td><span class="badge badge-danger"><?php echo $trend['absent']; ?></span></td>
                                            <td>
                                                <span class="badge <?php echo $rate >= 80 ? 'badge-success' : ($rate >= 60 ? 'badge-warning' : 'badge-danger'); ?>">
                                                    <?php echo $rate; ?>%
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" style="text-align: center;">No attendance data available</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Quick Export Options -->
                <div class="card report-section">
                    <div class="card-header">
                        <h3><i class="fas fa-download"></i> Export Options</h3>
                    </div>
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print"></i> Print Full Report
                            </button>
                            <button onclick="alert('Export feature coming soon!')" class="btn btn-success">
                                <i class="fas fa-file-excel"></i> Export to Excel
                            </button>
                            <button onclick="alert('Export feature coming soon!')" class="btn btn-danger">
                                <i class="fas fa-file-pdf"></i> Export to PDF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>