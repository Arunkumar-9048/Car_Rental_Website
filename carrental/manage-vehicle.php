<?php
include 'includes/config.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['owner_id']) || !isset($_SESSION['owner_name'])) {
    header("Location: login-owner.php");
    exit();
}

// Fetch the vehicles registered under the current owner with brand name
$owner_id = $_SESSION['owner_id'];
$sql = "SELECT v.*, b.BrandName AS VehiclesBrand FROM tblvehicles v 
        JOIN tblbrands b ON v.VehiclesBrand = b.id 
        WHERE v.oid = :owner_id";
$query = $dbh->prepare($sql);
$query->bindParam(':owner_id', $owner_id, PDO::PARAM_INT);
$query->execute();
$vehicles = $query->fetchAll(PDO::FETCH_OBJ);

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $sql = "DELETE FROM tblvehicles WHERE id = :delete_id AND oid = :owner_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
    $query->bindParam(':owner_id', $owner_id, PDO::PARAM_INT);
    $query->execute();

    header("Location: list-vehicles.php");
    exit();
}
?>


<!doctype html>
<html lang="en" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="theme-color" content="#3e454c">
    <title>My Vehicles</title>
    <!-- Add your CSS and stylesheets here -->
</head>

<body>
    <?php include('includes/header-owner.php'); ?>
    <div class="ts-main-content">
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        
                            <div class="panel-body">
                            <div style="margin: 50px auto; width: 80%; max-width: 1200px; text-align: center;">
                            <h2 class="page-title" style="text-align: left;">My Vehicles</h2>
                        <div class="panel panel-default">
                            <div class="panel-heading" style="text-align: left;">Vehicle List</div><br>
                                <table class="table table-striped" style="margin: 0 auto;">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Vehicle Title</th>
                                            <th>Brand</th>
                                            <th>Price/Day</th>
                                            <th>Model Year</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if ($query->rowCount() > 0) {
                                            $cnt = 1;
                                            foreach ($vehicles as $vehicle) {
                                        ?>
                                            
                                                    <tr>
                                                        <td><?php echo htmlentities($cnt); ?></td>
                                                        <td><img src="admin/img/vehicleimages/<?php echo htmlentities($vehicle->Vimage1); ?>" alt="Vehicle Image" width="130" height="100"></td>
                                                        <td><?php echo htmlentities($vehicle->VehiclesTitle); ?></td>
                                                        <td><?php echo htmlentities($vehicle->VehiclesBrand); ?></td> <!-- Brand Name -->
                                                        <td><?php echo htmlentities($vehicle->PricePerDay); ?></td>
                                                        <td><?php echo htmlentities($vehicle->ModelYear); ?></td>
                                                        <td>
                                                            <a href="edit-vehicle.php?id=<?php echo htmlentities($vehicle->id); ?>"><i class="fa fa-pencil" aria-hidden="true"></i></a> |
                                                            <a href="delete-vehicle.php?delete_id=<?php echo htmlentities($vehicle->id); ?>"><i class="fa fa-trash" style="color: red;" aria-hidden="true"></i></a>
                                                        </td>
                                                    </tr>


                                        <?php
                                                $cnt++;
                                            }
                                        } else {
                                            echo "<tr><td colspan='7'>No vehicles found</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'includes/footer-owner.php'; ?>
    
</body>

</html>
