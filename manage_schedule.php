<?php
include('../config/db.php');

$error_message = '';
$success_message = '';

// Handle delete request
if (isset($_GET['delete'])) {
    $scheduleID = $_GET['delete'];

    // Start a transaction
    $conn->begin_transaction();

    try {
        // Delete associated seats from available_seat table
        $stmt = $conn->prepare("DELETE FROM available_seat WHERE ScheduleID = ?");
        if ($stmt === false) {
            throw new Exception("Error preparing the statement: " . $conn->error);
        }
        $stmt->bind_param("i", $scheduleID);
        if (!$stmt->execute()) {
            throw new Exception("Database error: " . $stmt->error);
        }
        $stmt->close();

        // Delete the schedule from movie_schedule table
        $stmt = $conn->prepare("DELETE FROM movie_schedule WHERE ScheduleID = ?");
        if ($stmt === false) {
            throw new Exception("Error preparing the statement: " . $conn->error);
        }
        $stmt->bind_param("i", $scheduleID);
        if (!$stmt->execute()) {
            throw new Exception("Database error: " . $stmt->error);
        }
        $stmt->close();

        // Commit the transaction
        $conn->commit();
        $success_message = "Schedule deleted successfully!";
    } catch (Exception $e) {
        // Rollback the transaction
        $conn->rollback();
        $error_message = $e->getMessage();
    }
}

// Fetch all schedules
$schedule_query = "SELECT ms.ScheduleID, m.MovieTitle, ms.StartTime, ms.EndTime, ms.Duration FROM movie_schedule ms JOIN movie m ON ms.MovieID = m.MovieID";
$schedule_result = $conn->query($schedule_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Schedules</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 30px;
            width: 800px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn-edit {
            background-color: #007bff;
            color: #fff;
        }
        .btn-edit:hover {
            background-color: #0056b3;
        }
        .btn-delete {
            background-color: #dc3545;
            color: #fff;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-8 bg-white rounded-lg shadow-lg max-w-4xl animate__animated animate__fadeIn">
        <h2 class="text-2xl font-bold mb-6">Manage Schedules</h2>
        <?php if ($error_message): ?>
            <div class="bg-red-500 text-white p-4 rounded mb-4">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        <?php if ($success_message): ?>
            <div class="bg-green-500 text-white p-4 rounded mb-4">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Movie Title</th>
                    <th class="py-2 px-4 border-b">Start Time</th>
                    <th class="py-2 px-4 border-b">End Time</th>
                    <th class="py-2 px-4 border-b">Duration</th>
                    <th class="py-2 px-4 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($schedule = $schedule_result->fetch_assoc()): ?>
                    <tr>
                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($schedule['MovieTitle']); ?></td>
                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($schedule['StartTime']); ?></td>
                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($schedule['EndTime']); ?></td>
                        <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($schedule['Duration']); ?></td>
                        <td class="py-2 px-4 border-b">
                            <a href="edit_schedule.php?id=<?php echo $schedule['ScheduleID']; ?>" class="btn btn-edit bg-blue-500 text-white py-1 px-3 rounded hover:bg-blue-700">Edit</a>
                            <a href="manage_schedule.php?delete=<?php echo $schedule['ScheduleID']; ?>" class="btn btn-delete bg-red-500 text-white py-1 px-3 rounded hover:bg-red-700" onclick="return confirm('Are you sure you want to delete this schedule?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Tailwind CSS and JS -->
    <script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js"></script>
    <script>
        // JavaScript for handling delete confirmation
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(event) {
                if (!confirm('Are you sure you want to delete this schedule?')) {
                    event.preventDefault();
                }
            });
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>