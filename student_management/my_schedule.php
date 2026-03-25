<?php
// my_schedule.php - Teacher's schedule page
require_once 'config.php';
requireRole('teacher');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Teacher</h3>
                <p><?php echo htmlspecialchars($_SESSION['full_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="teacher_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="mark_attendance.php"><i class="fas fa-calendar-check"></i> Mark Attendance</a></li>
                <li><a href="upload_marks.php"><i class="fas fa-upload"></i> Upload Marks</a></li>
                <li><a href="view_students.php"><i class="fas fa-users"></i> View Students</a></li>
                <li><a href="my_schedule.php" class="active"><i class="fas fa-calendar-alt"></i> My Schedule</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-calendar-alt"></i> My Schedule</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-calendar-week"></i> Weekly Schedule</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Time</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Subject</th>
                                        <th>Room</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Monday</td>
                                        <td>09:00 - 10:00</td>
                                        <td>10</td>
                                        <td>A</td>
                                        <td>Mathematics</td>
                                        <td>Room 101</td>
                                    </tr>
                                    <tr>
                                        <td>Monday</td>
                                        <td>11:00 - 12:00</td>
                                        <td>10</td>
                                        <td>B</td>
                                        <td>Mathematics</td>
                                        <td>Room 102</td>
                                    </tr>
                                    <tr>
                                        <td>Tuesday</td>
                                        <td>10:00 - 11:00</td>
                                        <td>9</td>
                                        <td>A</td>
                                        <td>Mathematics</td>
                                        <td>Room 101</td>
                                    </tr>
                                    <tr>
                                        <td>Wednesday</td>
                                        <td>09:00 - 10:00</td>
                                        <td>10</td>
                                        <td>C</td>
                                        <td>Mathematics</td>
                                        <td>Room 103</td>
                                    </tr>
                                    <tr>
                                        <td>Thursday</td>
                                        <td>11:00 - 12:00</td>
                                        <td>8</td>
                                        <td>A</td>
                                        <td>Mathematics</td>
                                        <td>Room 101</td>
                                    </tr>
                                    <tr>
                                        <td>Friday</td>
                                        <td>10:00 - 11:00</td>
                                        <td>10</td>
                                        <td>A</td>
                                        <td>Mathematics</td>
                                        <td>Room 101</td>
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