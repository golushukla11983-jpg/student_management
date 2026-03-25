<?php
// my_subjects.php
require_once 'config.php';
requireRole('student');

$user_id = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM students WHERE user_id = $user_id")->fetch_assoc();

// Get subjects for student's class
$subjects = $conn->query("SELECT * FROM subjects WHERE class = '{$student['class']}' ORDER BY subject_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Subjects - SMS</title>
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
                <li><a href="my_marks.php"><i class="fas fa-chart-line"></i> My Marks</a></li>
                <li><a href="my_subjects.php" class="active"><i class="fas fa-book"></i> My Subjects</a></li>
                <li><a href="timetable.php"><i class="fas fa-calendar-alt"></i> Timetable</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-book"></i> My Subjects</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> Subjects for Class <?php echo $student['class']; ?></h3>
                    </div>
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                            <?php if ($subjects && $subjects->num_rows > 0): ?>
                                <?php while ($subject = $subjects->fetch_assoc()): ?>
                                <div style="border: 1px solid var(--border); border-radius: 8px; padding: 20px; background: white;">
                                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                        <div style="width: 50px; height: 50px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                                            <i class="fas fa-book"></i>
                                        </div>
                                        <div>
                                            <h4 style="margin: 0; color: var(--dark);"><?php echo htmlspecialchars($subject['subject_name']); ?></h4>
                                            <p style="margin: 5px 0 0 0; color: var(--gray); font-size: 14px;"><?php echo htmlspecialchars($subject['subject_code']); ?></p>
                                        </div>
                                    </div>
                                    <div style="padding-top: 15px; border-top: 1px solid var(--border);">
                                        <p style="margin: 0; color: var(--gray); font-size: 14px;">
                                            <i class="fas fa-graduation-cap"></i> Class <?php echo htmlspecialchars($subject['class']); ?>
                                        </p>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <p>No subjects found for your class.</p>
                            <?php endif; ?>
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
// timetable.php
?>
<?php
require_once 'config.php';
requireRole('student');

$user_id = $_SESSION['user_id'];
$student = $conn->query("SELECT * FROM students WHERE user_id = $user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timetable - SMS</title>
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
                <li><a href="my_marks.php"><i class="fas fa-chart-line"></i> My Marks</a></li>
                <li><a href="my_subjects.php"><i class="fas fa-book"></i> My Subjects</a></li>
                <li><a href="timetable.php" class="active"><i class="fas fa-calendar-alt"></i> Timetable</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-calendar-alt"></i> My Timetable</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-calendar-week"></i> Weekly Timetable - Class <?php echo $student['class']; ?>-<?php echo $student['section']; ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Monday</th>
                                        <th>Tuesday</th>
                                        <th>Wednesday</th>
                                        <th>Thursday</th>
                                        <th>Friday</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>09:00 - 10:00</strong></td>
                                        <td>Mathematics</td>
                                        <td>English</td>
                                        <td>Science</td>
                                        <td>Mathematics</td>
                                        <td>English</td>
                                    </tr>
                                    <tr>
                                        <td><strong>10:00 - 11:00</strong></td>
                                        <td>Science</td>
                                        <td>Mathematics</td>
                                        <td>English</td>
                                        <td>Science</td>
                                        <td>Mathematics</td>
                                    </tr>
                                    <tr>
                                        <td><strong>11:00 - 11:30</strong></td>
                                        <td colspan="5" style="text-align: center; background: var(--light);"><strong>BREAK</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>11:30 - 12:30</strong></td>
                                        <td>English</td>
                                        <td>Science</td>
                                        <td>Mathematics</td>
                                        <td>English</td>
                                        <td>Science</td>
                                    </tr>
                                    <tr>
                                        <td><strong>12:30 - 01:30</strong></td>
                                        <td>History</td>
                                        <td>Geography</td>
                                        <td>Physical Ed.</td>
                                        <td>Computer</td>
                                        <td>Art</td>
                                    </tr>
                                    <tr>
                                        <td><strong>01:30 - 02:00</strong></td>
                                        <td colspan="5" style="text-align: center; background: var(--light);"><strong>LUNCH</strong></td>
                                    </tr>
                                    <tr>
                                        <td><strong>02:00 - 03:00</strong></td>
                                        <td>Library</td>
                                        <td>Sports</td>
                                        <td>Music</td>
                                        <td>Lab</td>
                                        <td>Activity</td>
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