<?php
// upload_marks.php
require_once 'config.php';
requireRole('teacher');

$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_marks'])) {
    $student_id = sanitize($_POST['student_id']);
    $subject_id = sanitize($_POST['subject_id']);
    $exam_type = sanitize($_POST['exam_type']);
    $marks_obtained = sanitize($_POST['marks_obtained']);
    $total_marks = sanitize($_POST['total_marks']);
    $exam_date = sanitize($_POST['exam_date']);
    
    $stmt = $conn->prepare("INSERT INTO marks (student_id, subject_id, exam_type, marks_obtained, total_marks, exam_date, uploaded_by) 
                           VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iisddsi", $student_id, $subject_id, $exam_type, $marks_obtained, $total_marks, $exam_date, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $message = 'Marks uploaded successfully!';
    } else {
        $message = 'Error uploading marks!';
    }
}

// Get all students
$students = $conn->query("SELECT s.id, s.roll_number, u.full_name, s.class, s.section 
                         FROM students s 
                         JOIN users u ON s.user_id = u.id 
                         ORDER BY s.class, s.section, s.roll_number");

// Get all subjects
$subjects = $conn->query("SELECT * FROM subjects ORDER BY subject_name");

// Get recent uploads
$recent_marks = $conn->query("SELECT m.*, s.roll_number, u.full_name, sub.subject_name, sub.subject_code 
                             FROM marks m 
                             JOIN students s ON m.student_id = s.id 
                             JOIN users u ON s.user_id = u.id 
                             JOIN subjects sub ON m.subject_id = sub.id 
                             WHERE m.uploaded_by = {$_SESSION['user_id']} 
                             ORDER BY m.id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Marks - SMS</title>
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
                <li><a href="mark_attendance.php"><i class="fas fa-calendar-check"></i> Mark Attendance</a></li>
                <li><a href="upload_marks.php" class="active"><i class="fas fa-upload"></i> Upload Marks</a></li>
                <li><a href="view_students.php"><i class="fas fa-users"></i> View Students</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-upload"></i> Upload Marks</h1>
                <div class="user-info">
                    <span><?php echo $_SESSION['full_name']; ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <!-- Upload Form -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-plus"></i> Add Marks</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                                <div class="form-group">
                                    <label>Student</label>
                                    <select name="student_id" class="form-control" required>
                                        <option value="">Select Student</option>
                                        <?php while ($student = $students->fetch_assoc()): ?>
                                        <option value="<?php echo $student['id']; ?>">
                                            <?php echo $student['roll_number']; ?> - <?php echo $student['full_name']; ?> 
                                            (Class <?php echo $student['class']; ?>-<?php echo $student['section']; ?>)
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Subject</label>
                                    <select name="subject_id" class="form-control" required>
                                        <option value="">Select Subject</option>
                                        <?php while ($subject = $subjects->fetch_assoc()): ?>
                                        <option value="<?php echo $subject['id']; ?>">
                                            <?php echo $subject['subject_name']; ?> (<?php echo $subject['subject_code']; ?>)
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Exam Type</label>
                                    <select name="exam_type" class="form-control" required>
                                        <option value="">Select Exam Type</option>
                                        <option value="Unit Test 1">Unit Test 1</option>
                                        <option value="Unit Test 2">Unit Test 2</option>
                                        <option value="Mid Term">Mid Term</option>
                                        <option value="Final Exam">Final Exam</option>
                                        <option value="Assignment">Assignment</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Marks Obtained</label>
                                    <input type="number" name="marks_obtained" class="form-control" step="0.01" required>
                                </div>

                                <div class="form-group">
                                    <label>Total Marks</label>
                                    <input type="number" name="total_marks" class="form-control" step="0.01" required>
                                </div>

                                <div class="form-group">
                                    <label>Exam Date</label>
                                    <input type="date" name="exam_date" class="form-control" required>
                                </div>
                            </div>

                            <div style="margin-top: 20px;">
                                <button type="submit" name="upload_marks" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Upload Marks
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Recent Uploads -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-history"></i> Recently Uploaded Marks</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Roll No</th>
                                        <th>Student Name</th>
                                        <th>Subject</th>
                                        <th>Exam Type</th>
                                        <th>Marks</th>
                                        <th>Percentage</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if ($recent_marks->num_rows > 0):
                                        while ($mark = $recent_marks->fetch_assoc()): 
                                            $percentage = round(($mark['marks_obtained'] / $mark['total_marks']) * 100, 2);
                                    ?>
                                    <tr>
                                        <td><?php echo $mark['roll_number']; ?></td>
                                        <td><?php echo $mark['full_name']; ?></td>
                                        <td><?php echo $mark['subject_name']; ?></td>
                                        <td><?php echo $mark['exam_type']; ?></td>
                                        <td><?php echo $mark['marks_obtained']; ?>/<?php echo $mark['total_marks']; ?></td>
                                        <td>
                                            <span class="badge <?php echo $percentage >= 75 ? 'badge-success' : ($percentage >= 40 ? 'badge-warning' : 'badge-danger'); ?>">
                                                <?php echo $percentage; ?>%
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($mark['exam_date'])); ?></td>
                                    </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center;">No marks uploaded yet</td>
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