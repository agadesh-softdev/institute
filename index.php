<?php
session_start();

// Get current page from query parameter
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Set page title based on current page
switch($page) {
    case 'about':
        $page_title = "About Us";
        break;
    case 'services':
        $page_title = "Our Services";
        break;
    case 'training':
        $page_title = "Training";
        break;
    case 'staffing':
        $page_title = "Staffing";
        break;
    default:
        $page_title = "Home";
        $page = 'home';
}

// Check if user is logged in
$logged_in = isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';
$user_type = $_SESSION['user_type'] ?? '';
?>

<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aspironet Solutions - <?php echo $page_title; ?></title>
    <link rel="icon" type="image" href="./ASSETS/fav.png">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
    /* Custom Premium Dark Styles */
    :root {
        --primary: #0f172a;
        --secondary: #3b82f6;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --light: #1e293b;
        --dark: #020617;
        --purple: #8b5cf6;
        --glass-bg: rgba(15, 23, 42, 0.7);
        --glass-border: rgba(255, 255, 255, 0.08);
        --text-main: #f8fafc;
        --text-muted: #94a3b8;
    }

    body {
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        padding-top: 76px;
        background-color: var(--primary);
        color: var(--text-main);
    }

    /* Navigation */
    .navbar {
        background: var(--glass-bg) !important;
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--glass-border);
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
        padding: 15px 0;
        transition: all 0.3s;
    }

    .navbar-brand {
        font-weight: 700;
        color: var(--text-main) !important;
        font-size: 1.5rem;
    }

    .navbar-nav .nav-link {
        font-weight: 500;
        padding: 8px 15px;
        margin: 0 5px;
        border-radius: 8px;
        color: var(--text-main) !important;
        transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
        background: rgba(59, 130, 246, 0.15);
        color: var(--secondary) !important;
        transform: translateY(-1px);
    }

    .navbar-nav .nav-link.active {
        background: var(--secondary);
        color: #fff !important;
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
    }

    /* Hero Section */
    .hero-section {
        background: radial-gradient(circle at top right, #1e293b, #0f172a);
        padding: 100px 0;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(139,92,246,0.1) 0%, rgba(15,23,42,0) 50%);
        animation: pulse 15s infinite;
        z-index: 0;
    }

    .hero-section .container {
        position: relative;
        z-index: 1;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    /* Cards */
    .card {
        background: var(--light) !important;
        border: 1px solid var(--glass-border);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border-radius: 16px;
        overflow: hidden;
        color: var(--text-main) !important;
    }

    .card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 40px rgba(59, 130, 246, 0.15);
        border-color: rgba(59, 130, 246, 0.3);
    }

    .card-body .text-muted {
        color: var(--text-muted) !important;
    }

    /* Service Cards */
    .service-card {
        transition: all 0.3s ease;
        border: 1px solid var(--glass-border);
        height: 100%;
        background: var(--light) !important;
    }

    /* Buttons */
    .btn {
        border-radius: 8px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        letter-spacing: 0.5px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--secondary), var(--purple));
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        color: #fff;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #2563eb, #7c3aed);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        color: #fff;
    }

    .btn-outline-light {
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(5px);
        color: var(--text-main);
    }

    .btn-outline-light:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.4);
        transform: translateY(-3px);
        color: #fff;
    }

    /* Section Titles */
    .section-title {
        position: relative;
        padding-bottom: 15px;
        margin-bottom: 30px;
        display: inline-block;
        font-weight: 700;
        color: var(--text-main);
        letter-spacing: -0.5px;
    }

    .section-title:after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 60px;
        height: 4px;
        background: linear-gradient(90deg, var(--secondary), var(--purple));
        border-radius: 2px;
        box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
    }

    .text-center .section-title:after {
        left: 50%;
        transform: translateX(-50%);
    }

    /* Testimonial Cards */
    .testimonial-card {
        border-left: 4px solid var(--secondary) !important;
        background: var(--light) !important;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2) !important;
        color: var(--text-main);
    }

    .avatar-circle {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--secondary), var(--purple));
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    /* Course Cards */
    .course-card {
        height: 100%;
        border: 1px solid var(--glass-border);
        background: var(--light) !important;
        transition: all 0.3s;
    }

    .course-card:hover {
        border-color: var(--secondary);
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.15);
    }

    .course-card .card-footer {
        background: transparent !important;
        border-top: 1px solid var(--glass-border);
        padding: 15px;
    }

    /* Icon Wrapper */
    .icon-wrapper {
        background: rgba(59, 130, 246, 0.1);
        border-radius: 12px;
        padding: 20px;
        display: inline-block;
        margin-bottom: 20px;
        transition: all 0.3s;
        border: 1px solid rgba(59, 130, 246, 0.2);
    }

    .card:hover .icon-wrapper {
        transform: scale(1.1);
        background: rgba(59, 130, 246, 0.2);
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
    }

    /* Typography Utilities */
    .text-muted { color: var(--text-muted) !important; }
    h1, h2, h3, h4, h5, h6 { color: var(--text-main); }
    .bg-light { background-color: var(--light) !important; color: var(--text-main); }
    .bg-white { background-color: var(--light) !important; color: var(--text-main); }

    /* Purple color classes */
    .bg-purple { background-color: var(--purple) !important; }
    .text-purple { color: var(--purple) !important; }

    /* Footer */
    footer {
        background: var(--dark) !important;
        border-top: 1px solid var(--glass-border);
        color: var(--text-muted);
        padding: 60px 0 20px;
        margin: 0;
        width: 100%;
    }

    footer h5 {
        color: var(--text-main);
    }

    footer a {
        color: var(--text-muted);
        text-decoration: none;
        transition: color 0.3s;
    }

    footer a:hover {
        color: var(--secondary);
        text-decoration: none;
        text-shadow: 0 0 8px rgba(59, 130, 246, 0.5);
    }

    .forget { color: var(--danger); }

    .footer-bottom {
        border-top: 1px solid var(--glass-border);
        padding-top: 20px;
        margin-top: 40px;
    }

    .container-fluid {
        width: 100%;
        padding-right: var(--bs-gutter-x, 0.75rem);
        padding-left: var(--bs-gutter-x, 0.75rem);
        margin-right: auto;
        margin-left: auto;
    }

    footer .container-fluid { max-width: 100% !important; }

    /* Animation */
    .fade-in { animation: fadeIn 0.6s cubic-bezier(0.165, 0.84, 0.44, 1); }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Utility Classes */
    .rounded-lg { border-radius: 16px; }
    .shadow-sm { box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important; }
    .shadow-lg { box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3) !important; }

    /* Stats Counter */
    .stat-number {
        font-size: 3.8rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--secondary), var(--purple));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 30px rgba(139, 92, 246, 0.2);
    }

    /* Learning Methods Section */
    .learning-method-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 15px;
        transition: all 0.3s;
        background: var(--light);
        border: 1px solid var(--glass-border);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* Modal Styles */
    .modal-content {
        background: var(--light) !important;
        border-radius: 16px;
        border: 1px solid var(--glass-border);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
        color: var(--text-main) !important;
    }

    .modal-header {
        border-bottom: 1px solid var(--glass-border);
        padding: 25px 30px 15px;
    }
    
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }

    .modal-body {
        padding: 15px 30px 30px;
    }

    .nav-tabs {
        border-bottom: 2px solid var(--glass-border);
    }

    .nav-tabs .nav-link {
        border: none;
        border-radius: 8px 8px 0 0;
        padding: 12px 25px;
        font-weight: 500;
        color: var(--text-muted);
    }

    .nav-tabs .nav-link.active {
        background: transparent !important;
        color: var(--secondary) !important;
        border-bottom: 2px solid var(--secondary);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-section { padding: 80px 0 !important; }
        .display-4 { font-size: 2.2rem; }
        .btn-lg { padding: 10px 20px; font-size: 1rem; }
        .section-title { font-size: 1.8rem; }
        .stat-number { font-size: 2.8rem; }
        .navbar-nav { padding: 10px 0; background: var(--glass-bg); border-radius: 10px; margin-top: 10px; }
        .navbar-nav .nav-link { margin: 5px 10px; }
        .img-fluid { height: auto; max-height: 300px; }
    }

    @media (max-width: 576px) {
        .hero-section { padding: 60px 0 !important; }
        .display-4 { font-size: 1.8rem; }
        .stat-number { font-size: 2.2rem; }
    }

    .navbar-brand img {
        width: 50px;
        height: 50px;
        margin-right: 10px;
        filter: drop-shadow(0 0 8px rgba(255,255,255,0.2));
    }

    .img-fluid {
        height: auto;
        max-height: 400px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    }

    /* User dropdown */
    .dropdown-menu {
        background: var(--light) !important;
        border: 1px solid var(--glass-border);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        border-radius: 12px;
        padding: 10px;
        min-width: 200px;
    }
    
    .dropdown-item-text {
        color: var(--text-muted) !important;
    }

    .dropdown-item {
        color: var(--text-main) !important;
        padding: 8px 15px;
        border-radius: 6px;
        transition: all 0.3s;
    }

    .dropdown-item:hover {
        background: rgba(59, 130, 246, 0.15) !important;
        color: var(--secondary) !important;
    }
    
    .dropdown-divider {
        border-top-color: var(--glass-border);
    }

    /* Alert */
    .alert {
        border: 1px solid var(--glass-border);
        border-radius: 12px;
        padding: 15px 20px;
        background: var(--light);
        color: var(--text-main);
    }
    
    .alert-danger {
        background: rgba(239, 68, 68, 0.1) !important;
        border-color: rgba(239, 68, 68, 0.3) !important;
        color: #fca5a5 !important;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1) !important;
        border-color: rgba(16, 185, 129, 0.3) !important;
        color: #6ee7b7 !important;
    }

    /* Form controls */
    .form-control,
    .form-select {
        border-radius: 8px;
        padding: 12px 15px;
        background-color: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--glass-border);
        color: var(--text-main);
        transition: all 0.3s;
    }

    .form-control:focus,
    .form-select:focus {
        background-color: rgba(255, 255, 255, 0.08);
        border-color: var(--secondary);
        box-shadow: 0 0 0 0.25rem rgba(59, 130, 246, 0.25);
        color: var(--text-main);
    }
    
    .form-control::placeholder {
        color: var(--text-muted);
    }

    /* Badges */
    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    /* Progress bars */
    .progress {
        height: 8px;
        border-radius: 4px;
        background: rgba(255, 255, 255, 0.1);
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 4px;
        background: linear-gradient(90deg, var(--secondary), var(--purple));
    }

    /* Tooltips */
    .tooltip-inner {
        background: var(--dark);
        color: var(--text-main);
        border: 1px solid var(--glass-border);
        border-radius: 6px;
        padding: 8px 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    
    .bs-tooltip-top .tooltip-arrow::before {
        border-top-color: var(--glass-border);
    }
    /* ═══ FLOATING ISLAND HEADER ═══ */
    body { padding-top: 90px; }

    .site-header {
        position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
        padding: 14px 24px;
        transition: all 0.4s ease;
    }
    .site-header.scrolled { padding: 8px 24px; }

    .header-inner {
        max-width: 1280px; margin: 0 auto;
        display: flex; align-items: center; justify-content: space-between;
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        padding: 10px 20px 10px 16px;
        box-shadow: 0 8px 40px rgba(0,0,0,0.4), 0 0 0 1px rgba(59,130,246,0.05);
        transition: all 0.4s ease;
    }
    .site-header.scrolled .header-inner {
        border-radius: 12px;
        box-shadow: 0 12px 50px rgba(0,0,0,0.55);
    }

    /* Brand */
    .header-brand {
        display: flex; align-items: center; gap: 10px;
        text-decoration: none; flex-shrink: 0;
    }
    .brand-logo-wrap {
        width: 36px; height: 36px; border-radius: 10px;
        background: linear-gradient(135deg, rgba(59,130,246,0.2), rgba(139,92,246,0.2));
        border: 1px solid rgba(59,130,246,0.25);
        display: flex; align-items: center; justify-content: center;
        overflow: hidden;
    }
    .brand-logo-wrap img { width: 28px; height: 28px; object-fit: contain; }
    .brand-name {
        font-size: 1rem; font-weight: 700; color: #f8fafc;
        letter-spacing: -0.3px;
    }
    .brand-name em { font-style: normal; color: var(--secondary); }

    /* Center pill nav */
    .pill-nav {
        display: flex; align-items: center;
        background: rgba(255,255,255,0.04);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 50px;
        padding: 4px;
        gap: 2px;
    }
    .pill-link {
        color: rgba(248,250,252,0.65);
        text-decoration: none;
        font-size: 0.82rem;
        font-weight: 500;
        padding: 6px 16px;
        border-radius: 50px;
        transition: all 0.25s ease;
        white-space: nowrap;
        position: relative;
    }
    .pill-link:hover { color: #f8fafc; background: rgba(255,255,255,0.06); }
    .pill-link.active {
        color: #fff;
        background: linear-gradient(135deg, rgba(59,130,246,0.35), rgba(139,92,246,0.25));
        border: 1px solid rgba(59,130,246,0.3);
        box-shadow: 0 2px 12px rgba(59,130,246,0.2);
    }

    /* Right actions */
    .header-actions { display: flex; align-items: center; gap: 8px; flex-shrink: 0; }

    .btn-ghost-nav {
        color: rgba(248,250,252,0.75); text-decoration: none;
        font-size: 0.82rem; font-weight: 500;
        padding: 7px 16px; border-radius: 50px;
        border: 1px solid rgba(255,255,255,0.1);
        transition: all 0.25s;
    }
    .btn-ghost-nav:hover { color: #fff; background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.2); }

    .btn-glow-nav {
        color: #fff; text-decoration: none;
        font-size: 0.82rem; font-weight: 600;
        padding: 7px 18px; border-radius: 50px;
        background: linear-gradient(135deg, var(--secondary), var(--purple));
        box-shadow: 0 4px 15px rgba(59,130,246,0.35);
        transition: all 0.3s;
        white-space: nowrap;
    }
    .btn-glow-nav:hover { transform: translateY(-1px); box-shadow: 0 6px 25px rgba(59,130,246,0.5); color: #fff; }

    /* User pill */
    .user-pill {
        display: flex; align-items: center; gap: 8px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 50px; padding: 5px 14px 5px 5px;
        color: #f8fafc; font-size: 0.82rem; font-weight: 500;
        cursor: pointer; transition: all 0.25s;
    }
    .user-pill:hover { background: rgba(255,255,255,0.1); border-color: rgba(59,130,246,0.3); }
    .user-pill-avatar {
        width: 28px; height: 28px; border-radius: 50%;
        background: linear-gradient(135deg, var(--secondary), var(--purple));
        display: flex; align-items: center; justify-content: center;
        font-size: 0.7rem; font-weight: 800; color: #fff;
    }
    .user-pill-caret { font-size: 0.65rem; opacity: 0.6; }

    /* Mobile hamburger */
    .mobile-menu-btn {
        display: none; flex-direction: column; gap: 5px;
        background: none; border: 1px solid rgba(255,255,255,0.12);
        border-radius: 8px; padding: 8px; cursor: pointer;
    }
    .mobile-menu-btn span { display: block; width: 18px; height: 2px; background: #f8fafc; border-radius: 2px; transition: all 0.3s; }

    /* Mobile nav drawer (Offcanvas) */
    .mobile-nav-backdrop {
        position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
        background: rgba(0,0,0,0.6); backdrop-filter: blur(4px);
        z-index: 1040; opacity: 0; visibility: hidden; transition: all 0.3s ease-in-out;
    }
    .mobile-nav-backdrop.show { opacity: 1; visibility: visible; }
    
    .mobile-nav {
        position: fixed; top: 0; right: -320px; width: 300px; height: 100vh;
        background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
        border-left: 1px solid rgba(255,255,255,0.05);
        padding: 30px 25px;
        display: flex; flex-direction: column; gap: 8px;
        z-index: 1050; transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .mobile-nav.open { transform: translateX(-320px); }
    .mobile-link {
        color: rgba(248,250,252,0.75); text-decoration: none;
        padding: 12px 16px; border-radius: 12px;
        font-size: 1.05rem; font-weight: 500;
        transition: all 0.2s; display: flex; align-items: center;
    }
    .mobile-link:hover, .mobile-link.active { 
        color: #fff; background: rgba(59,130,246,0.15); transform: translateX(5px); 
    }

    @media (max-width: 991px) {
        .site-header { 
            position: fixed !important; 
            top: 0 !important; 
            left: 0 !important; 
            right: 0 !important;
            width: 100% !important;
            padding: 0 !important;
            z-index: 9999 !important;
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(15px) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
            transition: none !important;
        }
        .header-inner { 
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
            padding: 10px 15px !important;
            border-radius: 0 !important;
            max-width: 100% !important;
        }
        .pill-nav { display: none !important; }
        .btn-ghost-nav, .btn-glow-nav { display: none !important; }
        .user-pill .user-pill-name { display: none !important; }
        .mobile-menu-btn { display: flex !important; }
        body { padding-top: 70px !important; }
    }
    @media (min-width: 992px) {
        .mobile-nav { display: none !important; }
        .mobile-menu-btn { display: none !important; }
    }

    /* ═══ HERO ═══ */
    .hero-glow { position: absolute; border-radius: 50%; filter: blur(80px); pointer-events: none; }
    .hero-glow-1 { width: 500px; height: 500px; background: rgba(59,130,246,0.12); top: -100px; right: -100px; }
    .hero-glow-2 { width: 400px; height: 400px; background: rgba(139,92,246,0.1); bottom: -50px; left: -50px; }

    .hero-headline { font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 800; color: var(--text-main); line-height: 1.15; letter-spacing: -1px; margin-bottom: 20px; }
    .hero-accent { background: linear-gradient(135deg, var(--secondary), var(--purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero-sub { font-size: 1.1rem; color: var(--text-muted); line-height: 1.7; margin-bottom: 30px; max-width: 540px; }
    .hero-tag-row { display: flex; flex-wrap: wrap; gap: 10px; }
    .hero-tag { background: rgba(59,130,246,0.12); border: 1px solid rgba(59,130,246,0.25); color: var(--secondary); border-radius: 50px; padding: 5px 14px; font-size: 0.8rem; font-weight: 600; }
    .hero-cta-row { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 30px; }
    .hero-stats-row { display: flex; align-items: center; flex-wrap: wrap; gap: 16px; }
    .hero-stat { display: flex; flex-direction: column; }
    .hero-stat-num { font-size: 1.6rem; font-weight: 800; background: linear-gradient(135deg, var(--secondary), var(--purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .hero-stat-lbl { font-size: 0.72rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
    .hero-stat-div { width: 1px; height: 36px; background: var(--glass-border); }

    /* Hero Logo Card */
    .hero-logo-card { position: relative; display: inline-block; padding: 40px; background: rgba(30,41,59,0.6); border: 1px solid var(--glass-border); border-radius: 24px; backdrop-filter: blur(12px); box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
    .hero-logo-glow { position: absolute; inset: -30px; background: radial-gradient(circle, rgba(59,130,246,0.15), transparent 70%); border-radius: 50%; pointer-events: none; }
    .hero-logo-img { width: 140px; height: 140px; object-fit: contain; filter: drop-shadow(0 0 20px rgba(59,130,246,0.4)); border-radius: 0; max-height: none; box-shadow: none; }
    .hero-logo-brand { font-size: 1.6rem; font-weight: 800; color: var(--text-main); margin-top: 16px; line-height: 1.2; }
    .hero-logo-brand span { display: block; font-size: 1rem; color: var(--text-muted); font-weight: 500; }
    .hero-badge-row { display: flex; flex-wrap: wrap; gap: 8px; justify-content: center; }
    .hero-badge { background: rgba(255,255,255,0.06); border: 1px solid var(--glass-border); border-radius: 50px; padding: 4px 12px; font-size: 0.75rem; color: var(--text-muted); }

    /* ═══ BENTO GRID ═══ */
    .bento-grid { display: grid; grid-template-columns: repeat(3, 1fr); grid-template-rows: auto auto; gap: 20px; }
    .bento-card { background: var(--light); border: 1px solid var(--glass-border); border-radius: 20px; padding: 32px; position: relative; overflow: hidden; transition: all 0.4s ease; }
    .bento-card::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at top left, rgba(59,130,246,0.05), transparent 60%); }
    .bento-card:hover { border-color: rgba(59,130,246,0.4); transform: translateY(-4px); box-shadow: 0 20px 40px rgba(59,130,246,0.1); }
    .bento-large { grid-column: span 2; }
    .bento-accent { background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(139,92,246,0.1)); border-color: rgba(59,130,246,0.3); }
    .bento-highlight { background: linear-gradient(135deg, rgba(139,92,246,0.15), rgba(59,130,246,0.08)); border-color: rgba(139,92,246,0.3); }
    .bento-small { }
    .bento-icon { font-size: 2.2rem; margin-bottom: 16px; background: linear-gradient(135deg, var(--secondary), var(--purple)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .bento-card h3 { font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 10px; }
    .bento-card p { color: var(--text-muted); font-size: 0.9rem; line-height: 1.6; margin-bottom: 16px; }
    .bento-link { color: var(--secondary); font-weight: 600; font-size: 0.85rem; text-decoration: none; transition: gap 0.3s; display: inline-flex; align-items: center; gap: 6px; }
    .bento-link:hover { color: var(--purple); gap: 10px; }
    .bento-badge { position: absolute; top: 20px; right: 20px; background: linear-gradient(135deg, var(--secondary), var(--purple)); color: #fff; font-size: 0.7rem; font-weight: 700; padding: 4px 10px; border-radius: 50px; }

    /* ═══ TIMELINE ═══ */
    .timeline { position: relative; padding-left: 30px; }
    .timeline::before { content: ''; position: absolute; left: 10px; top: 0; bottom: 0; width: 2px; background: linear-gradient(180deg, var(--secondary), var(--purple), rgba(139,92,246,0)); }
    .timeline-item { position: relative; margin-bottom: 36px; }
    .timeline-dot { position: absolute; left: -26px; top: 6px; width: 14px; height: 14px; border-radius: 50%; border: 2px solid var(--primary); box-shadow: 0 0 10px rgba(59,130,246,0.5); }
    .timeline-content { background: var(--light); border: 1px solid var(--glass-border); border-radius: 14px; padding: 20px 24px; transition: all 0.3s; }
    .timeline-content:hover { border-color: rgba(59,130,246,0.3); transform: scale(1.02); }
    .timeline-content h5 { color: var(--text-main); margin-bottom: 6px; font-weight: 600; }
    .timeline-badge { display: inline-block; background: var(--secondary); color: #fff; font-size: 0.7rem; font-weight: 700; padding: 2px 8px; border-radius: 50px; margin-bottom: 8px; }

    @media (max-width: 768px) {
        .bento-grid { grid-template-columns: 1fr; }
        .bento-large { grid-column: span 1; }
        .hero-stats-row { gap: 10px; }
        .hero-logo-card { padding: 24px; }
        .hero-logo-img { width: 90px; height: 90px; }
    }
    </style>
</head>

<body>
    <!-- Staffing Request Modal (Super UI) -->
    <div class="modal fade" id="staffingModal" tabindex="-1" aria-hidden="true" style="z-index: 9999;">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content glass-card">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-white"><i class="bi bi-people-fill me-2 text-primary"></i>Request Staffing Services</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-4">Provide your organization's details and staffing requirements. Our talent acquisition experts will shortlist the best candidates for you within 48 hours.</p>
                    <form id="staffingForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="auth-form-floating mb-3">
                                    <input type="text" class="form-control" name="company_name" id="staffingCompany" placeholder=" " required>
                                    <i class="bi bi-building auth-icon"></i>
                                    <label for="staffingCompany">Company Name</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="auth-form-floating mb-3">
                                    <input type="text" class="form-control" name="contact_person" id="staffingContact" placeholder=" " required>
                                    <i class="bi bi-person auth-icon"></i>
                                    <label for="staffingContact">Contact Person</label>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="auth-form-floating mb-3">
                                    <input type="email" class="form-control" name="email" id="staffingEmail" placeholder=" " required>
                                    <i class="bi bi-envelope auth-icon"></i>
                                    <label for="staffingEmail">Work Email</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="auth-form-floating mb-3">
                                    <input type="tel" class="form-control" name="phone" id="staffingPhone" placeholder=" " required>
                                    <i class="bi bi-telephone auth-icon"></i>
                                    <label for="staffingPhone">Contact Number</label>
                                </div>
                            </div>
                        </div>
                        <div class="auth-form-floating mb-3">
                            <textarea class="form-control" name="needs" id="staffingNeeds" placeholder=" " style="height: 100px;" required></textarea>
                            <i class="bi bi-chat-left-text auth-icon"></i>
                            <label for="staffingNeeds">Staffing Requirements (Roles, Skills, Qualifications)</label>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="auth-form-floating mb-3">
                                    <input type="number" class="form-control" name="positions" id="staffingPositions" min="1" placeholder=" " required>
                                    <i class="bi bi-hash auth-icon"></i>
                                    <label for="staffingPositions">Number of Positions</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="auth-form-floating mb-4">
                                    <select class="form-select" name="urgency" id="staffingUrgency" required>
                                        <option value="" disabled selected hidden></option>
                                        <option value="immediate">Immediate (Within 1 week)</option>
                                        <option value="urgent">Urgent (1-2 weeks)</option>
                                        <option value="standard">Standard (2-4 weeks)</option>
                                        <option value="flexible">Flexible (1+ months)</option>
                                    </select>
                                    <i class="bi bi-lightning auth-icon"></i>
                                    <label for="staffingUrgency">Urgency</label>
                                </div>
                            </div>
                        </div>
                        <div id="staffingMessage" class="alert mb-3" style="display: none;"></div>
                        <button type="submit" class="btn btn-auth-submit w-100 py-3 rounded-3">
                            Submit Request <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ FLOATING ISLAND NAVBAR ═══ -->
    <header class="site-header" id="mainNav">
        <div class="header-inner">
            <!-- Brand -->
            <a class="header-brand" href="?page=home">
                <div class="brand-logo-wrap">
                    <img src="./ASSETS/fav.png" alt="Aspironet">
                </div>
                <span class="brand-name">Aspironet <em>Solutions</em></span>
            </a>

            <!-- Center pill nav -->
            <nav class="pill-nav" id="pillNav">
                <a class="pill-link <?php echo $page == 'home' ? 'active' : ''; ?>" href="?page=home">Home</a>
                <a class="pill-link <?php echo $page == 'about' ? 'active' : ''; ?>" href="?page=about">About</a>
                <a class="pill-link <?php echo $page == 'services' ? 'active' : ''; ?>" href="?page=services">Services</a>
                <a class="pill-link <?php echo $page == 'training' ? 'active' : ''; ?>" href="?page=training">Training</a>
                <a class="pill-link <?php echo $page == 'staffing' ? 'active' : ''; ?>" href="?page=staffing">Staffing</a>
            </nav>

            <!-- Right actions -->
            <div class="header-actions">
                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <div class="dropdown">
                    <button class="user-pill" data-bs-toggle="dropdown">
                        <span class="user-pill-avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></span>
                        <span class="user-pill-name"><?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?></span>
                        <i class="bi bi-chevron-down user-pill-caret"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted"><?php echo htmlspecialchars($_SESSION['user_email']); ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#" onclick="viewProfile()"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#" onclick="viewMyCourses()"><i class="bi bi-book me-2"></i>My Courses</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="#" onclick="logout()"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
                <?php else: ?>
                <a class="btn-ghost-nav" href="#" data-bs-toggle="modal" data-bs-target="#authModal">Sign In</a>
                <a class="btn-glow-nav" href="#" data-bs-toggle="modal" data-bs-target="#authModal">
                    Get Started <i class="bi bi-arrow-right ms-1"></i>
                </a>
                <?php endif; ?>
                <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true && !(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true)): ?>
                <a class="btn btn-warning btn-sm px-3 ms-2" href="admin_dashboard.php"><i class="bi bi-shield-lock me-1"></i>Admin</a>
                <?php endif; ?>

                <!-- Mobile hamburger -->
                <button class="mobile-menu-btn" id="mobileMenuBtn" onclick="toggleMobileNav()">
                    <span></span><span></span><span></span>
                </button>
            </div>
        </div>

    </header>

    <!-- Offcanvas Mobile Nav & Backdrop -->
    <div class="mobile-nav-backdrop" id="mobileNavBackdrop" onclick="toggleMobileNav()"></div>
    <div class="mobile-nav" id="mobileNav">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-light border-opacity-10">
            <h5 class="text-white mb-0 fw-bold">Menu</h5>
            <button type="button" class="btn-close btn-close-white" onclick="toggleMobileNav()" aria-label="Close"></button>
        </div>
        <a class="mobile-link <?php echo $page == 'home' ? 'active' : ''; ?>" href="?page=home"><i class="bi bi-house-door me-2"></i>Home</a>
        <a class="mobile-link <?php echo $page == 'about' ? 'active' : ''; ?>" href="?page=about"><i class="bi bi-info-circle me-2"></i>About</a>
        <a class="mobile-link <?php echo $page == 'services' ? 'active' : ''; ?>" href="?page=services"><i class="bi bi-grid me-2"></i>Services</a>
        <a class="mobile-link <?php echo $page == 'training' ? 'active' : ''; ?>" href="?page=training"><i class="bi bi-mortarboard me-2"></i>Training</a>
        <a class="mobile-link <?php echo $page == 'staffing' ? 'active' : ''; ?>" href="?page=staffing"><i class="bi bi-people me-2"></i>Staffing</a>
        <div class="mt-4">
            <?php if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']): ?>
            <a href="#" class="btn btn-primary w-100 py-2 rounded-3" data-bs-toggle="modal" data-bs-target="#authModal" onclick="toggleMobileNav()">Get Started</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($page == 'home'): ?>
    <!-- ═══ HERO: Logo Left, Text Right ═══ -->
    <section class="hero-section">
        <div class="hero-glow hero-glow-1"></div>
        <div class="hero-glow hero-glow-2"></div>
        <div class="container py-5">
            <div class="row align-items-center g-5">
                <!-- LEFT: Logo Visual -->
                <div class="col-lg-5 text-center">
                    <div class="hero-logo-card">
                        <div class="hero-logo-glow"></div>
                        <img src="./ASSETS/fav.png" alt="Aspironet" class="hero-logo-img">
                        <div class="hero-logo-brand">Aspironet<span>Solutions</span></div>
                        <div class="hero-badge-row mt-4">
                            <span class="hero-badge"><i class="bi bi-patch-check-fill me-1"></i>Trusted Since 2010</span>
                            <span class="hero-badge"><i class="bi bi-award-fill me-1"></i>Expert Trainers</span>
                        </div>
                    </div>
                </div>
                <!-- RIGHT: Copy -->
                <div class="col-lg-7">
                    <div class="hero-tag-row mb-4">
                        <span class="hero-tag"><i class="bi bi-mortarboard me-1"></i>ILT & VILT</span>
                        <span class="hero-tag"><i class="bi bi-cloud me-1"></i>Cloud Labs</span>
                        <span class="hero-tag"><i class="bi bi-briefcase me-1"></i>Staffing</span>
                    </div>
                    <h1 class="hero-headline text-start">Unlock Your <span class="hero-accent">Full Potential</span><br>with Expert-Led Training</h1>
                    <p class="hero-sub text-start">We don't just teach — we transform careers. Aspironet Solutions delivers industry-aligned tech training, enterprise workforce programs, and precision talent placement to help you thrive in the digital age.</p>
                    <div class="hero-cta-row justify-content-start">
                        <a href="?page=training" class="btn btn-primary btn-lg px-5"><i class="bi bi-play-circle me-2"></i>Start Learning</a>
                        <a href="?page=staffing" class="btn btn-outline-light btn-lg px-4"><i class="bi bi-handshake me-2"></i>Hire Talent</a>
                    </div>
                    <div class="hero-stats-row justify-content-start mt-4">
                        <div class="hero-stat"><span class="hero-stat-num">500+</span><span class="hero-stat-lbl">Trained</span></div>
                        <div class="hero-stat-div"></div>
                        <div class="hero-stat"><span class="hero-stat-num">50+</span><span class="hero-stat-lbl">Clients</span></div>
                        <div class="hero-stat-div"></div>
                        <div class="hero-stat"><span class="hero-stat-num">98%</span><span class="hero-stat-lbl">Placement</span></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ BENTO SERVICES ═══ -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Powering Careers. Transforming Organisations.</h2>
                <p class="text-muted">Everything you need — from world-class skill training to precision talent placement — all under one roof</p>
            </div>
            <div class="bento-grid">
                <div class="bento-card bento-large">
                    <div class="bento-icon"><i class="bi bi-code-slash"></i></div>
                    <h3>Technology & Corporate Training</h3>
                    <p>From Full Stack Development to Cloud Computing & Generative AI — our expert-led programs are built around real industry demands, not textbooks. Land your dream role faster.</p>
                    <a href="?page=training" class="bento-link">Explore All Programs <i class="bi bi-arrow-right"></i></a>
                    <div class="bento-badge">Most Popular</div>
                </div>
                <div class="bento-card bento-accent">
                    <div class="bento-icon"><i class="bi bi-people-fill"></i></div>
                    <h3>Staffing & Talent Acquisition</h3>
                    <p>Stop spending months searching. We deliver pre-vetted, high-calibre tech professionals — matched to your culture, ready to contribute immediately.</p>
                    <a href="?page=staffing" class="bento-link">Hire Top Talent <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="bento-card bento-small">
                    <div class="bento-icon"><i class="bi bi-cloud-check"></i></div>
                    <h3>Live Cloud Labs</h3>
                    <p>Practice on real cloud infrastructure — not simulations. Build actual skills employers demand, in scalable, collaborative lab environments.</p>
                </div>
                <div class="bento-card bento-small bento-highlight">
                    <div class="bento-icon"><i class="bi bi-graph-up-arrow"></i></div>
                    <h3>Workforce Up-Skilling</h3>
                    <p>Equip your teams with tomorrow's capabilities today — custom-designed upskilling programs aligned to your business strategy.</p>
                </div>
                <div class="bento-card bento-small">
                    <div class="bento-icon"><i class="bi bi-award"></i></div>
                    <h3>Certification Mastery</h3>
                    <p>Achieve globally recognised credentials in AWS, Azure, PMP & more — with structured prep, mock exams, and expert guidance.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ LEARNING METHODS: Vertical Timeline ═══ -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-title">The Aspironet Learning Difference</h2>
                    <p class="lead mb-4 text-muted">We don't lecture — we immerse. Every session is engineered using proven pedagogical methods that drive deep understanding, lasting retention, and real-world readiness.</p>
                    <div class="card p-4 mt-4" style="background: linear-gradient(135deg,rgba(59,130,246,0.1),rgba(139,92,246,0.1)); border: 1px solid rgba(59,130,246,0.2);">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-clock-history text-primary fs-2"></i>
                            <div>
                                <h5 class="mb-1" style="color:var(--text-main)">Lifetime Content Access</h5>
                                <p class="mb-0 small text-muted">Our methods ensure knowledge stays beyond the classroom — turning learning into practical, lasting skills.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background: var(--secondary);"></div>
                            <div class="timeline-content">
                                <span class="timeline-badge">01</span>
                                <h5>Instructor Led Training (ILT)</h5>
                                <p class="text-muted mb-0">Classroom-style sessions with expert instructors for real-time guidance, Q&A, and hands-on demonstrations.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background: var(--success);"></div>
                            <div class="timeline-content">
                                <span class="timeline-badge" style="background: var(--success);">02</span>
                                <h5>Virtual ILT (VILT)</h5>
                                <p class="text-muted mb-0">Live online sessions with interactive virtual classrooms — full engagement without geographical limits.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background: var(--warning);"></div>
                            <div class="timeline-content">
                                <span class="timeline-badge" style="background: var(--warning);">03</span>
                                <h5>Blended Learning</h5>
                                <p class="text-muted mb-0">Best of both worlds — self-paced online modules combined with live instructor sessions for maximum flexibility.</p>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot" style="background: var(--purple);"></div>
                            <div class="timeline-content">
                                <span class="timeline-badge" style="background: var(--purple);">04</span>
                                <h5>Webinars & Seminars</h5>
                                <p class="text-muted mb-0">Industry insight sessions covering the latest trends, tools, and best practices from domain leaders.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ FEATURED COURSES ═══ -->
    <section class="py-5" style="background: rgba(255,255,255,0.02);">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">In-Demand Training Programs</h2>
                <p class="text-muted">Career-defining courses — crafted with industry leaders, delivered by expert practitioners</p>
            </div>
            <div class="row g-4">
                <?php
                $conn = new mysqli("localhost", "root", "", "aspironet_db");
                if ($conn->connect_error) {
                    $courses = [
                        ['id' => 1, 'title' => 'Full Stack Development', 'category' => 'Technology', 'duration' => '12 Weeks', 'mode' => 'Online', 'price' => 499.99, 'description' => 'Learn full stack web development'],
                        ['id' => 2, 'title' => 'Data Science & AI', 'category' => 'Technology', 'duration' => '16 Weeks', 'mode' => 'Hybrid', 'price' => 599.99, 'description' => 'Master data science and AI'],
                        ['id' => 3, 'title' => 'Cloud Computing (AWS/Azure)', 'category' => 'Technology', 'duration' => '10 Weeks', 'mode' => 'Online', 'price' => 449.99, 'description' => 'Cloud computing certification'],
                        ['id' => 4, 'title' => 'Leadership Excellence', 'category' => 'Corporate', 'duration' => '6 Weeks', 'mode' => 'Offline', 'price' => 399.99, 'description' => 'Leadership development program'],
                    ];
                } else {
                    $sql = "SELECT * FROM courses WHERE status='active' ORDER BY created_at DESC LIMIT 4";
                    $result = $conn->query($sql);
                    if ($result && $result->num_rows > 0) {
                        $courses = [];
                        while($row = $result->fetch_assoc()) { $courses[] = $row; }
                    } else {
                        $courses = [
                            ['id' => 1, 'title' => 'Full Stack Development', 'category' => 'Technology', 'duration' => '12 Weeks', 'mode' => 'Online', 'price' => 499.99, 'description' => 'Learn full stack web development'],
                            ['id' => 2, 'title' => 'Data Science & AI', 'category' => 'Technology', 'duration' => '16 Weeks', 'mode' => 'Hybrid', 'price' => 599.99, 'description' => 'Master data science and AI'],
                            ['id' => 3, 'title' => 'Cloud Computing (AWS/Azure)', 'category' => 'Technology', 'duration' => '10 Weeks', 'mode' => 'Online', 'price' => 449.99, 'description' => 'Cloud computing certification'],
                            ['id' => 4, 'title' => 'Leadership Excellence', 'category' => 'Corporate', 'duration' => '6 Weeks', 'mode' => 'Offline', 'price' => 399.99, 'description' => 'Leadership development program'],
                        ];
                    }
                    $conn->close();
                }
                foreach ($courses as $course) { ?>
                <div class="col-md-3 col-sm-6">
                    <div class="card course-card h-100">
                        <div class="card-body p-4">
                            <span class="badge bg-primary mb-3"><?php echo htmlspecialchars($course['category']); ?></span>
                            <h5 class="card-title mb-3"><?php echo htmlspecialchars($course['title']); ?></h5>
                            <div class="d-flex flex-column gap-1 mb-3">
                                <small class="text-muted"><i class="bi bi-clock me-2"></i><?php echo htmlspecialchars($course['duration']); ?></small>
                                <small class="text-muted"><i class="bi bi-laptop me-2"></i><?php echo htmlspecialchars($course['mode']); ?></small>
                                <?php if(isset($course['price'])): ?>
                                <small class="text-muted"><i class="bi bi-tag me-2"></i>$<?php echo number_format($course['price'], 2); ?></small>
                                <?php endif; ?>
                            </div>
                            <?php if(isset($course['description'])): ?>
                            <p class="card-text small text-muted"><?php echo substr(htmlspecialchars($course['description']), 0, 80); ?>...</p>
                            <?php endif; ?>
                        </div>
                        <div class="card-footer">
                            <?php if ($logged_in): ?>
                            <a href="#" class="btn btn-sm btn-primary w-100" onclick="enrollCourse(<?php echo $course['id']; ?>, '<?php echo addslashes($course['title']); ?>')">
                                <i class="bi bi-mortarboard me-1"></i>Enroll Now
                            </a>
                            <?php else: ?>
                            <a href="#" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#authModal">
                                <i class="bi bi-lock me-1"></i>Sign In to Enroll
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="text-center mt-5">
                <a href="?page=training" class="btn btn-primary btn-lg px-5">View All Courses <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </section>

    <!-- ═══ TESTIMONIALS ═══ -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Life-Changing Results, Every Time</h2>
                <p class="text-muted">Don't take our word for it — hear directly from the professionals we've helped launch and accelerate their careers</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card p-4 h-100">
                        <div class="d-flex mb-3"><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning"></i></div>
                        <p class="mb-4">"The Full Stack Development course completely changed my career trajectory. I landed a job at a tech startup within 2 weeks of completing the program!"</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-circle">JS</div>
                            <div><h6 class="mb-0">John Smith</h6><small class="text-muted">Software Engineer</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card p-4 h-100">
                        <div class="d-flex mb-3"><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning"></i></div>
                        <p class="mb-4">"Excellent instructors and genuinely hands-on projects. The Data Science course gave me practical, job-ready skills I use every single day."</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-circle">SJ</div>
                            <div><h6 class="mb-0">Sarah Johnson</h6><small class="text-muted">Data Analyst</small></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card p-4 h-100">
                        <div class="d-flex mb-3"><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning me-1"></i><i class="bi bi-star-fill text-warning"></i></div>
                        <p class="mb-4">"Sent my entire team for Leadership Excellence training. The productivity gains and ROI have been remarkable across every department."</p>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-circle">MR</div>
                            <div><h6 class="mb-0">Michael Roberts</h6><small class="text-muted">IT Manager</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    <?php elseif ($page == 'about'): ?>
    <!-- About Us Page Content -->
    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="hero-glow hero-glow-1"></div>
        <div class="container text-center" style="padding-top: 60px; padding-bottom: 60px;">
            <div class="hero-tag-row justify-content-center mb-4">
                <span class="hero-tag"><i class="bi bi-calendar3 me-1"></i>Est. 2010</span>
                <span class="hero-tag"><i class="bi bi-geo-alt me-1"></i>Pan-India Presence</span>
            </div>
            <h1 class="hero-headline" style="font-size: clamp(2rem,4vw,3rem);">The Story Behind <span class="hero-accent">Aspironet Solutions</span></h1>
            <p class="hero-sub mx-auto" style="max-width:600px;">A decade of transforming raw ambition into extraordinary careers — one learner, one team, one breakthrough at a time.</p>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Built to Bridge the Gap</h2>
                    <p class="lead mb-4">Aspironet Solutions was born from a simple but powerful observation — the world's fastest-growing industries were desperate for talent that the traditional education system simply couldn't produce fast enough.</p>
                    <p class="mb-4">We built an alternative: an immersive, industry-first learning ecosystem where every curriculum is co-designed with technology leaders, every instructor is a seasoned practitioner, and every graduate leaves equipped — not just certified.</p>
                    <p class="mb-4">Today, Aspironet is the trusted growth partner for 500+ professionals and 50+ enterprises across India — from ambitious freshers targeting their first tech role, to Fortune-500 teams reskilling at scale.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="?page=services" class="btn btn-primary">Explore Our Services</a>
                        <a href="?page=training" class="btn btn-outline-primary">Browse Courses</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="./ASSETS/about.webp" alt="Our Story" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-5">
                            <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" class="text-primary fs-1" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                                    <path d="M8 13A5 5 0 1 1 8 3a5 5 0 0 1 0 10zm0 1A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/>
                                    <path d="M8 11A3 3 0 1 1 8 5a3 3 0 0 1 0 6zm0 1A4 4 0 1 0 8 4a4 4 0 0 0 0 8z"/>
                                    <path d="M9.5 8a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                    <path fill="none" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" d="M15.5 0.5 L8.5 7.5 M12 7.5 H8.5 V4 M15 3 L13 1 M14 4 L12 2"/>
                                </svg>
                            </div>
                            <h3 class="h2 mb-4">Our Mission</h3>
                            <p class="text-muted fs-5">To make world-class technology education genuinely accessible — and to build the bridges that turn ambition into thriving, high-impact digital careers.</p>
                            <ul class="list-unstyled mt-4">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Deliver industry-first, outcome-driven education</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Close the gap between academia and real-world demands</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Champion continuous learning as a lifelong practice</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Build diverse, future-ready tech talent communities</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-5">
                            <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-4">
                                <i class="bi bi-eye text-success fs-1"></i>
                            </div>
                            <h3 class="h2 mb-4">Our Vision</h3>
                            <p class="text-muted fs-5">To be the defining force in transformative learning — the organisation that makes every individual and every enterprise unstoppable in the digital economy.</p>
                            <ul class="list-unstyled mt-4">
                                <li class="mb-2"><i class="bi bi-star-fill text-warning me-2"></i>Redefine the standard of tech education globally</li>
                                <li class="mb-2"><i class="bi bi-star-fill text-warning me-2"></i>Create measurable, lasting impact through every learning journey</li>
                                <li class="mb-2"><i class="bi bi-star-fill text-warning me-2"></i>Pioneer pedagogy that makes learning faster, deeper, stickier</li>
                                <li class="mb-2"><i class="bi bi-star-fill text-warning me-2"></i>Build self-sustaining talent ecosystems for the next decade</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">What We Stand For</h2>
                    <p class="text-muted">The non-negotiable principles that shape every decision, every course, every hire we make</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-heart-fill text-primary fs-1"></i>
                        </div>
                        <h4 class="h4 mb-3">Learner First, Always</h4>
                        <p class="text-muted">Every course we design, every instructor we hire, every tool we deploy — all optimised for one thing: your breakthrough moment.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-shield-check text-success fs-1"></i>
                        </div>
                        <h4 class="h4 mb-3">Uncompromising Excellence</h4>
                        <p class="text-muted">We raise the bar on content quality, instructor expertise, and learning outcomes — because mediocre training produces mediocre results.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-wrapper bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-people-fill text-warning fs-1"></i>
                        </div>
                        <h4 class="h4 mb-3">Partnership Over Transaction</h4>
                        <p class="text-muted">We invest in long-term relationships — your success is our success, and we measure ourselves by the careers we've built together.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->


    <?php elseif ($page == 'services'): ?>
    <!-- Our Services Page Content -->
    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="hero-glow hero-glow-2"></div>
        <div class="container text-center" style="padding-top: 60px; padding-bottom: 60px;">
            <div class="hero-tag-row justify-content-center mb-4">
                <span class="hero-tag"><i class="bi bi-lightning-charge me-1"></i>End-to-End Solutions</span>
                <span class="hero-tag"><i class="bi bi-building me-1"></i>Enterprise Ready</span>
            </div>
            <h1 class="hero-headline" style="font-size: clamp(2rem,4vw,3rem);">Solutions That <span class="hero-accent">Drive Real Growth</span></h1>
            <p class="hero-sub mx-auto" style="max-width:600px;">Whether you're an individual chasing your next role or an enterprise building tomorrow's workforce — we have a solution engineered for your goals.</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">Everything You Need to Grow</h2>
                    <p class="text-muted">Precision-designed services that meet you exactly where you are — and take you where you want to be</p>
                </div>
            </div>

            <!-- Cloud Labs -->
            <div class="row align-items-center mb-5 py-4">
                <div class="col-lg-6">
                    <h2 class="h1 mb-4">Live Cloud Labs</h2>
                    <p class="lead mb-4">Real infrastructure. Real scenarios. Real confidence. Our cloud labs give learners instant access to provisioned environments where they build, break, and fix things just like on the job — not in a sandbox, but in the real cloud.</p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="badge bg-primary p-2">Hands-on Practice</span>
                        <span class="badge bg-success p-2">Scalable Infrastructure</span>
                        <span class="badge bg-warning p-2">Collaborative Environment</span>
                        <span class="badge bg-info p-2">Real-world Scenarios</span>
                    </div>
                    <a href="?page=training" class="btn btn-primary btn-lg px-4">Explore Cloud Labs</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Cloud Labs" class="img-fluid rounded shadow-lg">
                </div>
            </div>

            <!-- Enterprise Training -->
            <div class="row align-items-center mb-5 py-4 bg-light rounded-3">
                <div class="col-lg-6 order-lg-2">
                    <h2 class="h1 mb-4">Enterprise Training</h2>
                    <p class="mb-4">Your competitors are investing in their people. Are you? Organisations that prioritise continuous learning outperform those that don't — by every measurable metric. We partner with enterprises to design, deliver and measure training that creates genuine business impact, not just completed course checkboxes.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Customized training
                            programs</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Industry-specific
                            curriculum</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> Flexible delivery
                            models</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i> ROI-focused outcomes
                        </li>
                    </ul>
                    <a href="?page=training" class="btn btn-success btn-lg px-4">Learn About Enterprise Solutions</a>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Enterprise Training" class="img-fluid rounded shadow-lg">
                </div>
            </div>

            <!-- Up-Skilling -->
            <div class="row align-items-center py-4">
                <div class="col-lg-6">
                    <h2 class="h1 mb-4">Up-Skilling</h2>
                    <p class="lead mb-4">Help your organization embrace the newest, future-oriented trends and
                        technologies. Develop a pipeline for success across levels.</p>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-arrow-up-right-circle text-success me-2"></i> Emerging
                                    Technologies</li>
                                <li class="mb-2"><i class="bi bi-arrow-up-right-circle text-success me-2"></i>
                                    Leadership Development</li>
                                <li class="mb-2"><i class="bi bi-arrow-up-right-circle text-success me-2"></i> Digital
                                    Transformation</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-arrow-up-right-circle text-success me-2"></i> Technical
                                    Skills Enhancement</li>
                                <li class="mb-2"><i class="bi bi-arrow-up-right-circle text-success me-2"></i> Soft
                                    Skills Development</li>
                                <li class="mb-2"><i class="bi bi-arrow-up-right-circle text-success me-2"></i> Career
                                    Path Planning</li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="?page=training" class="btn btn-warning btn-lg px-4">Start Up-Skilling</a>
                        <a href="?page=training" class="btn btn-outline-primary btn-lg px-4">View Programs</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Up-Skilling" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--secondary), var(--purple));">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-4 text-white">Ready to Build Your Competitive Edge?</h2>
                    <p class="lead mb-4 text-white" style="opacity:0.9;">Over 500 professionals and 50+ organisations have accelerated their growth with Aspironet. Your transformation starts with one click.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="?page=training" class="btn btn-light btn-lg px-5">
                            <i class="bi bi-book"></i> Browse All Courses
                        </a>
                        <a href="#" class="btn btn-outline-light btn-lg px-5" data-bs-toggle="modal" data-bs-target="#contactModal">
                            <i class="bi bi-chat-dots"></i> Talk to an Expert
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional Services -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">More Ways We Help You Win</h2>
                    <p class="text-muted">Beyond our core services — the full ecosystem of support that makes success inevitable</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card service-card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-person-badge text-info fs-1"></i>
                            </div>
                            <h4 class="h4 mb-3">Career Strategy & Coaching</h4>
                            <p class="text-muted">One-on-one career coaching sessions that map your unique skills to the highest-value opportunities in the market — not just any job, the right one.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-purple bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-gear text-purple fs-1"></i>
                            </div>
                            <h4 class="h4 mb-3">Custom Training Architecture</h4>
                            <p class="text-muted">Cookie-cutter programs don't solve unique problems. We co-create bespoke training solutions precisely engineered around your organisation's goals, gaps, and culture.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card service-card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-danger bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-award text-danger fs-1"></i>
                            </div>
                            <h4 class="h4 mb-3">Certification Fast-Track</h4>
                            <p class="text-muted">Targeted, high-intensity prep for AWS, Azure, GCP, PMP, CISSP and 20+ other globally recognised certifications — with guaranteed readiness before you sit the exam.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php elseif ($page == 'training'): ?>
    <!-- Training Page Content -->
    <section class="hero-section py-5">
        <div class="hero-glow hero-glow-1"></div>
        <div class="container text-center" style="padding-top: 60px; padding-bottom: 60px;">
            <div class="hero-tag-row justify-content-center mb-4">
                <span class="hero-tag"><i class="bi bi-laptop me-1"></i>Technology</span>
                <span class="hero-tag"><i class="bi bi-building me-1"></i>Corporate</span>
                <span class="hero-tag"><i class="bi bi-cloud me-1"></i>Cloud & AI</span>
            </div>
            <h1 class="hero-headline" style="font-size: clamp(2rem,4vw,3rem);">Training That <span class="hero-accent">Actually Works</span></h1>
            <p class="hero-sub mx-auto" style="max-width:600px;">No passive lectures. No outdated syllabi. Every program is live, hands-on, and built around what top employers are actually hiring for right now.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">Find Your Learning Path</h2>
                    <p class="text-muted">Two powerhouse tracks — choose the skills that will set you apart in today's competitive market</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-code-slash text-primary fs-1"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">Technology Training</h3>
                            <p class="text-muted mb-4">Deep-dive into the most sought-after tech skills — built on real projects, mentored by industry practitioners, and aligned to live hiring demands.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Full Stack
                                    Development</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Data Science
                                    & AI/ML</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Cloud
                                    Computing (AWS/Azure/GCP)</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Cybersecurity
                                </li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> DevOps &
                                    CI/CD</li>
                            </ul>
                            <a href="#" class="btn btn-primary mt-3">View Technology Courses</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-people text-success fs-1"></i>
                            </div>
                            <h3 class="card-title h4 mb-3">Corporate & Leadership Training</h3>
                            <p class="text-muted mb-4">Technical skills get you hired. Leadership skills get you promoted. Build the executive presence, strategic thinking, and team-driving ability that accelerates every career.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Leadership &
                                    Management</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Communication
                                    Skills</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Project
                                    Management</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Team Building
                                </li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Agile & Scrum
                                    Methodologies</li>
                            </ul>
                            <a href="#" class="btn btn-success mt-3">View Corporate Courses</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- All Courses -->
            <div class="row mt-5">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">All Available Courses</h2>
                    <p class="text-muted">Browse our full catalogue — new cohorts starting every month</p>
                </div>
            </div>
            <div class="row g-4">
                <?php
                // Connect to database
                $conn = new mysqli("localhost", "root", "", "aspironet_db");
                
                if (!$conn->connect_error) {
                    $sql = "SELECT * FROM courses WHERE status='active' ORDER BY created_at DESC";
                    $result = $conn->query($sql);
                    
                    if ($result && $result->num_rows > 0) {
                        while($course = $result->fetch_assoc()) {
                ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card course-card h-100">
                        <div class="card-body">
                            <span
                                class="badge bg-primary mb-2"><?php echo htmlspecialchars($course['category']); ?></span>
                            <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
                            <p class="card-text text-muted small mb-3">
                                <i class="bi bi-clock"></i> <?php echo htmlspecialchars($course['duration']); ?><br>
                                <i class="bi bi-laptop"></i> <?php echo htmlspecialchars($course['mode']); ?><br>
                                <i class="bi bi-currency-dollar"></i> $<?php echo number_format($course['price'], 2); ?>
                            </p>
                            <p class="card-text small"><?php echo htmlspecialchars($course['description']); ?></p>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <?php if ($logged_in): ?>
                            <a href="#" class="btn btn-sm btn-primary w-100"
                                onclick="enrollCourse(<?php echo $course['id']; ?>)">
                                Enroll Now
                            </a>
                            <?php else: ?>
                            <a href="#" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="modal"
                                data-bs-target="#authModal">
                                Sign In to Enroll
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php 
                        }
                    } else {
                        echo '<div class="col-12 text-center"><p class="text-muted">Our new cohorts are being scheduled. <a href="#" data-bs-toggle="modal" data-bs-target="#authModal">Register your interest</a> and we\'ll notify you first.</p></div>';
                    }
                    $conn->close();
                } else {
                    echo '<div class="col-12 text-center"><p class="text-muted">We\'re updating our course catalogue. Please refresh or <a href="?page=training">try again</a>.</p></div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Training Features -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">Why Aspironet Training Stands Apart</h2>
                    <p class="text-muted">Three pillars that make our graduates the most sought-after in the market</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-person-video3 text-primary fs-1"></i>
                        </div>
                        <h4 class="h4 mb-3">Industry Practitioner Instructors</h4>
                        <p class="text-muted">Every trainer is an active industry professional — not an academic. You learn from people who are solving the exact problems you'll face at work.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-laptop text-success fs-1"></i>
                        </div>
                        <h4 class="h4 mb-3">Real Projects, Real Portfolio</h4>
                        <p class="text-muted">Graduate with a portfolio of completed real-world projects that prove your capabilities to any employer — not just a certificate that claims it.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 text-center p-4">
                        <div class="icon-wrapper bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <i class="bi bi-award text-warning fs-1"></i>
                        </div>
                        <h4 class="h4 mb-3">Globally Recognised Certifications</h4>
                        <p class="text-muted">Earn credentials that hiring managers across the world actively look for — and receive structured exam prep so you pass with confidence.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php elseif ($page == 'staffing'): ?>
    <!-- Staffing Page Content -->
    <section class="hero-section py-5">
        <div class="hero-glow hero-glow-2"></div>
        <div class="container text-center" style="padding-top: 60px; padding-bottom: 60px;">
            <div class="hero-tag-row justify-content-center mb-4">
                <span class="hero-tag"><i class="bi bi-shield-check me-1"></i>Pre-Vetted Talent</span>
                <span class="hero-tag"><i class="bi bi-clock me-1"></i>48hr Turnaround</span>
            </div>
            <h1 class="hero-headline" style="font-size: clamp(2rem,4vw,3rem);">Stop Hiring. <span class="hero-accent">Start Growing.</span></h1>
            <p class="hero-sub mx-auto" style="max-width:600px;">Every day with a vacant seat costs you revenue, momentum, and competitive advantage. We deliver the right tech professional to the right role — fast.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">The Talent You Need. When You Need It.</h2>
                    <p class="lead mb-4">We don't just fill vacancies — we match exceptional people to exceptional opportunities. Our rigorous 4-stage vetting process means every candidate we present is technically sharp, culturally aligned, and ready to deliver impact from week one.</p>
                    <p class="mb-4">From single placements to entire team builds — contract, permanent, or project-based — we move at the speed your business demands, without compromising on quality.</p>
                    <button type="button" id="requestTalentBtn" class="btn btn-primary btn-lg" onclick="const m = new bootstrap.Modal(document.getElementById('staffingModal')); m.show();">
                        <i class="bi bi-people me-2"></i>Request Talent Now
                    </button>
                </div>
                <div class="col-lg-6">
                    <img src="./ASSETS/teach.jpg" alt="Staffing Solutions" class="img-fluid rounded shadow-lg">
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-search text-primary fs-1"></i>
                            </div>
                            <h3 class="h4 mb-3">Precision Talent Acquisition</h3>
                            <p class="text-muted">We source, screen, and deliver the exact professionals your organisation needs — not the closest match available, but the right fit, period.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Senior & specialist tech recruitment</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>C-suite & executive search</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Large-scale team hiring</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Campus & graduate recruitment</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                                <i class="bi bi-gear text-success fs-1"></i>
                            </div>
                            <h3 class="h4 mb-3">Workforce & Resource Management</h3>
                            <p class="text-muted">Beyond placement — we help you build the systems and structures that keep your best people engaged, productive, and performing at their peak.</p>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Flexible contract staffing</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Permanent & retained placements</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>End-to-end payroll management</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Performance frameworks & reviews</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Staffing Process -->
            <div class="row mt-5">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">How We Find Your Perfect Hire</h2>
                    <p class="text-muted">A proven 4-step process that eliminates bad hires and delivers talent that actually performs</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <span class="text-primary fw-bold fs-4">1</span>
                        </div>
                        <h5>Deep-Dive Discovery</h5>
                        <p class="small text-muted">We go beyond the job description — understanding your culture, team dynamics, and the qualities that separate great from good in your context</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <span class="text-success fw-bold fs-4">2</span>
                        </div>
                        <h5>Targeted Talent Sourcing</h5>
                        <p class="small text-muted">We activate our curated talent network and targeted outreach to surface candidates who are both skilled and selectively available</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <span class="text-warning fw-bold fs-4">3</span>
                        </div>
                        <h5>Rigorous Multi-Stage Assessment</h5>
                        <p class="small text-muted">Technical tests, behavioural interviews, and cultural fit evaluation — so only the top 5% of applicants ever reach your desk</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm text-center p-4">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                            <span class="text-info fw-bold fs-4">4</span>
                        </div>
                        <h5>Seamless Placement & Support</h5>
                        <p class="small text-muted">From offer negotiation to onboarding and 90-day check-ins — we stay with you until the placement is truly a success</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Staffing Stats -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="display-4 fw-bold mb-2">2000+</h2>
                    <p>Professionals Successfully Placed</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="display-4 fw-bold mb-2">150+</h2>
                    <p>Satisfied Client Companies</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="display-4 fw-bold mb-2">95%</h2>
                    <p>Long-Term Client Retention</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="display-4 fw-bold mb-2">48h</h2>
                    <p>Average Time-to-Shortlist</p>
                </div>
            </div>
        </div>
    </section>

    <?php endif; ?>

    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white mb-4">
                        <i class="bi bi-lightbulb"></i> Aspironet Solutions
                    </h5>
                    <p class="text-light">Where ambition meets opportunity. Aspironet Solutions has been transforming careers and building elite workforces across India since 2010 — through expert training, strategic staffing, and genuine partnership.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-light"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-linkedin fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram fs-5"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="text-white mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="?page=home" class="text-light text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="?page=about" class="text-light text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="?page=services" class="text-light text-decoration-none">Our
                                Services</a></li>
                        <li class="mb-2"><a href="?page=training" class="text-light text-decoration-none">Training</a>
                        </li>
                        <li class="mb-2"><a href="?page=staffing" class="text-light text-decoration-none">Staffing</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="text-white mb-4">Contact Info</h5>
                    <div class="onelap">
                        <ul class="list-unstyled text-light lap">
                            <li class="mb-2">
                                <i class="bi bi-telephone me-2"></i>
                                <a href="tel:+918077673418" class="text-light text-decoration-none">8077673418</a>
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-envelope me-2"></i>
                                <a href="mailto:Sales@aspironet.in"
                                    class="text-light text-decoration-none">Sales@aspironet.in</a>,
                                <a href="mailto:Training@aspironet.in"
                                    class="text-light text-decoration-none">Training@aspironet.in</a>
                            </li>
                            <li class="mb-2"><i class="bi bi-clock me-2"></i> Mon - Fri: 9:00 AM - 6:00 PM</li>
                        </ul>
                    </div>
                </div>

            </div>
            <div class="footer-bottom text-center pt-4">
                <p class="text-light mb-0">&copy; <?php echo date('Y'); ?> Aspironet Solutions. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Authentication Modal - Super UI -->
    <style>
        .auth-modal-content {
            background: rgba(30, 41, 59, 0.85) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(59, 130, 246, 0.1);
        }
        .auth-banner {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.85), rgba(139, 92, 246, 0.85)), url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=600&q=80') center/cover;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
        }
        .auth-banner::before {
            content: ''; position: absolute; inset: 0; background: radial-gradient(circle at top right, rgba(255,255,255,0.2), transparent);
        }
        .auth-body-wrap {
            padding: 40px;
        }
        .auth-nav-pills {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50px;
            padding: 5px;
            margin-bottom: 30px;
            display: flex;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .auth-nav-pills .nav-link {
            flex: 1;
            text-align: center;
            border-radius: 50px;
            color: var(--text-muted);
            font-weight: 600;
            padding: 10px;
            border: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .auth-nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--secondary), var(--purple));
            color: #fff;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }
        .auth-form-floating {
            position: relative;
            margin-bottom: 20px;
        }
        .auth-form-floating .form-control,
        .auth-form-floating .form-select {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #f8fafc;
            border-radius: 12px;
            height: 56px;
            padding-left: 45px;
            transition: all 0.3s;
        }
        .auth-form-floating .form-control:focus,
        .auth-form-floating .form-select:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }
        .auth-form-floating .form-select option {
            background-color: #1e293b;
            color: #f8fafc;
        }
        .auth-form-floating label {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: 45px;
            color: var(--text-muted);
            pointer-events: none;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }
        .auth-form-floating .form-control:focus ~ label,
        .auth-form-floating .form-control:not(:placeholder-shown) ~ label,
        .auth-form-floating .form-select ~ label {
            top: 10px;
            font-size: 0.75rem;
            color: var(--secondary);
        }
        .auth-form-floating .form-control:focus,
        .auth-form-floating .form-control:not(:placeholder-shown),
        .auth-form-floating .form-select {
            padding-top: 20px;
            padding-bottom: 5px;
        }
        .auth-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.1rem;
            transition: all 0.3s;
            z-index: 10;
        }
        .auth-form-floating .form-control:focus ~ .auth-icon,
        .auth-form-floating .form-select:focus ~ .auth-icon {
            color: var(--secondary);
        }
        .btn-auth-submit {
            background: linear-gradient(135deg, var(--secondary), var(--purple));
            border: none;
            border-radius: 12px;
            height: 54px;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: white;
        }
        .btn-auth-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(59, 130, 246, 0.5);
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
        }
        .auth-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 10;
        }
        .auth-close:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
            color: #fca5a5;
            transform: rotate(90deg);
        }
        .custom-check .form-check-input {
            background-color: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.2);
            cursor: pointer;
        }
        .custom-check .form-check-input:checked {
            background-color: var(--secondary);
            border-color: var(--secondary);
        }
    .glass-card {
        background: rgba(15, 23, 42, 0.8) !important;
        backdrop-filter: blur(20px) !important;
        -webkit-backdrop-filter: blur(20px) !important;
        border: 1px solid var(--glass-border) !important;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.6) !important;
    }
    </style>
    <div class="modal fade" id="authModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content auth-modal-content">
                <button type="button" class="auth-close" data-bs-dismiss="modal"><i class="bi bi-x-lg"></i></button>
                <div class="row g-0">
                    <!-- Left Banner -->
                    <div class="col-md-5 d-none d-md-flex auth-banner">
                        <div style="position: relative; z-index: 2;">
                            <img src="./ASSETS/fav.png" alt="Logo" style="width: 60px; height: 60px; filter: drop-shadow(0 0 10px rgba(255,255,255,0.3)); margin-bottom: 20px;">
                            <h2 class="fw-bold mb-3">Begin Your<br>Journey</h2>
                            <p style="opacity: 0.9; font-size: 0.95rem; line-height: 1.6;">Join our community of over 2000+ professionals and accelerate your tech career today.</p>
                            
                            <div class="mt-5">
                                <div class="d-flex align-items-center mb-3">
                                    <div style="width: 30px; height: 30px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; margin-right: 15px;"><i class="bi bi-check-lg text-white"></i></div>
                                    <span class="small fw-medium">Expert-led Live Sessions</span>
                                </div>
                                <div class="d-flex align-items-center mb-3">
                                    <div style="width: 30px; height: 30px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; margin-right: 15px;"><i class="bi bi-check-lg text-white"></i></div>
                                    <span class="small fw-medium">Real-world Cloud Labs</span>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div style="width: 30px; height: 30px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; margin-right: 15px;"><i class="bi bi-check-lg text-white"></i></div>
                                    <span class="small fw-medium">Premium Placement Support</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Form -->
                    <div class="col-md-7 auth-body-wrap">
                        <div class="text-center mb-4 d-md-none">
                            <img src="./ASSETS/fav.png" alt="Logo" style="width: 50px; height: 50px; margin-bottom: 10px;">
                            <h4 class="fw-bold">Welcome to Aspironet</h4>
                        </div>
                        
                        <ul class="nav auth-nav-pills" id="authTabs">
                            <li class="nav-item">
                                <button class="nav-link active" id="signin-tab" data-bs-toggle="tab" data-bs-target="#signin">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup">
                                    <i class="bi bi-person-plus me-2"></i>Sign Up
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Sign In Tab -->
                            <div class="tab-pane fade show active" id="signin">
                                <form id="signinForm">
                                    <div class="auth-form-floating">
                                        <input type="email" class="form-control" name="email" id="signinEmail" placeholder=" " required>
                                        <i class="bi bi-envelope auth-icon"></i>
                                        <label for="signinEmail">Email Address</label>
                                    </div>
                                    <div class="auth-form-floating">
                                        <input type="password" class="form-control" name="password" id="signinPassword" placeholder=" " required>
                                        <i class="bi bi-lock auth-icon"></i>
                                        <label for="signinPassword">Password</label>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-4 custom-check">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="rememberMe">
                                            <label class="form-check-label small text-muted" for="rememberMe">Remember me</label>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-auth-submit w-100">
                                        Secure Sign In <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Sign Up Tab -->
                            <div class="tab-pane fade" id="signup">
                                <form id="signupForm">
                                    <div class="auth-form-floating">
                                        <input type="text" class="form-control" name="name" id="signupName" placeholder=" " required>
                                        <i class="bi bi-person auth-icon"></i>
                                        <label for="signupName">Full Name</label>
                                    </div>
                                    <div class="auth-form-floating">
                                        <input type="email" class="form-control" name="email" id="signupEmail" placeholder=" " required>
                                        <i class="bi bi-envelope auth-icon"></i>
                                        <label for="signupEmail">Email Address</label>
                                    </div>
                                    
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <div class="auth-form-floating mb-2">
                                                <input type="tel" class="form-control" name="phone" id="signupPhone" placeholder=" " required>
                                                <i class="bi bi-telephone auth-icon"></i>
                                                <label for="signupPhone">Phone</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="auth-form-floating mb-2">
                                                <select class="form-select" name="user_type" id="signupType">
                                                    <option value="student">Student</option>
                                                    <option value="professional">Professional</option>
                                                    <option value="corporate">Corporate</option>
                                                </select>
                                                <i class="bi bi-briefcase auth-icon"></i>
                                                <label for="signupType">Profile Type</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <div class="auth-form-floating mb-2">
                                                <input type="password" class="form-control" name="password" id="signupPassword" placeholder=" " required minlength="6">
                                                <i class="bi bi-lock auth-icon"></i>
                                                <label for="signupPassword">Password</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="auth-form-floating mb-2">
                                                <input type="password" class="form-control" name="confirm_password" id="signupConfirm" placeholder=" " required>
                                                <i class="bi bi-shield-lock auth-icon"></i>
                                                <label for="signupConfirm">Confirm</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check custom-check mb-4 mt-2">
                                        <input type="checkbox" class="form-check-input" id="terms" required>
                                        <label class="form-check-label small text-muted" for="terms">I agree to the <a href="#" class="text-secondary text-decoration-none">Terms & Conditions</a></label>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-auth-submit w-100">
                                        Create Account <i class="bi bi-person-plus ms-2"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <!-- Contact Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Contact Us</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="contactForm">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <!-- Enrollment Modal -->
    <div class="modal fade" id="enrollmentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Enroll in Course</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="enrollmentForm">
                        <input type="hidden" id="enrollCourseId" name="course_id">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="enrollName"
                                value="<?php echo htmlspecialchars($user_name); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="enrollEmail"
                                value="<?php echo htmlspecialchars($user_email); ?>" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="enrollPhone" name="phone"
                                value="<?php echo htmlspecialchars($_SESSION['user_phone'] ?? ''); ?>" required>
                            <div class="form-text">We'll contact you on this number</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Selected Course</label>
                            <input type="text" class="form-control" id="enrollCourseTitle" readonly>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            After enrollment, we will send you a confirmation email and contact you for further details.
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-2"></i> Confirm Enrollment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">My Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <div class="avatar-circle mx-auto mb-3"
                                style="width: 100px; height: 100px; font-size: 2.5rem;">
                                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
                            </div>
                            <h5 id="profileName"><?php echo htmlspecialchars($user_name); ?></h5>
                            <p class="text-muted" id="profileEmail"><?php echo htmlspecialchars($user_email); ?></p>
                            <span class="badge bg-primary"
                                id="profileType"><?php echo htmlspecialchars($user_type); ?></span>
                        </div>
                        <div class="col-md-8">
                            <form id="profileForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="name" id="profileFormName"
                                            required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="tel" class="form-control" name="phone" id="profileFormPhone"
                                            required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <textarea class="form-control" name="address" id="profileFormAddress"
                                        rows="2"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Bio</label>
                                    <textarea class="form-control" name="bio" id="profileFormBio" rows="3"
                                        placeholder="Tell us about yourself..."></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Member Since</label>
                                    <input type="text" class="form-control" id="profileMemberSince" readonly>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-2"></i> Update Profile
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- My Courses Modal -->
    <div class="modal fade" id="myCoursesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">My Courses</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="coursesLoading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Loading your courses...</p>
                    </div>

                    <div id="coursesList" style="display: none;">
                        <!-- Courses will be loaded here -->
                    </div>

                    <div id="noCourses" class="text-center py-5" style="display: none;">
                        <i class="bi bi-book display-1 text-muted mb-3"></i>
                        <h5>No courses enrolled yet</h5>
                        <p class="text-muted">Browse our courses and start your learning journey!</p>
                        <a href="?page=training" class="btn btn-primary">Browse Courses</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollment Success Modal -->
    <div class="modal fade" id="enrollmentSuccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-4">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3">
                            <i class="bi bi-check-circle-fill text-success fs-1"></i>
                        </div>
                        <h3>Enrollment Successful!</h3>
                        <p class="text-muted">You have successfully enrolled in the course</p>
                    </div>

                    <div class="card border-0 bg-light mb-4">
                        <div class="card-body">
                            <h5 id="successCourseTitle"></h5>
                            <p class="mb-2"><strong>Enrollment Code:</strong> <span id="successEnrollmentCode"
                                    class="text-primary"></span></p>
                            <p class="mb-0"><small class="text-muted">We have sent an email to the company. They will
                                    contact you shortly.</small></p>
                        </div>
                    </div>

                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Continue
                            Browsing</button>
                        <button type="button" class="btn btn-primary" onclick="viewMyCourses()">View My Courses</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Authentication JavaScript
    const API_BASE = 'auth_api.php';
    let currentCourseId = null;
    let currentCourseTitle = null;

    // Check authentication status on page load
    checkAuthStatus();

    async function checkAuthStatus() {
        try {
            const response = await fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'check_auth'
                })
            });

            const result = await response.json();

            if (result.success && result.logged_in) {
                // User is logged in, update UI if needed
                console.log('User is logged in:', result.user);
            }
        } catch (error) {
            console.error('Auth check error:', error);
        }
    }

    // Handle signup form
    document.getElementById('signupForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();

        // Get form data directly from form elements
        const name = this.querySelector('[name="name"]').value;
        const email = this.querySelector('[name="email"]').value;
        const phone = this.querySelector('[name="phone"]').value;
        const password = this.querySelector('[name="password"]').value;
        const confirm_password = this.querySelector('[name="confirm_password"]').value;
        const user_type = this.querySelector('[name="user_type"]').value;

        // Validation
        if (!phone) {
            alert('Phone number is required!');
            return;
        }

        if (password !== confirm_password) {
            alert('Passwords do not match!');
            return;
        }

        if (password.length < 6) {
            alert('Password must be at least 6 characters!');
            return;
        }

        try {
            const response = await fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'signup',
                    name: name,
                    email: email,
                    phone: phone,
                    password: password,
                    confirm_password: confirm_password,
                    user_type: user_type
                })
            });

            const result = await response.json();

            if (result.success) {
                location.reload(); // Reload to update navigation
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            console.error('Signup error:', error);
            alert('Network error. Please try again.');
        }
    });

    // Handle signin form
    document.getElementById('signinForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'signin',
                    email: formData.get('email'),
                    password: formData.get('password')
                })
            });

            const result = await response.json();

            if (result.success) {
                location.reload(); // Reload to update navigation
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            alert('Network error. Please try again.');
        }
    });

    // Handle enrollment form
    document.getElementById('enrollmentForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'enroll_course',
                    course_id: formData.get('course_id'),
                    phone: formData.get('phone')
                })
            });

            const result = await response.json();

            if (result.success) {
                // Close enrollment modal
                const enrollmentModal = bootstrap.Modal.getInstance(document.getElementById(
                    'enrollmentModal'));
                enrollmentModal.hide();

                // Show success modal
                document.getElementById('successCourseTitle').textContent = currentCourseTitle;
                document.getElementById('successEnrollmentCode').textContent = result.enrollment_code;
                new bootstrap.Modal(document.getElementById('enrollmentSuccessModal')).show();

                // Reset form
                this.reset();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            alert('Network error. Please try again.');
        }
    });

    // Handle profile form
    document.getElementById('profileForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        try {
            const response = await fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update_profile',
                    name: formData.get('name'),
                    phone: formData.get('phone'),
                    address: formData.get('address'),
                    bio: formData.get('bio')
                })
            });

            const result = await response.json();

            if (result.success) {
                alert('Profile updated successfully!');
                // Update session data
                location.reload();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            alert('Network error. Please try again.');
        }
    });

    // Handle staffing form
    document.getElementById('staffingForm')?.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';

        try {
            const response = await fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'submit_talent_request',
                    full_name: formData.get('full_name'),
                    email: formData.get('email'),
                    phone: formData.get('phone'),
                    qualification: formData.get('qualification'),
                    experience: formData.get('experience'),
                    other_details: formData.get('other_details')
                })
            });

            const result = await response.json();

            if (result.success) {
                alert('Your staffing request has been submitted successfully! We will contact you soon.');
                bootstrap.Modal.getInstance(document.getElementById('staffingModal')).hide();
                this.reset();
            } else {
                alert('Error: ' + result.message);
            }
        } catch (error) {
            alert('Network error. Please try again.');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });

    // Enrollment function
    function enrollCourse(courseId, courseTitle) {
        if (!<?php echo (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) ? 'true' : 'false'; ?>) {
            $('#authModal').modal('show');
            return;
        }

        currentCourseId = courseId;
        currentCourseTitle = courseTitle;

        // Set course details in modal
        document.getElementById('enrollCourseId').value = courseId;
        document.getElementById('enrollCourseTitle').value = courseTitle;

        // Set current phone if available
        const userPhone = '<?php echo $_SESSION["user_phone"] ?? ""; ?>';
        if (userPhone) {
            document.getElementById('enrollPhone').value = userPhone;
        }

        // Show enrollment modal
        new bootstrap.Modal(document.getElementById('enrollmentModal')).show();
    }

    // View profile
    function viewProfile() {
        // Load profile data
        fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'get_profile'
                })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const profile = result.profile;

                    // Update form fields
                    document.getElementById('profileFormName').value = profile.name;
                    document.getElementById('profileFormPhone').value = profile.phone;
                    document.getElementById('profileFormAddress').value = profile.address || '';
                    document.getElementById('profileFormBio').value = profile.bio || '';
                    document.getElementById('profileMemberSince').value = profile.member_since;

                    // Update display
                    document.getElementById('profileName').textContent = profile.name;
                    document.getElementById('profileEmail').textContent = profile.email;
                    document.getElementById('profileType').textContent = profile.type;
                }
            })
            .catch(error => {
                console.error('Error loading profile:', error);
                alert('Error loading profile. Please try again.');
            });

        // Show profile modal
        new bootstrap.Modal(document.getElementById('profileModal')).show();
    }

    // View my courses
    function viewMyCourses() {
        // Show loading
        document.getElementById('coursesLoading').style.display = 'block';
        document.getElementById('coursesList').style.display = 'none';
        document.getElementById('noCourses').style.display = 'none';

        // Load courses
        fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'get_my_courses'
                })
            })
            .then(response => response.json())
            .then(result => {
                document.getElementById('coursesLoading').style.display = 'none';

                if (result.success && result.courses && result.courses.length > 0) {
                    const coursesList = document.getElementById('coursesList');
                    coursesList.innerHTML = '';

                    result.courses.forEach(course => {
                        const courseCard = `
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                            <i class="bi bi-book text-primary"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1">${course.title}</h5>
                                            <div class="d-flex flex-wrap gap-2 mb-2">
                                                <span class="badge bg-primary">${course.category}</span>
                                                <span class="badge bg-secondary">${course.duration}</span>
                                                <span class="badge bg-info">${course.mode}</span>
                                                <span class="badge ${course.enrollment_status === 'active' ? 'bg-success' : 'bg-warning'}">
                                                    ${course.enrollment_status}
                                                </span>
                                            </div>
                                            <p class="text-muted small mb-0">
                                                <i class="bi bi-calendar me-1"></i>
                                                Enrolled: ${new Date(course.enrollment_date).toLocaleDateString('en-US', {
                                                    year: 'numeric',
                                                    month: 'short',
                                                    day: 'numeric'
                                                })}
                                                <span class="mx-2">•</span>
                                                <i class="bi bi-tag me-1"></i>
                                                Code: <strong>${course.enrollment_code}</strong>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end">
                                    <div class="d-flex flex-column gap-2">
                                        <span class="fw-bold text-primary">$${parseFloat(course.price || 0).toFixed(2)}</span>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewCourseDetails(${course.id})">
                                            <i class="bi bi-eye me-1"></i> View Details
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                        coursesList.innerHTML += courseCard;
                    });

                    coursesList.style.display = 'block';
                } else {
                    document.getElementById('noCourses').style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error loading courses:', error);
                document.getElementById('coursesLoading').style.display = 'none';
                document.getElementById('noCourses').style.display = 'block';
            });

        // Show courses modal
        new bootstrap.Modal(document.getElementById('myCoursesModal')).show();
    }

    // View course details
    function viewCourseDetails(courseId) {
        // In a real implementation, this would show course details
        window.location.href = 'site.php?page=training';
    }

    // Logout function
    function logout() {
        fetch(API_BASE, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'logout'
                })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    // Redirect to home page
                    window.location.href = 'site.php?page=home';
                } else {
                    alert('Logout failed: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Logout error:', error);
                // Even if there's an error, try to redirect
                window.location.href = 'site.php?page=home';
            });
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Add phone field to signup form if not exists
        const signupForm = document.getElementById('signupForm');
        if (signupForm && !signupForm.querySelector('input[name="phone"]')) {
            const emailField = signupForm.querySelector('input[name="email"]');
            const phoneField = document.createElement('div');
            phoneField.className = 'mb-3';
            phoneField.innerHTML = `
            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
            <input type="tel" class="form-control" name="phone" required>
            <div class="form-text">We need this to contact you about your enrollment</div>
        `;
            emailField.parentNode.insertBefore(phoneField, emailField.nextSibling);
        }

        // Update all enroll buttons
        document.querySelectorAll('.btn-primary').forEach(button => {
            if (button.textContent.includes('Enroll Now')) {
                const courseId = button.getAttribute('onclick')?.match(/enrollCourse\((\d+)/)?. [1];
                const card = button.closest('.card');
                const courseTitle = card?.querySelector('.card-title')?.textContent;
                if (courseId && courseTitle) {
                    button.setAttribute('onclick',
                        `enrollCourse(${courseId}, '${courseTitle.replace(/'/g, "\\'")}')`);
                }
            }
        });

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Floating island header scroll effect
        const siteHeader = document.getElementById('mainNav');
        if (siteHeader) {
            window.addEventListener('scroll', () => {
                siteHeader.classList.toggle('scrolled', window.scrollY > 40);
            });
        }
    });

    // Mobile nav toggle
    function toggleMobileNav() {
        const nav = document.getElementById('mobileNav');
        const backdrop = document.getElementById('mobileNavBackdrop');
        if (nav) nav.classList.toggle('open');
        if (backdrop) backdrop.classList.toggle('show');
    }
    // Staffing Request Form Handler
document.getElementById('staffingForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...';
    
    const formData = {
        action: 'submit_staffing_request',
        company_name: document.getElementById('staffingCompany').value,
        contact_person: document.getElementById('staffingContact').value,
        email: document.getElementById('staffingEmail').value,
        phone: document.getElementById('staffingPhone').value,
        needs: document.getElementById('staffingNeeds').value,
        positions: document.getElementById('staffingPositions').value,
        urgency: document.getElementById('staffingUrgency').value
    };
    
    try {
        const response = await fetch('staffing_api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        const messageDiv = document.getElementById('staffingMessage');
        
        if (result.success) {
            messageDiv.className = 'alert alert-success';
            messageDiv.innerHTML = '<i class="bi bi-check-circle"></i> ' + result.message;
            messageDiv.style.display = 'block';
            
            // Reset form
            this.reset();
            
            // Close modal after 3 seconds
            setTimeout(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('staffingModal'));
                modal.hide();
                messageDiv.style.display = 'none';
            }, 3000);
        } else {
            messageDiv.className = 'alert alert-danger';
            messageDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + result.message;
            messageDiv.style.display = 'block';
        }
    } catch (error) {
        const messageDiv = document.getElementById('staffingMessage');
        messageDiv.className = 'alert alert-danger';
        messageDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Network error. Please try again.';
        messageDiv.style.display = 'block';
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});
    </script>
    <!-- Staffing Request Modal (Super UI) -->

</body>

</html>