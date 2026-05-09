<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['owner_id']) || !isset($_SESSION['owner_name'])) {
    // If not logged in, redirect to login page
    header("Location: login-owner.php");
    exit();
}

// Retrieve user information from session
$owner_id = $_SESSION['owner_id'];
$owner_name = $_SESSION['owner_name'];

// Include the database configuration file
include('includes/config.php');

// Function to handle query errors
function handleQueryError($stmt) {
    echo "Query failed: " . $stmt->errorInfo()[2];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .header {
            width: 100%;
            background-color: #333;
            padding: 15px 0;
            text-align: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            color: white;
        }
        .header a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
        }
        .container {
            margin-top: 80px; /* Adjust this to match the height of your fixed header */
            padding: 20px;
        }
        .welcome {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .logout {
            padding: 10px 20px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .logout:hover {
            background-color: #c82333;
        }
        .box {
            padding: 20px;
            text-align: center;
            border-radius: 10px;
            color: white;
            margin-bottom: 20px;
            transition: transform 0.3s ease-in-out;
        }
        .box:hover {
            transform: scale(1.05);
        }
        .box a {
            color: white;
            text-decoration: none;
        }
        .vehicles { background-color: #28a745; }
        .new-bookings { background-color: #17a2b8; }
        .confirmed-bookings { background-color: #ffc107; }
        .cancelled-bookings { background-color: #dc3545; }
    </style>
</style>
</head>
<body>

<?php include 'includes/header-owner.php'; ?>

<div class="container"><br><br>
    <div class="welcome">
        Hello, <?php echo htmlspecialchars($owner_name); ?>! Welcome to your dashboard.
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="box vehicles">
                <a href="manage-vehicle.php">
                    <h3>
                        <?php
                        // Count vehicles for the owner
                        $sql = "SELECT COUNT(*) AS total_count FROM tblvehicles WHERE oid = :owner_id";
                        $stmt = $dbh->prepare($sql);
                        $stmt->bindParam(':owner_id', $owner_id, PDO::PARAM_INT);

                        if ($stmt->execute()) {
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            echo htmlentities($row['total_count']);
                        } else {
                            handleQueryError($stmt);
                        }
                        ?>
                    </h3>
                    <h5>Vehicles</h5>
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box new-bookings">
                <a href="manage-bookings.php">
                    <h3>
                        <?php
                        // Count new bookings
                        $sql = "SELECT COUNT(*) AS total_count FROM tblbooking WHERE Status = 0 AND VehicleId IN (SELECT id FROM tblvehicles WHERE oid = :owner_id)";
                        $stmt = $dbh->prepare($sql);
                        $stmt->bindParam(':owner_id', $owner_id, PDO::PARAM_INT);

                        if ($stmt->execute()) {
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            echo htmlentities($row['total_count']);
                        } else {
                            handleQueryError($stmt);
                        }
                        ?>
                    </h3>
                    <h5>New Bookings</h5>
                </a>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="box confirmed-bookings">
                <a href="confirmed-bookings.php">
                    <h3>
                        <?php
                        // Count confirmed bookings
                        $sql = "SELECT COUNT(*) AS total_count FROM tblbooking WHERE Status = 1 AND VehicleId IN (SELECT id FROM tblvehicles WHERE oid = :owner_id)";
                        $stmt = $dbh->prepare($sql);
                        $stmt->bindParam(':owner_id', $owner_id, PDO::PARAM_INT);

                        if ($stmt->execute()) {
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            echo htmlentities($row['total_count']);
                        } else {
                            handleQueryError($stmt);
                        }
                        ?>
                    </h3>
                    <h5>Confirmed Bookings</h5>
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="box cancelled-bookings">
                <a href="cancelled-bookings.php">
                    <h3>
                        <?php
                        // Count cancelled bookings
                        $sql = "SELECT COUNT(*) AS total_count FROM tblbooking WHERE Status = 2 AND VehicleId IN (SELECT id FROM tblvehicles WHERE oid = :owner_id)";
                        $stmt = $dbh->prepare($sql);
                        $stmt->bindParam(':owner_id', $owner_id, PDO::PARAM_INT);

                        if ($stmt->execute()) {
                            $row = $stmt->fetch(PDO::FETCH_ASSOC);
                            echo htmlentities($row['total_count']);
                        } else {
                            handleQueryError($stmt);
                        }
                        ?>
                    </h3>
                    <h5>Cancelled Bookings</h5>
                </a>
            </div>
        </div>
    </div>
</div>
<?php include 'includes/footer-owner.php'; ?>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>