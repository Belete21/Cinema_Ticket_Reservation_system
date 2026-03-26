<?php
// Include the database connection
include '../config/db.php'; // Adjust the filename if necessary

// Query to select all rows from the user table where Role is 'Customer'
$sql = "SELECT UserID, Fname, Lname, Email, Phone, Username, Sex, Age, RegistrationDate 
        FROM user 
        WHERE Role = 'Customer'";
$result = $conn->query($sql);

// Check for query execution errors
if ($result === false) {
    die("Error executing the query: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer List</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container my-4">
        <h1 class="text-center mb-4">Customer List</h1>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>UserID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Username</th>
                        <th>Sex</th>
                        <th>Age</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['UserID']}</td>
                                <td>{$row['Fname']}</td>
                                <td>{$row['Lname']}</td>
                                <td>{$row['Email']}</td>
                                <td>{$row['Phone']}</td>
                                <td>{$row['Username']}</td>
                                <td>{$row['Sex']}</td>
                                <td>{$row['Age']}</td>
                                <td>{$row['RegistrationDate']}</td>
                                <td>
                                    <a href='update_customer.php?UserID={$row['UserID']}' class='btn btn-success btn-sm'>
                                        <i class='fas fa-edit'></i> Update
                                    </a>
                                    <a href='delete_customer.php?UserID={$row['UserID']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this customer?\")'>
                                        <i class='fas fa-trash'></i> Delete
                                    </a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='10' class='text-center'>No customers found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <a href="admin_dashboard.php" class="btn btn-primary"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
