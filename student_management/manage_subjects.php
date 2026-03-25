<?php
// manage_subjects.php
require_once 'config.php';
requireRole('admin');

$message = '';

// Handle Add Subject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_subject'])) {
    $subject_name = sanitize($_POST['subject_name']);
    $subject_code = sanitize($_POST['subject_code']);
    $class = sanitize($_POST['class']);
    
    $stmt = $conn->prepare("INSERT INTO subjects (subject_name, subject_code, class) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $subject_name, $subject_code, $class);
    
    if ($stmt->execute()) {
        $message = "Subject added successfully!";
    } else {
        $message = "Error: Subject code already exists!";
    }
}

// Handle Delete Subject
if (isset($_GET['delete'])) {
    $subject_id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM subjects WHERE id = $subject_id")) {
        $message = "Subject deleted successfully!";
    }
}

// Get all subjects
$subjects = $conn->query("SELECT * FROM subjects ORDER BY class, subject_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Subjects - SMS</title>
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
                <li><a href="manage_subjects.php" class="active"><i class="fas fa-book"></i> Manage Subjects</a></li>
                <li><a href="view_attendance.php"><i class="fas fa-calendar-check"></i> View Attendance</a></li>
                <li><a href="view_marks.php"><i class="fas fa-chart-bar"></i> View Marks</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-book"></i> Manage Subjects</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <!-- Add Subject Form -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-plus"></i> Add New Subject</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                                <div class="form-group">
                                    <label>Subject Name *</label>
                                    <input type="text" name="subject_name" class="form-control" placeholder="e.g., Mathematics" required>
                                </div>
                                <div class="form-group">
                                    <label>Subject Code *</label>
                                    <input type="text" name="subject_code" class="form-control" placeholder="e.g., MATH101" required>
                                </div>
                                <div class="form-group">
                                    <label>Class *</label>
                                    <select name="class" class="form-control" required>
                                        <option value="">Select Class</option>
                                        <option value="10">Class 10</option>
                                        <option value="9">Class 9</option>
                                        <option value="8">Class 8</option>
                                        <option value="7">Class 7</option>
                                    </select>
                                </div>
                            </div>
                            <div style="margin-top: 20px;">
                                <button type="submit" name="add_subject" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Subject
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Subjects List -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-list"></i> All Subjects</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Subject Code</th>
                                        <th>Subject Name</th>
                                        <th>Class</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($subjects && $subjects->num_rows > 0): ?>
                                        <?php while ($subject = $subjects->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($subject['subject_code']); ?></td>
                                            <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                            <td>Class <?php echo htmlspecialchars($subject['class']); ?></td>
                                            <td>
                                                <a href="?delete=<?php echo $subject['id']; ?>" 
                                                   class="btn btn-danger" 
                                                   onclick="return confirm('Are you sure?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" style="text-align: center;">No subjects found</td>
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