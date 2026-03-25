<?php
// view_marks.php
require_once 'config.php';
requireRole('admin');

// Get filter values
$selected_class = isset($_POST['class']) ? sanitize($_POST['class']) : '';
$selected_section = isset($_POST['section']) ? sanitize($_POST['section']) : '';
$selected_subject = isset($_POST['subject']) ? sanitize($_POST['subject']) : '';

// Get all subjects
$subjects = $conn->query("SELECT * FROM subjects ORDER BY subject_name");

// Get marks records
$marks_records = [];
if ($selected_class && $selected_section && $selected_subject) {
    $query = "SELECT s.roll_number, u.full_name, m.exam_type, m.marks_obtained, m.total_marks, m.exam_date, sub.subject_name
              FROM students s 
              JOIN users u ON s.user_id = u.id 
              LEFT JOIN marks m ON s.id = m.student_id AND m.subject_id = '$selected_subject'
              LEFT JOIN subjects sub ON m.subject_id = sub.id
              WHERE s.class = '$selected_class' AND s.section = '$selected_section' 
              ORDER BY s.roll_number, m.exam_date DESC";
    $result = $conn->query($query);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $marks_records[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Marks - SMS</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                <li><a href="view_marks.php" class="active"><i class="fas fa-chart-bar"></i> View Marks</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-chart-bar"></i> View Marks</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <!-- Filter Form -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-filter"></i> Filter Marks</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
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
                                    <label>Subject</label>
                                    <select name="subject" class="form-control" required>
                                        <option value="">Select Subject</option>
                                        <?php while ($subject = $subjects->fetch_assoc()): ?>
                                        <option value="<?php echo $subject['id']; ?>" <?php echo $selected_subject == $subject['id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($subject['subject_name']); ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                                        <i class="fas fa-search"></i> View Marks
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Marks Records -->
                <?php if (!empty($marks_records)): ?>
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> Marks - Class <?php echo $selected_class; ?> <?php echo $selected_section; ?></h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Roll Number</th>
                                        <th>Student Name</th>
                                        <th>Subject</th>
                                        <th>Exam Type</th>
                                        <th>Marks Obtained</th>
                                        <th>Total Marks</th>
                                        <th>Percentage</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($marks_records as $record): ?>
                                    <?php if ($record['exam_type']): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($record['roll_number']); ?></td>
                                        <td><?php echo htmlspecialchars($record['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($record['subject_name']); ?></td>
                                        <td><?php echo htmlspecialchars($record['exam_type']); ?></td>
                                        <td><?php echo htmlspecialchars($record['marks_obtained']); ?></td>
                                        <td><?php echo htmlspecialchars($record['total_marks']); ?></td>
                                        <td>
                                            <?php 
                                            $percentage = round(($record['marks_obtained'] / $record['total_marks']) * 100, 2);
                                            $badge_class = $percentage >= 75 ? 'badge-success' : ($percentage >= 40 ? 'badge-warning' : 'badge-danger');
                                            ?>
                                            <span class="badge <?php echo $badge_class; ?>">
                                                <?php echo $percentage; ?>%
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($record['exam_date'])); ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>