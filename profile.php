
<?php
session_start();
require_once "config.php";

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
    header("Location: logout.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="dashboard-container">

    <header class="dashboard-header">
        <div>
            <h1>My Profile</h1>
            <p>View your personal information</p>
        </div>
        <a href="dashboard.php" class="logout-button"
           style="background:#4f46e5;">Dashboard</a>
    </header>

    <main class="dashboard-content">

        <section class="dashboard-card">
            <h3>Personal Information</h3>

            <div class="info-grid">

                <div class="info-item">
                    <span>Registration ID</span>
                    <strong><?php echo htmlspecialchars((string)$student["id"]); ?></strong>
                </div>

                <div class="info-item">
                    <span>Full Name</span>
                    <strong><?php echo htmlspecialchars($student["name"]); ?></strong>
                </div>

                <div class="info-item">
                    <span>Email Address</span>
                    <strong><?php echo htmlspecialchars($student["email"]); ?></strong>
                </div>

                <div class="info-item">
                    <span>Province</span>
                    <strong><?php echo htmlspecialchars($student["province"]); ?></strong>
                </div>

                <div class="info-item">
                    <span>District</span>
                    <strong><?php echo htmlspecialchars($student["district"]); ?></strong>
                </div>

                <div class="info-item">
                    <span>Registration Date</span>
                    <strong><?php echo htmlspecialchars($student["created_at"]); ?></strong>
                </div>

            </div>

            <div class="dashboard-links" style="margin-top:25px;">
                <a href="update_profile.php">Update Profile</a>
                <a href="change_password.php">Change Password</a>
            </div>

        </section>

    </main>
</div>

</body>
</html>
