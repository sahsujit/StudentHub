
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

$stmt = $conn->prepare(
    "SELECT name, email, province, district
     FROM students WHERE id = ?"
);
$stmt->bind_param("i", $studentId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    header("Location: logout.php");
    exit;
}

$name = $student["name"];
$email = $student["email"];
$province = $student["province"];
$district = $student["district"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $province = $_POST["province"] ?? "";
    $district = $_POST["district"] ?? "";

    if ($name === "") {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if ($province === "" || $district === "") {
        $errors[] = "Select your province and district.";
    }

    // Check whether another student uses this email
    if (empty($errors)) {
        $check = $conn->prepare(
            "SELECT id FROM students WHERE email = ? AND id != ?"
        );
        $check->bind_param("si", $email, $studentId);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $errors[] = "This email is already used by another student.";
        }

        $check->close();
    }

    // Update student information
    if (empty($errors)) {
        $update = $conn->prepare(
            "UPDATE students
             SET name = ?, email = ?, province = ?, district = ?
             WHERE id = ?"
        );

        $update->bind_param(
            "ssssi",
            $name,
            $email,
            $province,
            $district,
            $studentId
        );

        if ($update->execute()) {
            $_SESSION["student_name"] = $name;
            $_SESSION["student_email"] = $email;
            $success = "Profile updated successfully!";
        } else {
            $errors[] = "Unable to update profile. Please try again.";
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
    <title>Update Profile</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<div class="auth-container">
    <div class="auth-card">

        <h1>Update Profile</h1>
        <p class="subtitle">Edit your personal information</p>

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

        <form method="POST" action="update_profile.php">

            <label>Full Name</label>
            <input type="text" name="name"
                value="<?php echo htmlspecialchars($name); ?>" required>

            <label>Email Address</label>
            <input type="email" name="email"
                value="<?php echo htmlspecialchars($email); ?>" required>

            <label>Province</label>
            <select name="province" id="province" required>
                <option value="">Select Province</option>

                <?php
                $provinces = [
                    "Koshi", "Madhesh", "Bagmati", "Gandaki",
                    "Lumbini", "Karnali", "Sudurpashchim"
                ];

                foreach ($provinces as $item):
                ?>
                    <option value="<?php echo htmlspecialchars($item); ?>"
                        <?php echo $province === $item ? "selected" : ""; ?>>
                        <?php echo htmlspecialchars($item); ?> Province
                    </option>
                <?php endforeach; ?>
            </select>

            <label>District</label>
            <select name="district" id="district"
                data-selected="<?php echo htmlspecialchars($district); ?>"
                required>
                <option value="">Select District</option>
            </select>

            <button type="submit">Save Changes</button>

            <a href="dashboard.php"
                style="display:block;text-align:center;margin-top:18px;color:#4f46e5;text-decoration:none;">
                Back to Dashboard
            </a>

        </form>
    </div>
</div>

</body>
</html>
