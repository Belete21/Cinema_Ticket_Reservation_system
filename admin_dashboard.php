<?php
session_start();
include('../config/db.php');

// Check if the user is logged in and has the appropriate role
if (!isset($_SESSION['sturecmsaid'])) {
    header('location:logout.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard - Movie Ticket Reservation</title>
    <link rel="stylesheet" href="vendors/simple-line-icons/css/simple-line-icons.css">
    <link rel="stylesheet" href="vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="vendors/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="vendors/chartist/chartist.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/style.css.map">
</head>
<body>
<div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <?php include_once('includes/header.php'); ?>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_sidebar.html -->
        <?php include_once('includes/sidebar.php'); ?>
        <!-- partial -->
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="row">
                    <div class="col-md-12 grid-margin">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="d-sm-flex align-items-baseline report-summary-header">
                                            <h5 class="font-weight-semibold">Report Summary</h5>
                                            <span class="ml-auto">Updated Report</span>
                                            <button class="btn btn-icons border-0 p-2">
                                                <i class="icon-refresh"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row report-inner-cards-wrapper">
                                    <div class="col-md-6 col-xl report-inner-card">
                                        <div class="inner-card-text">
                                            <?php 
                                                // Database query for Total Movies
                                                $sql1 = "SELECT * FROM movie";
                                                $query1 = mysqli_query($conn, $sql1);
                                                
                                                if ($query1 === false) {
                                                    // If query fails, log the error
                                                    die('Error executing query: ' . mysqli_error($conn));
                                                }
                                            
                                                $totclass = mysqli_num_rows($query1);
                                            ?>
                                            <span class="report-title">Movie</span>
                                            <h4><?php echo htmlentities($totclass); ?></h4>
                                            <a href="movie_list.php"><span class="report-count"> View movie</span></a>
                                        </div>
                                        <div class="inner-card-icon bg-success">
                                            <i class="icon-book-open"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-xl report-inner-card">
                                        <div class="inner-card-text">
                                            <?php 
                                                // Database query for Total Customers
                                                $sql2 = "SELECT * FROM user WHERE Role = 'Customer'";
                                                $query2 = mysqli_query($conn, $sql2);
                                                
                                                if ($query2 === false) {
                                                    // If query fails, log the error
                                                    die('Error executing query: ' . mysqli_error($conn));
                                                }
                                                
                                                $totstu = mysqli_num_rows($query2);
                                            ?>
                                            <span class="report-title">Customer</span>
                                            <h4><?php echo htmlentities($totstu); ?></h4>
                                            <a href="customer_list.php"><span class="report-count"> customer list</span></a>
                                        </div>
                                        <div class="inner-card-icon bg-danger">
                                            <i class="icon-user"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-xl report-inner-card">
                                        <div class="inner-card-text">
                                            <?php 
                                                // Database query for Total Staff
                                                $sql3 = "SELECT * FROM staff";
                                                $query3 = mysqli_query($conn, $sql3);
                                                
                                                if ($query3 === false) {
                                                    // If query fails, log the error
                                                    die('Error executing query: ' . mysqli_error($conn));
                                                }
                                                
                                                $totnotice = mysqli_num_rows($query3);
                                            ?>
                                            <span class="report-title">Staff</span>
                                            <h4><?php echo htmlentities($totnotice); ?></h4>
                                            <a href="staff_list.php"><span class="report-count"> staff list</span></a>
                                        </div>
                                        <div class="inner-card-icon bg-warning">
                                            <i class="icon-user"></i>
                                        </div>
                                    </div>
                                </div>
                                <hr />
                                <div class="row report-inner-cards-wrapper">
                                    <div class="col-md-6 col-xl report-inner-card">
                                        <div class="inner-card-text">
                                            <?php 
                                                // Database query for Total Tickets
                                                $sql4 = "SELECT * FROM ticket";
                                                $query4 = mysqli_query($conn, $sql4);
                                                
                                                if ($query4 === false) {
                                                    // If query fails, log the error
                                                    die('Error executing query: ' . mysqli_error($conn));
                                                }
                                                
                                                $totticket = mysqli_num_rows($query4);
                                            ?>
                                            <span class="report-title">Ticket</span>
                                            <h4><?php echo htmlentities($totticket); ?></h4>
                                            <a href="ticket_list.php"><span class="report-count"> View tickets</span></a>
                                        </div>
                                        <div class="inner-card-icon bg-info">
                                            <i class="icon-doc"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php include_once('includes/footer.php'); ?>
            </div>
        </div>
    </div>
</div>
<script src="vendors/js/vendor.bundle.base.js"></script>
<script src="vendors/chart.js/Chart.min.js"></script>
<script src="vendors/moment/moment.min.js"></script>
<script src="vendors/daterangepicker/daterangepicker.js"></script>
<script src="vendors/chartist/chartist.min.js"></script>
<script src="js/off-canvas.js"></script>
<script src="js/misc.js"></script>
<script src="js/dashboard.js"></script>
</body>
</html>
