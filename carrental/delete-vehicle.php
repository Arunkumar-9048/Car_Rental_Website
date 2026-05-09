<?php
include 'includes/config.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['owner_id']) || !isset($_SESSION['owner_name'])) {
    header("Location: login-owner.php");
    exit();
}

// Check if delete_id is provided
if (isset($_GET['delete_id'])) {
    $vehicle_id = intval($_GET['delete_id']);

    // Check if form was submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
            // Delete vehicle from the database
            $sql = "DELETE FROM tblvehicles WHERE id = :vehicle_id";
            $query = $dbh->prepare($sql);
            $query->bindParam(':vehicle_id', $vehicle_id, PDO::PARAM_INT);
            $query->execute();

            // Redirect to manage vehicles page
            header("Location: manage-vehicle.php?status=deleted");
            exit();
        } else {
            // Redirect to manage vehicles page if not confirmed
            header("Location: manage-vehicle.php");
            exit();
        }
    }

    // Fetch vehicle details for confirmation message
    $sql = "SELECT VehiclesTitle FROM tblvehicles WHERE id = :vehicle_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':vehicle_id', $vehicle_id, PDO::PARAM_INT);
    $query->execute();
    $vehicle = $query->fetch(PDO::FETCH_OBJ);

    if (!$vehicle) {
        echo "Vehicle not found!";
        exit();
    }
} else {
    echo "No vehicle ID provided!";
    exit();
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Vehicle</title>
    <!-- Add your CSS and stylesheets here -->
</head>
<body>
    <?php include('includes/header-owner.php'); ?>

    <div style="margin: 50px auto; width: 80%; max-width: 600px; padding: 20px; background-color: #f8f9fa; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px;">
        <h3 style="text-align: center; margin-bottom: 30px;">Delete Vehicle</h3>
        
        <form method="post" action="">
            <div style="text-align: center; margin-bottom: 20px;">
                <p>Are you sure you want to delete the vehicle titled "<strong><?php echo htmlentities($vehicle->VehiclesTitle); ?></strong>"?</p>
                <input type="hidden" name="confirm" value="yes">
                <button type="submit" class="btn btn-danger px-4">Yes, Delete</button>
                <a href="manage-vehicle.php" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
