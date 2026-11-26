
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$studentId = $_SESSION["student_id"];
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Get the student's current password
    $stmt = $conn->prepare(
        "SELECT password FROM students WHERE id = ?"
    );
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$student) {
        $errors[] = "Student account not found.";
    } elseif (!password_verify($currentPassword, $student["password"])) {
        $errors[] = "Current password is incorrect.";
    }

    if (strlen($newPassword) < 8) {
        $errors[] = "New password must contain at least 8 characters.";
    }

    if ($newPassword !== $confirmPassword) {
        $errors[] = "New passwords do not match.";
    }

    if (empty($errors)) {

        // Hash the new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update password in database
        $update = $conn->prepare(
            "UPDATE students SET password = ? WHERE id = ?"
        );

        $update->bind_param("si", $hashedPassword, $studentId);

        if ($update->execute()) {
            $success = "Password changed successfully!";
        } else {
            $errors[] = "Unable to change password. Please try again.";
        }

        $update->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <h1>Change Password</h1>
        <p class="subtitle">Keep your account secure</p>

        <?php if ($success): ?>
            <div class="success-message">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="change_password.php">

            <label>Current Password</label>
            <input
                type="password"
                name="current_password"
                placeholder="Enter current password"
                required
            >

            <label>New Password</label>
            <input
                type="password"
                name="new_password"
                placeholder="Enter new password"
                minlength="8"
                required
            >

            <label>Confirm New Password</label>
            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm new password"
                minlength="8"
                required
            >

            <button type="submit">Change Password</button>

            <a href="dashboard.php"
                style="display:block;text-align:center;margin-top:18px;color:#4f46e5;text-decoration:none;">
                Back to Dashboard
            </a>

        </form>

    </div>
</div>

</body>
</html>
