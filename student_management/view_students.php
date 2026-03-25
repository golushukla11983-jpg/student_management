<?php
// view_students.php
require_once 'config.php';
requireRole('teacher');

// Get filter values
$selected_class = isset($_POST['class']) ? sanitize($_POST['class']) : '';
$selected_section = isset($_POST['section']) ? sanitize($_POST['section']) : '';

// Get students
$students = [];
if ($selected_class && $selected_section) {
    $query = "SELECT s.*, u.full_name, u.email
              FROM students s 
              JOIN users u ON s.user_id = u.id 
              WHERE s.class = '$selected_class' AND s.section = '$selected_section' 
              ORDER BY s.roll_number";
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }
} else {
    // Show all students if no filter
    $query = "SELECT s.*, u.full_name, u.email
              FROM students s 
              JOIN users u ON s.user_id = u.id 
              ORDER BY s.class, s.section, s.roll_number";
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students - SMS</title>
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
                <li><a href="view_students.php" class="active"><i class="fas fa-users"></i> View Students</a></li>
                <li><a href="my_schedule.php"><i class="fas fa-calendar-alt"></i> My Schedule</a></li>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-users"></i> View Students</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <!-- Filter Form -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-filter"></i> Filter Students</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                                <div class="form-group">
                                    <label>Class</label>
                                    <select name="class" class="form-control">
                                        <option value="">All Classes</option>
                                        <option value="10" <?php echo $selected_class == '10' ? 'selected' : ''; ?>>Class 10</option>
                                        <option value="9" <?php echo $selected_class == '9' ? 'selected' : ''; ?>>Class 9</option>
                                        <option value="8" <?php echo $selected_class == '8' ? 'selected' : ''; ?>>Class 8</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Section</label>
                                    <select name="section" class="form-control">
                                        <option value="">All Sections</option>
                                        <option value="A" <?php echo $selected_section == 'A' ? 'selected' : ''; ?>>Section A</option>
                                        <option value="B" <?php echo $selected_section == 'B' ? 'selected' : ''; ?>>Section B</option>
                                        <option value="C" <?php echo $selected_section == 'C' ? 'selected' : ''; ?>>Section C</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                                        <i class="fas fa-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Students List -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> Students List (<?php echo count($students); ?> students)</h3>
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
                                        <th>Phone</th>
                                        <th>Date of Birth</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($students)): ?>
                                        <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($student['roll_number']); ?></td>
                                            <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($student['class']); ?></td>
                                            <td><?php echo htmlspecialchars($student['section']); ?></td>
                                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                                            <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                            <td><?php echo $student['date_of_birth'] ? date('d M Y', strtotime($student['date_of_birth'])) : '-'; ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" style="text-align: center;">No students found</td>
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