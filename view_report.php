<?php
// Include database connection
include '../config/db.php';

// Fetch all reports for display
$sql = "SELECT * FROM report";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Report</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>View Reports</h1>
        <a href="../index.php">Back to Home</a>
    </header>
    <main>
        <h2>Report List</h2>
        <table>
            <thead>
                <tr>
                    <th>Report Date</th>
                    <th>Report Details</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($report = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $report['ReportDate']; ?></td>
                    <td><?php echo $report['ReportDetail']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
