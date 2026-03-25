<?php
// mark_attendance.php
require_once 'config.php';
requireRole('teacher');

$message = '';
$today = date('Y-m-d');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_attendance'])) {
    $class = sanitize($_POST['class']);
    $section = sanitize($_POST['section']);
    $date = sanitize($_POST['date']);
    
    foreach ($_POST['attendance'] as $student_id => $status) {
        // Check if attendance already marked
        $check = $conn->query("SELECT id FROM attendance WHERE student_id = $student_id AND date = '$date'");
        
        if ($check->num_rows > 0) {
            // Update existing
            $stmt = $conn->prepare("UPDATE attendance SET status = ?, marked_by = ? WHERE student_id = ? AND date = ?");
            $stmt->bind_param("siis", $status, $_SESSION['user_id'], $student_id, $date);
        } else {
            // Insert new
            $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status, marked_by) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issi", $student_id, $date, $status, $_SESSION['user_id']);
        }
        $stmt->execute();
    }
    
    $message = 'Attendance marked successfully!';
}

// Get selected class students
$students = [];
$selected_class = isset($_POST['class']) ? $_POST['class'] : '';
$selected_section = isset($_POST['section']) ? $_POST['section'] : '';
$selected_date = isset($_POST['date']) ? $_POST['date'] : $today;

if ($selected_class && $selected_section) {
    $query = "SELECT s.id, s.roll_number, u.full_name, 
              (SELECT status FROM attendance WHERE student_id = s.id AND date = '$selected_date') as attendance_status
              FROM students s 
              JOIN users u ON s.user_id = u.id 
              WHERE s.class = '$selected_class' AND s.section = '$selected_section' 
              ORDER BY s.roll_number";
    $result = $conn->query($query);
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mark Attendance - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="sidebar-header">
                <h3>SMS Teacher</h3>
                <p><?php echo $_SESSION['full_name']; ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="teacher_dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="mark_attendance.php" class="active"><i class="fas fa-calendar-check"></i> Mark Attendance</a></li>
                <li><a href="upload_marks.php"><i class="fas fa-upload"></i> Upload Marks</a></li>
                <li><a href="view_students.php"><i class="fas fa-users"></i> View Students</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-calendar-check"></i> Mark Attendance</h1>
                <div class="user-info">
                    <span><?php echo $_SESSION['full_name']; ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <!-- Filter Form -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-filter"></i> Select Class</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">
                                <div class="form-group">
                                    <label>Class</label>
                                    <select name="class" class="form-control" required>
                                        <option value="">Select Class</option>
                                        <option value="10" <?php echo $selected_class == '10' ? 'selected' : ''; ?>>Class 10</option>
                                        <option value="9" <?php echo $selected_class == '9' ? 'selected' : ''; ?>>Class 9</option>
                                        <option value="8" <?php echo $selected_class == '8' ? 'selected' : ''; ?>>Class 8</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Section</label>
                                    <select name="section" class="form-control" required>
                                        <option value="">Select Section</option>
                                        <option value="A" <?php echo $selected_section == 'A' ? 'selected' : ''; ?>>Section A</option>
                                        <option value="B" <?php echo $selected_section == 'B' ? 'selected' : ''; ?>>Section B</option>
                                        <option value="C" <?php echo $selected_section == 'C' ? 'selected' : ''; ?>>Section C</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="date" class="form-control" value="<?php echo $selected_date; ?>" max="<?php echo $today; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                                        <i class="fas fa-search"></i> Load Students
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Attendance Form -->
                <?php if (!empty($students)): ?>
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-check-square"></i> Mark Attendance - Class <?php echo $selected_class; ?> <?php echo $selected_section; ?></h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="class" value="<?php echo $selected_class; ?>">
                            <input type="hidden" name="section" value="<?php echo $selected_section; ?>">
                            <input type="hidden" name="date" value="<?php echo $selected_date; ?>">
                            
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Roll Number</th>
                                            <th>Student Name</th>
                                            <th>Present</th>
                                            <th>Absent</th>
                                            <th>Late</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?php echo $student['roll_number']; ?></td>
                                            <td><?php echo $student['full_name']; ?></td>
                                            <td>
                                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" 
                                                       value="present" <?php echo $student['attendance_status'] == 'present' ? 'checked' : ''; ?>>
                                            </td>
                                            <td>
                                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" 
                                                       value="absent" <?php echo $student['attendance_status'] == 'absent' ? 'checked' : ''; ?>>
                                            </td>
                                            <td>
                                                <input type="radio" name="attendance[<?php echo $student['id']; ?>]" 
                                                       value="late" <?php echo $student['attendance_status'] == 'late' ? 'checked' : ''; ?>>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div style="margin-top: 20px; text-align: center;">
                                <button type="submit" name="mark_attendance" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Attendance
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>