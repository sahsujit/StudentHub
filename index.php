
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="home-header">
    <a href="index.php" class="brand">Student<span>Hub</span></a>

    <nav>
        <a href="login.php">Login</a>
        <a href="register.php" class="nav-register">Register</a>
    </nav>
</header>

<main class="home-hero">
    <div class="hero-content">
        <span class="hero-tag">STUDENT MANAGEMENT SYSTEM</span>

        <h1>Manage Your Student Profile <span>With Ease.</span></h1>

        <p>
            A simple and user-friendly platform to register,
            access your account, and manage your personal
            student information.
        </p>

        <div class="hero-buttons">
            <a href="register.php" class="primary-button">
                Get Started
            </a>

            <a href="login.php" class="secondary-button">
                Login to Account
            </a>
        </div>
    </div>

    <div class="hero-card">
        <div class="hero-icon">🎓</div>
        <h2>Student Dashboard</h2>
        <p>Access and manage your student information in one place.</p>

        <div class="feature">
            <span>✓</span> Student Registration
        </div>

        <div class="feature">
            <span>✓</span> Secure Login
        </div>

        <div class="feature">
            <span>✓</span> Profile Management
        </div>
    </div>
</main>

<footer class="home-footer">
    <p>© <?php echo date("Y"); ?> StudentHub. All rights reserved.</p>
</footer>

</body>
</html>
