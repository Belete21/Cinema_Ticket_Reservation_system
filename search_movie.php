<?php
// Include atabase connection
include 'config/db.php';

// Handle form submission for searching movies
$movies = [];
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search_movie'])) {
    $title = $_POST['title'];

    // Use a prepared statement to prevent SQL Injection
    $stmt = $conn->prepare("SELECT * FROM movie WHERE MovieTitle = ? OR Director = ?");
    $stmt->bind_param("ss", $title, $title); // "ss" indicates two strings

    // Execute the statement
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();
    $movies = $result->fetch_all(MYSQLI_ASSOC);

    // Close the statement
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Movie</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-image: url('img/bacc.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            color: white;
        }
        .movie-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .movie-card {
            background-color: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            width: 200px;
        }
        .movie-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        .movie-title {
            font-size: 1.2em;
            margin-top: 10px;
        }
        .movie-genre {
            font-size: 1em;
            color: #ccc;
        }
    </style>
</head>
<body>

    <header>
    <?php 
include('header.php');?>
        <h1>Search for Movies</h1>
        <a href="index.php">Back to Home</a>


    <main>
        <form method="POST" action="search_movie.php">
            <label for="title">Movie Title:</label>
            <input type="text" id="title" name="title" required>
            <button type="submit" name="search_movie">Search</button>
        </form>
        </header>
        <?php if (count($movies) > 0): ?>
            <h2>Results:</h2>
            <div class="movie-container">
                <?php foreach ($movies as $movie): ?>
                    <div class="movie-card">
                        <img src="uploads/<?php echo htmlspecialchars($movie['ProfileImage']); ?>" alt="Movie Image" class="movie-image">
                        <div class="movie-title"><?php echo htmlspecialchars($movie['MovieTitle']); ?></div>
                        <div class="movie-genre"><?php echo htmlspecialchars($movie['Genre']); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php elseif (isset($_POST['search_movie'])): ?>
            <p>No movies found with that title.</p>
        <?php endif; ?>
    </main>
    <?php include('footer.php');?>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
