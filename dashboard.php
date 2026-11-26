
<?php
session_start();
require_once "config.php";

// Check whether student is logged in
if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$studentId = $_SESSION["student_id"];

$stmt = $conn->prepare(
    "SELECT id, name, email, province, district, created_at
     FROM students WHERE id = ?"
);

$stmt->bind_param("i", $studentId);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

$stmt->close();

if (!$student) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">

    <header class="dashboard-header">
        <div>
            <h1>Student Portal</h1>
            <p>Student Management System</p>
        </div>

        <a href="logout.php" class="logout-button">Logout</a>
    </header>

    <main class="dashboard-content">

        <section class="welcome-section">
            <h2>
                Welcome, <?php echo htmlspecialchars($student["name"]); ?>!
            </h2>
            <p>You have successfully logged into your student account.</p>
        </section>

        <section class="dashboard-card">
            <h3>Student Information</h3>

            <div class="info-grid">
                <div class="info-item">
                    <span>Registration ID</span>
                    <strong>
                        <?php echo htmlspecialchars((string)$student["id"]); ?>
                    </strong>
                </div>

                <div class="info-item">
                    <span>Full Name</span>
                    <strong>
                        <?php echo htmlspecialchars($student["name"]); ?>
                    </strong>
                </div>

                <div class="info-item">
                    <span>Email Address</span>
                    <strong>
                        <?php echo htmlspecialchars($student["email"]); ?>
                    </strong>
                </div>

                <div class="info-item">
                    <span>Province</span>
                    <strong>
                        <?php echo htmlspecialchars($student["province"]); ?>
                    </strong>
                </div>

                <div class="info-item">
                    <span>District</span>
                    <strong>
                        <?php echo htmlspecialchars($student["district"]); ?>
                    </strong>
                </div>

                <div class="info-item">
                    <span>Registration Date</span>
                    <strong>
                        <?php echo htmlspecialchars($student["created_at"]); ?>
                    </strong>
                </div>
            </div>
        </section>

        <section class="dashboard-card">
            <h3>Account Management</h3>

            <div class="dashboard-links">
                <a href="profile.php">View Profile</a>
                <a href="update_profile.php">Update Profile</a>
                <a href="change_password.php">Change Password</a>
            </div>
        </section>

    </main>

</div>

</body>
</html>
