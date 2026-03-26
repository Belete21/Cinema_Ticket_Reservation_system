<?php
// Include database connection
include '../config/db.php';
session_start();

// Check if the user is logged in and is an administrator
if (!isset($_SESSION['sturecmsaid'])) {
    header('Location: login.php'); // Redirect to login if not logged in
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_administrator'])) {
    // Collect and sanitize form data
    $fname = trim($_POST['fname']);
    $lname = trim($_POST['lname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $sex = $_POST['sex'];
    $age = (int) $_POST['age'];
    $officePhone = trim($_POST['officePhone']);

    // Basic validation for required fields
    if (empty($fname) || empty($lname) || empty($email) || empty($phone) || empty($username) || empty($password) || empty($sex) || empty($age) || empty($officePhone)) {
        $error_message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } elseif (!is_numeric($phone) || strlen($phone) < 10) {
        $error_message = "Invalid phone number.";
    } elseif ($age < 18 || $age > 100) {
        $error_message = "Age must be between 18 and 100.";
    } elseif (strlen($username) < 5) {
        $error_message = "Username must be at least 5 characters long.";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if the username or email already exists
        $stmt = $conn->prepare("SELECT * FROM user WHERE Username = ? OR Email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $error_message = "Username or email already exists.";
        } else {
            // Insert into user table first
            $stmt = $conn->prepare("INSERT INTO user (Fname, Lname, Email, Phone, Username, Password, Sex, Age, Role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Admin')");
            $stmt->bind_param("sssssssi", $fname, $lname, $email, $phone, $username, $hashed_password, $sex, $age);

            if ($stmt->execute()) {
                $userID = $stmt->insert_id; // Get the inserted user ID

                // Insert into administrator table
                $stmt = $conn->prepare("INSERT INTO administrator (UserID, OfficePhone) VALUES (?, ?)");
                $stmt->bind_param("is", $userID, $officePhone);

                if ($stmt->execute()) {
                    $success_message = "Administrator added successfully!";
                    // Clear form data after successful submission
                    $_POST = [];
                } else {
                    $error_message = "Error: " . $stmt->error;
                }
            } else {
                $error_message = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Administrator</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<div class="container my-4">
    <h1 class="text-center mb-4">Add New Administrator</h1>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
    <?php elseif (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <form method="POST" action="add_administrator.php">
        <div class="form-group">
            <label for="fname">First Name:</label>
            <input type="text" class="form-control" id="fname" name="fname" value="<?php echo isset($_POST['fname']) ? htmlspecialchars($_POST['fname']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="lname">Last Name:</label>
            <input type="text" class="form-control" id="lname" name="lname" value="<?php echo isset($_POST['lname']) ? htmlspecialchars($_POST['lname']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone:</label>
            <input type="text" class="form-control" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" class="form-control" id="username" name="username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" class="form-control" id="password" name="password" value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="sex">Gender:</label>
            <select id="sex" name="sex" class="form-control" required>
                <option value="Male" <?php echo isset($_POST['sex']) && $_POST['sex'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo isset($_POST['sex']) && $_POST['sex'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo isset($_POST['sex']) && $_POST['sex'] == 'Other' ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>
        <div class="form-group">
            <label for="age">Age:</label>
            <input type="number" class="form-control" id="age" name="age" value="<?php echo isset($_POST['age']) ? htmlspecialchars($_POST['age']) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="officePhone">Office Phone:</label>
            <input type="text" class="form-control" id="officePhone" name="officePhone" value="<?php echo isset($_POST['officePhone']) ? htmlspecialchars($_POST['officePhone']) : ''; ?>" required>
        </div>
        <button type="submit" name="add_administrator" class="btn btn-primary">Add Administrator</button>
    </form>
</div>
</body>
</html>
