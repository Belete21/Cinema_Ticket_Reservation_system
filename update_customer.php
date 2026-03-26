<?php
// Include database connection
include '../config/db.php'; 

// Check if CustomerID is set in URL
if (isset($_GET['CustomerID'])) {
    $customer_id = $_GET['CustomerID'];

    // Fetch customer details from the database
    $sql = "SELECT * FROM customer WHERE CustomerID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();

    if (!$customer) {
        echo "Customer not found!";
        exit;
    }
} else {
    echo "Invalid request!";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['Fname'];
    $lname = $_POST['Lname'];
    $email = $_POST['Email'];
    $sex = $_POST['Sex'];
    $age = $_POST['Age'];

    // Update query
    $update_sql = "UPDATE customer SET Fname=?, Lname=?, Email=?, Sex=?, Age=? WHERE CustomerID=?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("ssssii", $fname, $lname, $email, $sex, $age, $customer_id);

    if ($update_stmt->execute()) {
        echo "<script>alert('Customer updated successfully!'); window.location.href='customer_list.php';</script>";
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Customer</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
        }
        form {
            max-width: 400px;
            margin: auto;
            background: #f4f4f4;
            padding: 20px;
            border-radius: 10px;
        }
        label {
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 10px 0;
        }
        button {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>

    <h2>Update Customer</h2>
    <form method="POST">
        <label>First Name:</label>
        <input type="text" name="Fname" value="<?= htmlspecialchars($customer['Fname']) ?>" required>

        <label>Last Name:</label>
        <input type="text" name="Lname" value="<?= htmlspecialchars($customer['Lname']) ?>" required>

        <label>Email:</label>
        <input type="email" name="Email" value="<?= htmlspecialchars($customer['Email']) ?>" required>

        <label>Sex:</label>
        <select name="Sex" required>
            <option value="Male" <?= $customer['Sex'] == 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $customer['Sex'] == 'Female' ? 'selected' : '' ?>>Female</option>
        </select>

        <label>Age:</label>
        <input type="number" name="Age" value="<?= htmlspecialchars($customer['Age']) ?>" required>

        <button type="submit">Update</button>
    </form>

</body>
</html>
