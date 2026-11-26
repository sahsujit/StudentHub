
<?php
require_once "config.php";

$errors = [];
$successId = null;

$name = "";
$email = "";
$province = "";
$district = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $province = $_POST["province"] ?? "";
    $district = $_POST["district"] ?? "";

    // Server-side validation
    if ($name === "") {
        $errors[] = "Full name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if ($province === "" || $district === "") {
        $errors[] = "Please select your province and district.";
    }

    if (empty($errors)) {
        // Check whether email already exists
        $check = $conn->prepare("SELECT id FROM students WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "This email is already registered.";
        } else {
            // Store password securely
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO students (name, email, password, province, district)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $name,
                $email,
                $hashedPassword,
                $province,
                $district
            );

            if ($stmt->execute()) {
                $successId = $conn->insert_id;
                $name = $email = $province = $district = "";
            } else {
                $errors[] = "Registration failed. Please try again.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h1>Create Account</h1>
        <p class="subtitle">Register to join the Student Management System</p>

        <?php if ($successId !== null): ?>
            <div class="success-message">
                Registration successful!<br>
                Your Registration ID is:
                <strong><?php echo $successId; ?></strong>
                <br>
                <a href="login.php">Go to Login</a>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php" id="registerForm">

            <label>Full Name</label>
            <input type="text" name="name"
                placeholder="Enter your full name"
                value="<?php echo htmlspecialchars($name); ?>"
                required>

            <label>Email Address</label>
            <input type="email" name="email"
                placeholder="Enter your email"
                value="<?php echo htmlspecialchars($email); ?>"
                required>

            <label>Password</label>
            <input type="password" name="password"
                id="password" placeholder="Minimum 8 characters"
                minlength="8" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password"
                id="confirm_password"
                placeholder="Confirm your password" required>

            <label>Province</label>
            <select name="province" id="province" required>
                <option value="">Select Province</option>
                <option value="Koshi">Koshi Province</option>
                <option value="Madhesh">Madhesh Province</option>
                <option value="Bagmati">Bagmati Province</option>
                <option value="Gandaki">Gandaki Province</option>
                <option value="Lumbini">Lumbini Province</option>
                <option value="Karnali">Karnali Province</option>
                <option value="Sudurpashchim">Sudurpashchim Province</option>
            </select>

            <label>District</label>
            <select name="district" id="district" required>
                <option value="">Select Province First</option>
            </select>

            <button type="submit" name="register">Register Now</button>

            <button type="reset" class="reset-button">Reset Form</button>
        </form>

        <p class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</div>

</body>
</html>
