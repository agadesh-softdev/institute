<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin.php");
    exit();
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aspironet_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Handle course actions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_course'])) {
        $title = $conn->real_escape_string($_POST['title']);
        $category = $conn->real_escape_string($_POST['category']);
        $description = $conn->real_escape_string($_POST['description']);
        $duration = $conn->real_escape_string($_POST['duration']);
        $mode = $conn->real_escape_string($_POST['mode']);
        $price = floatval($_POST['price']);
        $status = 'active';
        
        $sql = "INSERT INTO courses (title, category, description, duration, mode, price, status) 
                VALUES ('$title', '$category', '$description', '$duration', '$mode', $price, '$status')";
        
        if ($conn->query($sql) === TRUE) {
            $course_message = "Course added successfully!";
            $message_type = "success";
        } else {
            $course_message = "Error: " . $conn->error;
            $message_type = "danger";
        }
    }
    
    if (isset($_POST['edit_course'])) {
        $id = intval($_POST['course_id']);
        $title = $conn->real_escape_string($_POST['edit_title']);
        $category = $conn->real_escape_string($_POST['edit_category']);
        $description = $conn->real_escape_string($_POST['edit_description']);
        $duration = $conn->real_escape_string($_POST['edit_duration']);
        $mode = $conn->real_escape_string($_POST['edit_mode']);
        $price = floatval($_POST['edit_price']);
        $status = $conn->real_escape_string($_POST['edit_status']);
        
        $sql = "UPDATE courses SET 
                title = '$title',
                category = '$category',
                description = '$description',
                duration = '$duration',
                mode = '$mode',
                price = $price,
                status = '$status'
                WHERE id = $id";
        
        if ($conn->query($sql) === TRUE) {
            $course_message = "Course updated successfully!";
            $message_type = "success";
        } else {
            $course_message = "Error: " . $conn->error;
            $message_type = "danger";
        }
    }
}

// Handle course deletion
if (isset($_GET['delete_course'])) {
    $id = intval($_GET['delete_course']);
    $sql = "DELETE FROM courses WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $course_message = "Course deleted successfully!";
        $message_type = "success";
    } else {
        $course_message = "Error deleting course: " . $conn->error;
        $message_type = "danger";
    }
}

// Handle course status toggle
if (isset($_GET['toggle_course'])) {
    $id = intval($_GET['toggle_course']);
    $sql = "UPDATE courses SET status = IF(status='active', 'inactive', 'active') WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $course_message = "Course status updated!";
        $message_type = "success";
    } else {
        $course_message = "Error updating status: " . $conn->error;
        $message_type = "danger";
    }
}

// Handle staffing status update
if (isset($_GET['update_staffing'])) {
    $id = intval($_GET['update_staffing']);
    $status = $conn->real_escape_string($_GET['status'] ?? 'pending');
    
    $sql = "UPDATE staffing_requests SET status = '$status' WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $staffing_message = "Staffing request status updated to $status!";
        $staffing_message_type = "success";
    } else {
        $staffing_message = "Error updating status: " . $conn->error;
        $staffing_message_type = "danger";
    }
}

// Handle staffing deletion
if (isset($_GET['delete_staffing'])) {
    $id = intval($_GET['delete_staffing']);
    $sql = "DELETE FROM staffing_requests WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $staffing_message = "Staffing request deleted successfully!";
        $staffing_message_type = "success";
    } else {
        $staffing_message = "Error deleting request: " . $conn->error;
        $staffing_message_type = "danger";
    }
}

// Handle user deletion
if (isset($_GET['delete_user'])) {
    $id = intval($_GET['delete_user']);
    $sql = "DELETE FROM users WHERE id = $id AND email != 'admin@aspironet.com'";
    
    if ($conn->query($sql) === TRUE) {
        $user_message = "User deleted successfully!";
        $user_message_type = "success";
    } else {
        $user_message = "Error deleting user: " . $conn->error;
        $user_message_type = "danger";
    }
}
// Handle enrollment status update
if (isset($_GET['update_enrollment'])) {
    $id = intval($_GET['update_enrollment']);
    $status = $conn->real_escape_string($_GET['status'] ?? 'pending');
    
    $sql = "UPDATE enrollments SET status = '$status' WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $enrollment_message = "Enrollment status updated to $status!";
        $enrollment_message_type = "success";
    } else {
        $enrollment_message = "Error updating enrollment: " . $conn->error;
        $enrollment_message_type = "danger";
    }
}

// Handle talent request status update
if (isset($_GET['update_talent_status'])) {
    $id = intval($_GET['update_talent_status']);
    $status = $conn->real_escape_string($_GET['status'] ?? 'pending');
    
    $sql = "UPDATE talent_requests SET status = '$status' WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $talent_message = "Talent request status updated to $status!";
        $talent_message_type = "success";
    } else {
        $talent_message = "Error updating status: " . $conn->error;
        $talent_message_type = "danger";
    }
}

// Handle enrollment deletion
if (isset($_GET['delete_enrollment'])) {
    $id = intval($_GET['delete_enrollment']);
    $sql = "DELETE FROM enrollments WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $enrollment_message = "Enrollment deleted successfully!";
        $enrollment_message_type = "success";
    } else {
        $enrollment_message = "Error deleting enrollment: " . $conn->error;
        $enrollment_message_type = "danger";
    }
}

// Get all courses
$courses_result = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");

// Get all users (excluding admin)
$users_result = $conn->query("SELECT * FROM users WHERE email != 'admin@aspironet.com' ORDER BY created_at DESC");

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE email != 'admin@aspironet.com'")->fetch_assoc()['count'];
$total_courses = $conn->query("SELECT COUNT(*) as count FROM courses")->fetch_assoc()['count'];
$active_courses = $conn->query("SELECT COUNT(*) as count FROM courses WHERE status='active'")->fetch_assoc()['count'];
$today_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = CURDATE() AND email != 'admin@aspironet.com'")->fetch_assoc()['count'];
$total_enrollments = $conn->query("SELECT COUNT(*) as count FROM enrollments")->fetch_assoc()['count'];
$total_talent_requests = $conn->query("SELECT COUNT(*) as count FROM talent_requests")->fetch_assoc()['count'];

// Get all talent requests
$talent_requests_result = $conn->query("SELECT * FROM talent_requests ORDER BY created_at DESC");

// Get course for editing
$edit_course = null;
if (isset($_GET['edit_course'])) {
    $id = intval($_GET['edit_course']);
    $result = $conn->query("SELECT * FROM courses WHERE id = $id");
    if ($result->num_rows > 0) {
        $edit_course = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Aspironet Solutions</title>
    <link rel="icon" type="image" href="./ASSETS/fav.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
    :root {
        --primary: #1e293b;
        --secondary: #3b82f6;
        --purple: #8b5cf6;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #3b82f6;
        --text-main: #f8fafc;
        --text-muted: #94a3b8;
        --bg-dark: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        --glass-bg: rgba(30, 41, 59, 0.7);
        --glass-border: rgba(255, 255, 255, 0.1);
    }

    body {
        background: var(--bg-dark);
        color: var(--text-main);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
        min-height: 100vh;
    }

    /* Phone link styling */
    a[href^="tel:"] {
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.3s;
    }

    a[href^="tel:"]:hover {
        color: var(--secondary);
        text-decoration: underline;
    }

    .avatar-circle {
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        color: white;
        font-weight: bold;
    }

    .sidebar {
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-right: 1px solid var(--glass-border);
        color: white;
        min-height: 100vh;
        position: fixed;
        width: 250px;
        z-index: 1000;
        transition: all 0.3s;
    }

    .sidebar-logo {
        padding: 20px;
        border-bottom: 1px solid var(--glass-border);
        text-align: center;
    }

    .sidebar-logo h4 {
        margin: 0;
        font-weight: 600;
        background: linear-gradient(135deg, var(--secondary), var(--purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .sidebar-logo small {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    .sidebar-menu {
        padding: 20px 0;
    }

    .sidebar-menu .nav-link {
        color: var(--text-muted);
        padding: 12px 20px;
        margin: 5px 15px;
        border-radius: 10px;
        transition: all 0.3s;
    }

    .sidebar-menu .nav-link:hover, .sidebar-menu .nav-link.active {
        color: white;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(139, 92, 246, 0.2));
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.2);
    }

    .main-content {
        margin-left: 250px;
        padding: 20px;
        transition: all 0.3s;
    }

    .topbar {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 15px 20px;
        border-radius: 16px;
        border: 1px solid var(--glass-border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin-bottom: 20px;
        transition: all 0.3s;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(59, 130, 246, 0.2);
        border-color: rgba(59, 130, 246, 0.4);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 15px;
        background: rgba(255, 255, 255, 0.05);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 5px;
        color: white;
    }

    .stat-text {
        color: var(--text-muted);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .table-responsive {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .table {
        color: var(--text-main);
        margin-bottom: 0;
    }

    .table th {
        border-top: none;
        border-bottom: 1px solid var(--glass-border);
        font-weight: 600;
        color: var(--text-muted);
        background: rgba(255, 255, 255, 0.02);
        padding: 15px;
    }

    .table td {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding: 15px;
        vertical-align: middle;
        background: transparent;
    }

    .table-hover tbody tr:hover td {
        background: rgba(255, 255, 255, 0.03);
        color: white;
    }

    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }

    .badge-active { background: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3); }
    .badge-inactive { background: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3); }
    .badge-student { background: rgba(59, 130, 246, 0.2); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.3); }
    .badge-professional { background: rgba(245, 158, 11, 0.2); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.3); }
    .badge-corporate { background: rgba(139, 92, 246, 0.2); color: #c4b5fd; border: 1px solid rgba(139, 92, 246, 0.3); }

    .btn-action { padding: 5px 10px; font-size: 0.8rem; margin: 2px; }

    .modal-content {
        background: rgba(30, 41, 59, 0.95);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
        color: white;
    }

    .modal-header { border-bottom: 1px solid var(--glass-border); padding: 25px 30px 15px; }
    .modal-body { padding: 25px 30px 30px; }
    
    .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }

    .form-control, .form-select {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--glass-border);
        color: white;
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.3s;
    }

    .form-control:focus, .form-select:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: var(--secondary);
        color: white;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    }
    
    .form-label { color: var(--text-muted); font-size: 0.9rem; font-weight: 500; }

    .chart-container {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        margin-bottom: 20px;
    }

    /* Buttons */
    .btn-primary {
        background: linear-gradient(135deg, var(--secondary), var(--purple));
        border: none;
        color: white;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        color: white;
    }
    .btn-outline-primary {
        color: var(--secondary);
        border-color: rgba(59, 130, 246, 0.5);
    }
    .btn-outline-primary:hover {
        background: rgba(59, 130, 246, 0.2);
        border-color: var(--secondary);
        color: white;
    }
    .btn-outline-danger {
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.3);
    }
    .btn-outline-danger:hover {
        background: rgba(239, 68, 68, 0.2);
        border-color: var(--danger);
        color: white;
    }
    .btn-outline-warning {
        color: #fcd34d;
        border-color: rgba(245, 158, 11, 0.3);
    }
    .btn-outline-warning:hover {
        background: rgba(245, 158, 11, 0.2);
        border-color: var(--warning);
        color: white;
    }
    .btn-success {
        background: linear-gradient(135deg, #10b981, #059669);
        border: none;
    }
    .btn-info {
        background: linear-gradient(135deg, #0ea5e9, #0284c7);
        border: none;
        color: white;
    }
    .btn-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none;
        color: white;
    }

    /* Mobile responsive */
    @media (max-width: 992px) {
        .sidebar { margin-left: -250px; }
        .main-content { margin-left: 0; }
        .sidebar.mobile-show { margin-left: 0; }
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .fade-in { animation: fadeIn 0.5s ease-in; }
    
    h4, h5 { color: white; }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <h4><i class="bi bi-shield-lock"></i> Admin Panel</h4>
            <small>Aspironet Solutions</small>
        </div>

        <div class="sidebar-menu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="#dashboard">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#users">
                        <i class="bi bi-people me-2"></i> Users
                        <span class="badge bg-primary float-end"><?php echo $total_users; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#courses">
                        <i class="bi bi-book me-2"></i> Courses
                        <span class="badge bg-success float-end"><?php echo $total_courses; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#add-course">
                        <i class="bi bi-plus-circle me-2"></i> Add Course
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#enrollments">
                        <i class="bi bi-clipboard-check me-2"></i> Enrollments
                        <span class="badge bg-warning float-end"><?php echo $total_enrollments; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#talent-requests">
                        <i class="bi bi-person-badge me-2"></i> Talent Requests
                        <span class="badge bg-info float-end"><?php echo $total_talent_requests; ?></span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=home" target="_blank">
                        <i class="bi bi-eye me-2"></i> View Site
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <a class="nav-link text-danger" href="?logout">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer text-center p-3" style="position: absolute; bottom: 0; width: 100%;">
            <small>Logged in as: <strong><?php echo $_SESSION['admin_name']; ?></strong></small>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="topbar">
            <div>
                <button class="btn btn-outline-primary d-lg-none" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 d-inline ms-2">Welcome, <?php echo $_SESSION['admin_name']; ?>!</h5>
            </div>
            <div>
                <a href="site.php" target="_blank" class="btn btn-outline-primary btn-sm me-2">
                    <i class="bi bi-house"></i> Home
                </a>
                <a href="?logout" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>

        <!-- Dashboard Section -->
        <section id="dashboard" class="fade-in">
            <h4 class="mb-4">Dashboard Overview</h4>

            <?php if (isset($course_message)): ?>
            <div class="alert alert-<?php echo $message_type ?? 'info'; ?> alert-dismissible fade show" role="alert">
                <?php echo $course_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (isset($user_message)): ?>
            <div class="alert alert-<?php echo $user_message_type ?? 'info'; ?> alert-dismissible fade show"
                role="alert">
                <?php echo $user_message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-number"><?php echo $total_users; ?></div>
                        <div class="stat-text">Total Users</div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-book"></i>
                        </div>
                        <div class="stat-number"><?php echo $total_courses; ?></div>
                        <div class="stat-text">Total Courses</div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $active_courses; ?></div>
                        <div class="stat-text">Active Courses</div>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                    <div class="stat-card">
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-calendar-day"></i>
                        </div>
                        <div class="stat-number"><?php echo $today_users; ?></div>
                        <div class="stat-text">Today's Registrations</div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="chart-container">
                        <h5 class="mb-3">User Registrations (Last 7 Days)</h5>
                        <canvas id="registrationsChart"></canvas>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="chart-container">
                        <h5 class="mb-3">User Types</h5>
                        <canvas id="userTypesChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row">
                <div class="col-12">
                    <div class="stat-card">
                        <h5 class="mb-3">Quick Actions</h5>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="#add-course" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i> Add New Course
                            </a>
                            <a href="#courses" class="btn btn-success">
                                <i class="bi bi-pencil-square me-2"></i> Manage Courses
                            </a>
                            <a href="#users" class="btn btn-info">
                                <i class="bi bi-people me-2"></i> Manage Users
                            </a>
                            <a href="index.php" target="_blank" class="btn btn-warning">
                                <i class="bi bi-eye me-2"></i> Preview Site
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Users Section -->
        <!-- Users Section -->
        <section id="users" class="fade-in" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>User Management</h4>
                <span class="badge bg-primary">Total: <?php echo $total_users; ?></span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Type</th>
                            <th>Registration Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = $users_result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $user['id']; ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <?php if (!empty($user['phone'])): ?>
                                <a href="tel:<?php echo htmlspecialchars($user['phone']); ?>"
                                    class="text-decoration-none">
                                    <i class="bi bi-telephone me-1"></i>
                                    <?php echo htmlspecialchars($user['phone']); ?>
                                </a>
                                <?php else: ?>
                                <span class="text-muted">Not provided</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge-status badge-<?php echo $user['user_type']; ?>">
                                    <?php echo ucfirst($user['user_type']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary"
                                    onclick="viewUserDetails(<?php echo $user['id']; ?>)">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="?delete_user=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Courses Section -->
        <section id="courses" class="fade-in" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>Course Management</h4>
                <div>
                    <span class="badge bg-success me-2">Active: <?php echo $active_courses; ?></span>
                    <span class="badge bg-secondary">Total: <?php echo $total_courses; ?></span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Duration</th>
                            <th>Mode</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $courses_result->data_seek(0); // Reset pointer
                        while($course = $courses_result->fetch_assoc()): 
                        ?>
                        <tr>
                            <td>#<?php echo $course['id']; ?></td>
                            <td><?php echo htmlspecialchars($course['title']); ?></td>
                            <td>
                                <span class="badge bg-primary"><?php echo $course['category']; ?></span>
                            </td>
                            <td><?php echo $course['duration']; ?></td>
                            <td><?php echo $course['mode']; ?></td>
                            <td>$<?php echo number_format($course['price'], 2); ?></td>
                            <td>
                                <span
                                    class="badge-status <?php echo $course['status'] == 'active' ? 'badge-active' : 'badge-inactive'; ?>">
                                    <?php echo $course['status']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="?edit_course=<?php echo $course['id']; ?>#add-course"
                                        class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="?toggle_course=<?php echo $course['id']; ?>"
                                        class="btn btn-outline-warning">
                                        <?php echo $course['status'] == 'active' ? '<i class="bi bi-pause"></i>' : '<i class="bi bi-play"></i>'; ?>
                                    </a>
                                    <a href="?delete_course=<?php echo $course['id']; ?>" class="btn btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this course?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Add/Edit Course Section -->
        <section id="add-course" class="fade-in" style="display: none;">
            <h4 class="mb-4"><?php echo $edit_course ? 'Edit Course' : 'Add New Course'; ?></h4>

            <div class="stat-card">
                <form method="POST" action="">
                    <?php if ($edit_course): ?>
                    <input type="hidden" name="course_id" value="<?php echo $edit_course['id']; ?>">
                    <input type="hidden" name="edit_course" value="1">
                    <?php else: ?>
                    <input type="hidden" name="add_course" value="1">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course Title</label>
                            <input type="text" class="form-control"
                                name="<?php echo $edit_course ? 'edit_title' : 'title'; ?>"
                                value="<?php echo $edit_course ? htmlspecialchars($edit_course['title']) : ''; ?>"
                                required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Category</label>
                            <select class="form-select"
                                name="<?php echo $edit_course ? 'edit_category' : 'category'; ?>" required>
                                <option value="Technology"
                                    <?php echo ($edit_course && $edit_course['category'] == 'Technology') ? 'selected' : ''; ?>>
                                    Technology</option>
                                <option value="Corporate"
                                    <?php echo ($edit_course && $edit_course['category'] == 'Corporate') ? 'selected' : ''; ?>>
                                    Corporate</option>
                                <option value="Business"
                                    <?php echo ($edit_course && $edit_course['category'] == 'Business') ? 'selected' : ''; ?>>
                                    Business</option>
                                <option value="Leadership"
                                    <?php echo ($edit_course && $edit_course['category'] == 'Leadership') ? 'selected' : ''; ?>>
                                    Leadership</option>
                                <option value="Soft Skills"
                                    <?php echo ($edit_course && $edit_course['category'] == 'Soft Skills') ? 'selected' : ''; ?>>
                                    Soft Skills</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control"
                            name="<?php echo $edit_course ? 'edit_description' : 'description'; ?>" rows="3"
                            required><?php echo $edit_course ? htmlspecialchars($edit_course['description']) : ''; ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Duration</label>
                            <input type="text" class="form-control"
                                name="<?php echo $edit_course ? 'edit_duration' : 'duration'; ?>"
                                value="<?php echo $edit_course ? htmlspecialchars($edit_course['duration']) : ''; ?>"
                                placeholder="e.g., 12 Weeks" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Mode</label>
                            <select class="form-select" name="<?php echo $edit_course ? 'edit_mode' : 'mode'; ?>"
                                required>
                                <option value="Online"
                                    <?php echo ($edit_course && $edit_course['mode'] == 'Online') ? 'selected' : ''; ?>>
                                    Online</option>
                                <option value="Offline"
                                    <?php echo ($edit_course && $edit_course['mode'] == 'Offline') ? 'selected' : ''; ?>>
                                    Offline</option>
                                <option value="Hybrid"
                                    <?php echo ($edit_course && $edit_course['mode'] == 'Hybrid') ? 'selected' : ''; ?>>
                                    Hybrid</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Price ($)</label>
                            <input type="number" class="form-control"
                                name="<?php echo $edit_course ? 'edit_price' : 'price'; ?>"
                                value="<?php echo $edit_course ? $edit_course['price'] : ''; ?>" step="0.01" min="0"
                                required>
                        </div>
                    </div>

                    <?php if ($edit_course): ?>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="edit_status" required>
                            <option value="active" <?php echo $edit_course['status'] == 'active' ? 'selected' : ''; ?>>
                                Active</option>
                            <option value="inactive"
                                <?php echo $edit_course['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-<?php echo $edit_course ? 'check-circle' : 'plus-circle'; ?> me-2"></i>
                            <?php echo $edit_course ? 'Update Course' : 'Add Course'; ?>
                        </button>
                        <?php if ($edit_course): ?>
                        <a href="#add-course" class="btn btn-outline-secondary">Cancel Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </section>

        <!-- Enrollments Section -->
        <!-- Enrollments Section -->
        <section id="enrollments" class="fade-in" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4>Course Enrollments</h4>
                <span class="badge bg-warning">Total: <?php echo $total_enrollments; ?></span>
            </div>

            <div class="stat-card">
                <?php
        // Get all enrollments with user and course details
        $enrollments_sql = "SELECT e.*, u.name as user_name, u.email, u.user_type, 
                                   c.title as course_title, c.category, c.price
                           FROM enrollments e
                           JOIN users u ON e.user_id = u.id
                           JOIN courses c ON e.course_id = c.id
                           ORDER BY e.enrollment_date DESC";
        $enrollments_result = $conn->query($enrollments_sql);
        
        if ($enrollments_result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Enrollment ID</th>
                                <th>User</th>
                                <th>Course</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                                <th>Enrollment Code</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($enrollment = $enrollments_result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $enrollment['id']; ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-circle me-2"
                                            style="width: 35px; height: 35px; font-size: 0.8rem;">
                                            <?php echo strtoupper(substr($enrollment['user_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold">
                                                <?php echo htmlspecialchars($enrollment['user_name']); ?></div>
                                            <small
                                                class="text-muted"><?php echo htmlspecialchars($enrollment['email']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($enrollment['course_title']); ?>
                                    </div>
                                    <small class="text-muted"><?php echo $enrollment['category']; ?></small>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($enrollment['enrollment_date'])); ?></td>
                                <td>
                                    <span class="badge-status <?php 
                                    if($enrollment['status'] == 'active') echo 'badge-active';
                                    elseif($enrollment['status'] == 'completed') echo 'badge bg-success';
                                    elseif($enrollment['status'] == 'cancelled') echo 'badge bg-danger';
                                    else echo 'badge bg-secondary';
                                ?>">
                                        <?php echo ucfirst($enrollment['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <code><?php echo $enrollment['enrollment_code']; ?></code>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary"
                                            onclick="viewEnrollmentDetails(<?php echo $enrollment['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning"
                                            onclick="updateEnrollmentStatus(<?php echo $enrollment['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-danger"
                                            onclick="deleteEnrollment(<?php echo $enrollment['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Enrollment Statistics -->
                <div class="row mt-4">
                    <div class="col-md-3 col-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center py-3">
                                <h5 class="text-primary mb-1">
                                    <?php 
                                $pending_sql = "SELECT COUNT(*) as count FROM enrollments WHERE status = 'pending'";
                                $pending_count = $conn->query($pending_sql)->fetch_assoc()['count'];
                                echo $pending_count;
                                ?>
                                </h5>
                                <small class="text-muted">Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center py-3">
                                <h5 class="text-success mb-1">
                                    <?php 
                                $active_sql = "SELECT COUNT(*) as count FROM enrollments WHERE status = 'active'";
                                $active_count = $conn->query($active_sql)->fetch_assoc()['count'];
                                echo $active_count;
                                ?>
                                </h5>
                                <small class="text-muted">Active</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center py-3">
                                <h5 class="text-info mb-1">
                                    <?php 
                                $completed_sql = "SELECT COUNT(*) as count FROM enrollments WHERE status = 'completed'";
                                $completed_count = $conn->query($completed_sql)->fetch_assoc()['count'];
                                echo $completed_count;
                                ?>
                                </h5>
                                <small class="text-muted">Completed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body text-center py-3">
                                <h5 class="text-danger mb-1">
                                    <?php 
                                $cancelled_sql = "SELECT COUNT(*) as count FROM enrollments WHERE status = 'cancelled'";
                                $cancelled_count = $conn->query($cancelled_sql)->fetch_assoc()['count'];
                                echo $cancelled_count;
                                ?>
                                </h5>
                                <small class="text-muted">Cancelled</small>
                            </div>
                        </div>
                    </div>
                </div>

                <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-clipboard-check display-1 text-muted mb-3"></i>
                    <h5>No enrollments yet</h5>
                    <p class="text-muted">Users will appear here once they enroll in courses.</p>
                </div>
                <?php endif; ?>
            </div>
        </section>
        

        <!-- Talent Requests Section -->
        <section id="talent-requests" class="fade-in" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Talent & Staffing Requests</h4>
                <span class="badge bg-info p-2 px-3"><?php echo $total_talent_requests; ?> Total Requests</span>
            </div>

            <div class="glass-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Name</th>
                                <th>Contact Info</th>
                                <th>Qualification</th>
                                <th>Experience</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($talent_requests_result && $talent_requests_result->num_rows > 0): ?>
                                <?php while($request = $talent_requests_result->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="small fw-bold text-white"><?php echo date('M d, Y', strtotime($request['created_at'])); ?></div>
                                            <div class="text-muted small"><?php echo date('h:i A', strtotime($request['created_at'])); ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-white"><?php echo htmlspecialchars($request['full_name']); ?></div>
                                            <div class="text-muted small">ID: #TR-<?php echo $request['id']; ?></div>
                                        </td>
                                        <td>
                                            <div class="text-white"><i class="bi bi-envelope me-1 text-muted"></i><?php echo htmlspecialchars($request['email']); ?></div>
                                            <div class="text-white"><i class="bi bi-telephone me-1 text-muted"></i><?php echo htmlspecialchars($request['phone']); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary text-white fw-normal"><?php echo htmlspecialchars($request['qualification']); ?></span>
                                        </td>
                                        <td>
                                            <div class="text-truncate text-muted small" style="max-width: 200px;" title="<?php echo htmlspecialchars($request['experience']); ?>">
                                                <?php echo htmlspecialchars($request['experience']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $request['status']; ?>">
                                                <?php echo ucfirst($request['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" onclick="alert('Details: <?php echo addslashes($request['experience']); ?>\n\nOther: <?php echo addslashes($request['other_details']); ?>')">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-success" onclick="updateTalentStatus(<?php echo $request['id']; ?>, 'processed')">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-inbox display-4 text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No talent requests found yet.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Staffing Requests Section -->
<section id="staffing" class="fade-in" style="display: none;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Staffing Requests</h4>
        <span class="badge bg-primary">Total: 
            <?php 
            $staffing_total = $conn->query("SELECT COUNT(*) as count FROM staffing_requests")->fetch_assoc()['count'] ?? 0;
            echo $staffing_total;
            ?>
        </span>
    </div>

    <div class="stat-card">
        <?php
        // Check if staffing_requests table exists
        $table_check = $conn->query("SHOW TABLES LIKE 'staffing_requests'");
        if ($table_check->num_rows > 0) {
            $staffing_sql = "SELECT * FROM staffing_requests ORDER BY request_date DESC";
            $staffing_result = $conn->query($staffing_sql);
            
            if ($staffing_result && $staffing_result->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Company</th>
                                <th>Contact Person</th>
                                <th>Contact</th>
                                <th>Positions</th>
                                <th>Urgency</th>
                                <th>Request Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($request = $staffing_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <code><?php echo htmlspecialchars($request['request_id']); ?></code>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($request['company_name']); ?></div>
                                </td>
                                <td><?php echo htmlspecialchars($request['contact_person']); ?></td>
                                <td>
                                    <div><?php echo htmlspecialchars($request['email']); ?></div>
                                    <small><?php echo htmlspecialchars($request['phone']); ?></small>
                                </td>
                                <td><?php echo $request['positions']; ?></td>
                                <td>
                                    <span class="badge-status <?php 
                                        if($request['urgency'] == 'immediate') echo 'badge-danger';
                                        elseif($request['urgency'] == 'urgent') echo 'badge-warning';
                                        else echo 'badge-info';
                                    ?>">
                                        <?php echo ucfirst($request['urgency']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($request['request_date'])); ?></td>
                                <td>
                                    <span class="badge-status <?php 
                                        if($request['status'] == 'pending') echo 'badge-warning';
                                        elseif($request['status'] == 'contacted') echo 'badge-info';
                                        elseif($request['status'] == 'in_progress') echo 'badge-primary';
                                        elseif($request['status'] == 'completed') echo 'badge-success';
                                        else echo 'badge-secondary';
                                    ?>">
                                        <?php echo ucfirst($request['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" 
                                            onclick="viewStaffingRequest(<?php echo $request['id']; ?>)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-warning" 
                                            onclick="updateStaffingStatus(<?php echo $request['id']; ?>)">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button class="btn btn-outline-danger" 
                                            onclick="deleteStaffingRequest(<?php echo $request['id']; ?>)">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-briefcase display-1 text-muted mb-3"></i>
                    <h5>No staffing requests yet</h5>
                    <p class="text-muted">Staffing requests from clients will appear here.</p>
                </div>
            <?php endif;
        } else { ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox display-1 text-muted mb-3"></i>
                <h5>No staffing requests yet</h5>
                <p class="text-muted">Staffing requests will appear here when submitted.</p>
            </div>
        <?php } ?>
    </div>
</section>
        </section>

        <!-- User Details Modal -->
        <div class="modal fade" id="userDetailsModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">User Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body" id="userDetailsContent">
                        Loading...
                    </div>
                </div>
            </div>
        </div>

        <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-show');
        });

        // Navigation between sections
        document.querySelectorAll('.sidebar-menu .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                if (this.getAttribute('href').startsWith('#')) {
                    e.preventDefault();

                    // Remove active class from all links
                    document.querySelectorAll('.sidebar-menu .nav-link').forEach(l => {
                        l.classList.remove('active');
                    });

                    // Add active class to clicked link
                    this.classList.add('active');

                    // Hide all sections
                    document.querySelectorAll('section').forEach(section => {
                        section.style.display = 'none';
                    });

                    // Show selected section
                    const targetId = this.getAttribute('href').substring(1);
                    document.getElementById(targetId).style.display = 'block';

                    // On mobile, close sidebar after clicking
                    if (window.innerWidth < 992) {
                        document.getElementById('sidebar').classList.remove('mobile-show');
                    }
                }
            });
        });

        // Show dashboard by default
        document.getElementById('dashboard').style.display = 'block';

        // If editing a course, show that section
        <?php if ($edit_course): ?>
        document.querySelector('a[href="#add-course"]').click();
        <?php endif; ?>

        // View user details
        function viewUserDetails(userId) {
            fetch(`get_user_details.php?id=${userId}`)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('userDetailsContent').innerHTML = html;
                    new bootstrap.Modal(document.getElementById('userDetailsModal')).show();
                })
                .catch(error => {
                    document.getElementById('userDetailsContent').innerHTML =
                        '<div class="alert alert-danger">Error loading user details.</div>';
                    new bootstrap.Modal(document.getElementById('userDetailsModal')).show();
                });
        }

        // Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Registrations Chart
            const registrationsCtx = document.getElementById('registrationsChart').getContext('2d');
            new Chart(registrationsCtx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [{
                        label: 'Registrations',
                        data: [12, 19, 8, 15, 22, 18, 25],
                        borderColor: '#3498db',
                        backgroundColor: 'rgba(52, 152, 219, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // User Types Chart
            const userTypesCtx = document.getElementById('userTypesChart').getContext('2d');
            new Chart(userTypesCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Students', 'Professionals', 'Corporate'],
                    datasets: [{
                        data: [65, 25, 10],
                        backgroundColor: [
                            '#3498db',
                            '#2ecc71',
                            '#f39c12'
                        ],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    cutout: '70%'
                }
            });
        });

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });

        // Confirm before deleting
        document.querySelectorAll('a[href*="delete"]').forEach(link => {
            link.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to delete this item?')) {
                    e.preventDefault();
                }
            });
        });
        // Enrollment functions
        function viewEnrollmentDetails(enrollmentId) {
            alert('View enrollment details for ID: ' + enrollmentId);
            // You can implement a modal to show details
        }

        function updateEnrollmentStatus(enrollmentId) {
            const newStatus = prompt('Enter new status (pending/active/completed/cancelled):');
            if (newStatus && ['pending', 'active', 'completed', 'cancelled'].includes(newStatus.toLowerCase())) {
                if (confirm('Update enrollment status to ' + newStatus + '?')) {
                    window.location.href = '?update_enrollment=' + enrollmentId + '&status=' + newStatus.toLowerCase();
                }
            }
        }

        function deleteEnrollment(enrollmentId) {
            if (confirm('Are you sure you want to delete this enrollment?')) {
                window.location.href = '?delete_enrollment=' + enrollmentId;
            }
        }

        function updateTalentStatus(requestId, status) {
            if (confirm('Update request status to ' + status + '?')) {
                window.location.href = '?update_talent_status=' + requestId + '&status=' + status;
            }
        }
        // Staffing Request functions
function viewStaffingRequest(requestId) {
    fetch(`get_staffing_details.php?id=${requestId}`)
        .then(response => response.text())
        .then(html => {
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.id = 'staffingDetailsModal';
            modal.innerHTML = html;
            document.body.appendChild(modal);
            new bootstrap.Modal(modal).show();
            modal.addEventListener('hidden.bs.modal', function() {
                modal.remove();
            });
        })
        .catch(error => {
            alert('Error loading request details');
        });
}

function updateStaffingStatus(requestId) {
    const newStatus = prompt('Enter new status (pending/contacted/in_progress/completed/cancelled):');
    if (newStatus && ['pending', 'contacted', 'in_progress', 'completed', 'cancelled'].includes(newStatus.toLowerCase())) {
        if (confirm('Update staffing request status to ' + newStatus + '?')) {
            window.location.href = '?update_staffing=' + requestId + '&status=' + newStatus.toLowerCase();
        }
    }
}

function deleteStaffingRequest(requestId) {
    if (confirm('Are you sure you want to delete this staffing request?')) {
        window.location.href = '?delete_staffing=' + requestId;
    }
}
        </script>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php $conn->close(); ?>