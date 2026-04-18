<?php
// admin.php - COMPLETELY NEW VERSION
// admin.php - FIXED VERSION
require_once 'config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $conn = getDBConnection();
    
    // Check default admin first
    if ($email === "admin@aspironet.in" && $password === "dheeraj@236") {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = "Administrator";
        $_SESSION['admin_email'] = $email;
        
        header("Location: admin_dashboard.php");
        exit();
    }
    
    // Check database
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($admin = $result->fetch_assoc()) {
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            $_SESSION['admin_email'] = $admin['email'];
            
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
    
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Aspironet Solutions</title>
    <link rel="icon" type="image" href="./ASSETS/fav.png">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #1e293b;
            --secondary: #3b82f6;
            --purple: #8b5cf6;
            --text-muted: #94a3b8;
        }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #f8fafc;
        }

        .login-container {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(59, 130, 246, 0.1);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
        }

        .login-header {
            padding: 40px 30px 20px;
            text-align: center;
            position: relative;
        }

        .login-header::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 100px;
            background: radial-gradient(circle at top center, rgba(59, 130, 246, 0.2), transparent 70%);
            z-index: -1;
        }

        .login-header i {
            font-size: 3rem;
            margin-bottom: 15px;
            display: inline-block;
            background: linear-gradient(135deg, var(--secondary), var(--purple));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 4px 10px rgba(59, 130, 246, 0.3));
        }

        .login-body {
            padding: 20px 40px 40px;
        }

        .auth-form-floating {
            position: relative;
            margin-bottom: 25px;
        }

        .auth-form-floating .form-control {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #f8fafc;
            border-radius: 12px;
            height: 60px;
            padding-left: 50px;
            transition: all 0.3s;
        }

        .auth-form-floating .form-control:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--secondary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
        }

        .auth-form-floating label {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: 50px;
            color: var(--text-muted);
            pointer-events: none;
            transition: all 0.2s ease;
            font-size: 0.95rem;
        }

        .auth-form-floating .form-control:focus ~ label,
        .auth-form-floating .form-control:not(:placeholder-shown) ~ label {
            top: 12px;
            font-size: 0.75rem;
            color: var(--secondary);
        }

        .auth-form-floating .form-control:focus,
        .auth-form-floating .form-control:not(:placeholder-shown) {
            padding-top: 22px;
            padding-bottom: 6px;
        }

        .auth-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.2rem;
            transition: all 0.3s;
            z-index: 10;
        }

        .auth-form-floating .form-control:focus ~ .auth-icon {
            color: var(--secondary);
        }

        .btn-admin {
            background: linear-gradient(135deg, var(--secondary), var(--purple));
            color: white;
            border: none;
            border-radius: 12px;
            height: 56px;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 0.5px;
            width: 100%;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 10px;
        }

        .btn-admin:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(59, 130, 246, 0.5);
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            color: white;
        }

        .admin-info {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 15px;
            margin-top: 25px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .admin-info h6 {
            color: #e2e8f0;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-radius: 12px;
        }
        
        .alert-danger .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .back-link {
            color: var(--text-muted);
            transition: all 0.3s;
            font-weight: 500;
        }
        .back-link:hover {
            color: var(--secondary);
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-header">
            <i class="bi bi-shield-lock-fill"></i>
            <h3 class="mb-1 fw-bold">Admin Portal</h3>
            <p class="mb-0 text-muted small">Aspironet Solutions Secure Login</p>
        </div>
        <div class="login-body">
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="auth-form-floating">
                    <input type="email" class="form-control" id="email" name="email" placeholder=" " required>
                    <i class="bi bi-envelope auth-icon"></i>
                    <label for="email">Admin Email Address</label>
                </div>
                
                <div class="auth-form-floating">
                    <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                    <i class="bi bi-lock auth-icon"></i>
                    <label for="password">Password</label>
                </div>
                
                <button type="submit" class="btn-admin">
                    Secure Login <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="admin-info">
                <h6><i class="bi bi-info-circle me-2"></i>Default Credentials</h6>
                <p class="mb-1"><strong>Email:</strong> admin@aspironet.in</p>
                <p class="mb-0"><strong>Password:</strong> admin@123</p>
            </div>

            <div class="text-center mt-4">
                <a href="index.php" class="back-link text-decoration-none">
                    <i class="bi bi-arrow-left me-2"></i>Return to Website
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>