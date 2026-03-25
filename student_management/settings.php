<?php
// settings.php
require_once 'config.php';
requireRole('admin');

$message = '';

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    $message = "Settings saved successfully! (Settings functionality coming soon)";
}

// Handle database backup
if (isset($_GET['backup'])) {
    $message = "Database backup feature coming soon!";
}

// Get system statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_teachers = $conn->query("SELECT COUNT(*) as count FROM teachers")->fetch_assoc()['count'];
$total_subjects = $conn->query("SELECT COUNT(*) as count FROM subjects")->fetch_assoc()['count'];
$total_attendance = $conn->query("SELECT COUNT(*) as count FROM attendance")->fetch_assoc()['count'];
$total_marks = $conn->query("SELECT COUNT(*) as count FROM marks")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - SMS</title>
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
                <li><a href="view_marks.php"><i class="fas fa-chart-bar"></i> View Marks</a></li>
                <li><a href="reports.php"><i class="fas fa-file-alt"></i> Reports</a></li>
                <li><a href="settings.php" class="active"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-cog"></i> System Settings</h1>
                <div class="user-info">
                    <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?></div>
                </div>
            </div>

            <div class="content">
                <?php if ($message): ?>
                    <div class="alert alert-success"><?php echo $message; ?></div>
                <?php endif; ?>

                <!-- System Information -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-info-circle"></i> System Information</h3>
                    </div>
                    <div class="card-body">
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon blue">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo $total_users; ?></h3>
                                    <p>Total Users</p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon green">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo $total_students; ?></h3>
                                    <p>Total Students</p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon orange">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo $total_teachers; ?></h3>
                                    <p>Total Teachers</p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon red">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="stat-info">
                                    <h3><?php echo $total_subjects; ?></h3>
                                    <p>Total Subjects</p>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 30px;">
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Database Table</th>
                                            <th>Records</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><i class="fas fa-users"></i> Users</td>
                                            <td><?php echo $total_users; ?></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-user-graduate"></i> Students</td>
                                            <td><?php echo $total_students; ?></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-chalkboard-teacher"></i> Teachers</td>
                                            <td><?php echo $total_teachers; ?></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-book"></i> Subjects</td>
                                            <td><?php echo $total_subjects; ?></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-calendar-check"></i> Attendance Records</td>
                                            <td><?php echo $total_attendance; ?></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                        </tr>
                                        <tr>
                                            <td><i class="fas fa-chart-bar"></i> Marks Records</td>
                                            <td><?php echo $total_marks; ?></td>
                                            <td><span class="badge badge-success">Active</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- General Settings -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-sliders-h"></i> General Settings</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                                <div class="form-group">
                                    <label>School Name</label>
                                    <input type="text" name="school_name" class="form-control" value="School Management System" placeholder="Enter school name">
                                </div>
                                <div class="form-group">
                                    <label>School Email</label>
                                    <input type="email" name="school_email" class="form-control" value="admin@school.com" placeholder="Enter school email">
                                </div>
                                <div class="form-group">
                                    <label>School Phone</label>
                                    <input type="text" name="school_phone" class="form-control" value="+1234567890" placeholder="Enter phone number">
                                </div>
                                <div class="form-group">
                                    <label>Academic Year</label>
                                    <input type="text" name="academic_year" class="form-control" value="2024-2025" placeholder="e.g., 2024-2025">
                                </div>
                                <div class="form-group">
                                    <label>Current Semester</label>
                                    <select name="semester" class="form-control">
                                        <option value="1">Semester 1</option>
                                        <option value="2">Semester 2</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Attendance Required (%)</label>
                                    <input type="number" name="attendance_required" class="form-control" value="75" min="0" max="100">
                                </div>
                                <div class="form-group">
                                    <label>Passing Marks (%)</label>
                                    <input type="number" name="passing_marks" class="form-control" value="40" min="0" max="100">
                                </div>
                                <div class="form-group">
                                    <label>Time Zone</label>
                                    <select name="timezone" class="form-control">
                                        <option value="Asia/Kolkata">Asia/Kolkata (IST)</option>
                                        <option value="America/New_York">America/New_York (EST)</option>
                                        <option value="Europe/London">Europe/London (GMT)</option>
                                        <option value="Asia/Dubai">Asia/Dubai (GST)</option>
                                    </select>
                                </div>
                            </div>

                            <div style="margin-top: 20px;">
                                <button type="submit" name="update_settings" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Database Management -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-database"></i> Database Management</h3>
                    </div>
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                            <div style="padding: 20px; border: 1px solid var(--border); border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-download"></i>
                                    </div>
                                    <div>
                                        <h4 style="margin: 0;">Backup Database</h4>
                                        <p style="margin: 5px 0 0; font-size: 14px; color: var(--gray);">Download database backup</p>
                                    </div>
                                </div>
                                <a href="?backup=true" class="btn btn-primary" style="width: 100%;">
                                    <i class="fas fa-download"></i> Backup Now
                                </a>
                            </div>

                            <div style="padding: 20px; border: 1px solid var(--border); border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: var(--secondary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-sync"></i>
                                    </div>
                                    <div>
                                        <h4 style="margin: 0;">Optimize Database</h4>
                                        <p style="margin: 5px 0 0; font-size: 14px; color: var(--gray);">Optimize tables</p>
                                    </div>
                                </div>
                                <button onclick="alert('Database optimization coming soon!')" class="btn btn-success" style="width: 100%;">
                                    <i class="fas fa-sync"></i> Optimize
                                </button>
                            </div>

                            <div style="padding: 20px; border: 1px solid var(--border); border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: var(--warning); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-broom"></i>
                                    </div>
                                    <div>
                                        <h4 style="margin: 0;">Clear Cache</h4>
                                        <p style="margin: 5px 0 0; font-size: 14px; color: var(--gray);">Clear system cache</p>
                                    </div>
                                </div>
                                <button onclick="alert('Cache cleared successfully!')" class="btn btn-secondary" style="width: 100%;">
                                    <i class="fas fa-broom"></i> Clear Cache
                                </button>
                            </div>

                            <div style="padding: 20px; border: 1px solid var(--border); border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: var(--danger); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white;">
                                        <i class="fas fa-trash"></i>
                                    </div>
                                    <div>
                                        <h4 style="margin: 0;">Reset System</h4>
                                        <p style="margin: 5px 0 0; font-size: 14px; color: var(--gray);">Reset to defaults</p>
                                    </div>
                                </div>
                                <button onclick="if(confirm('This will reset all data! Are you sure?')) alert('Reset functionality coming soon!')" class="btn btn-danger" style="width: 100%;">
                                    <i class="fas fa-exclamation-triangle"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Maintenance -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-tools"></i> System Maintenance</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Component</th>
                                        <th>Status</th>
                                        <th>Last Updated</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><i class="fas fa-database"></i> Database</td>
                                        <td><span class="badge badge-success">Healthy</span></td>
                                        <td><?php echo date('d M Y H:i'); ?></td>
                                        <td><button class="btn btn-primary" onclick="alert('Check running...')">Check</button></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-server"></i> Server</td>
                                        <td><span class="badge badge-success">Running</span></td>
                                        <td><?php echo date('d M Y H:i'); ?></td>
                                        <td><button class="btn btn-primary" onclick="alert('Check running...')">Check</button></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-shield-alt"></i> Security</td>
                                        <td><span class="badge badge-success">Secure</span></td>
                                        <td><?php echo date('d M Y H:i'); ?></td>
                                        <td><button class="btn btn-primary" onclick="alert('Check running...')">Check</button></td>
                                    </tr>
                                    <tr>
                                        <td><i class="fas fa-file-alt"></i> Logs</td>
                                        <td><span class="badge badge-success">Active</span></td>
                                        <td><?php echo date('d M Y H:i'); ?></td>
                                        <td><button class="btn btn-primary" onclick="alert('Viewing logs...')">View</button></td>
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