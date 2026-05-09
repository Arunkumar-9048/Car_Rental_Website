<?php
include 'includes/config.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['owner_id']) || !isset($_SESSION['owner_name'])) {
    header("Location: login-owner.php");
    exit();
}

// Fetch the vehicle details
if (isset($_GET['id'])) {
    $vehicle_id = intval($_GET['id']);
    $sql = "SELECT * FROM tblvehicles WHERE id = :vehicle_id";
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

// Fetch vehicle brands
$sql = "SELECT * FROM tblbrands";
$query = $dbh->prepare($sql);
$query->execute();
$brands = $query->fetchAll(PDO::FETCH_OBJ);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['VehiclesTitle'];
    $brand = $_POST['VehiclesBrand'];
    $overview = $_POST['VehiclesOverview'];
    $price = $_POST['PricePerDay'];
    $fuelType = $_POST['FuelType'];
    $modelYear = $_POST['ModelYear'];
    $seatingCapacity = $_POST['SeatingCapacity'];
    
    // Handle boolean features
    $airConditioner = isset($_POST['AirConditioner']) ? 1 : null;
    $powerDoorLocks = isset($_POST['PowerDoorLocks']) ? 1 : null;
    $antiLockBrakingSystem = isset($_POST['AntiLockBrakingSystem']) ? 1 : null;
    $brakeAssist = isset($_POST['BrakeAssist']) ? 1 : null;
    $powerSteering = isset($_POST['PowerSteering']) ? 1 : null;
    $driverAirbag = isset($_POST['DriverAirbag']) ? 1 : null;
    $passengerAirbag = isset($_POST['PassengerAirbag']) ? 1 : null;
    $powerWindows = isset($_POST['PowerWindows']) ? 1 : null;
    $cdPlayer = isset($_POST['CDPlayer']) ? 1 : null;
    $centralLocking = isset($_POST['CentralLocking']) ? 1 : null;
    $crashSensor = isset($_POST['CrashSensor']) ? 1 : null;
    $leatherSeats = isset($_POST['LeatherSeats']) ? 1 : null;
    
    // Update query
    $sql = "UPDATE tblvehicles SET 
                VehiclesTitle = :title,
                VehiclesBrand = :brand,
                VehiclesOverview = :overview,
                PricePerDay = :price,
                FuelType = :fuelType,
                ModelYear = :modelYear,
                SeatingCapacity = :seatingCapacity,
                AirConditioner = :airConditioner,
                PowerDoorLocks = :powerDoorLocks,
                AntiLockBrakingSystem = :antiLockBrakingSystem,
                BrakeAssist = :brakeAssist,
                PowerSteering = :powerSteering,
                DriverAirbag = :driverAirbag,
                PassengerAirbag = :passengerAirbag,
                PowerWindows = :powerWindows,
                CDPlayer = :cdPlayer,
                CentralLocking = :centralLocking,
                CrashSensor = :crashSensor,
                LeatherSeats = :leatherSeats,
                UpdationDate = NOW()
            WHERE id = :vehicle_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':title', $title);
    $query->bindParam(':brand', $brand);
    $query->bindParam(':overview', $overview);
    $query->bindParam(':price', $price);
    $query->bindParam(':fuelType', $fuelType);
    $query->bindParam(':modelYear', $modelYear);
    $query->bindParam(':seatingCapacity', $seatingCapacity);
    $query->bindParam(':airConditioner', $airConditioner);
    $query->bindParam(':powerDoorLocks', $powerDoorLocks);
    $query->bindParam(':antiLockBrakingSystem', $antiLockBrakingSystem);
    $query->bindParam(':brakeAssist', $brakeAssist);
    $query->bindParam(':powerSteering', $powerSteering);
    $query->bindParam(':driverAirbag', $driverAirbag);
    $query->bindParam(':passengerAirbag', $passengerAirbag);
    $query->bindParam(':powerWindows', $powerWindows);
    $query->bindParam(':cdPlayer', $cdPlayer);
    $query->bindParam(':centralLocking', $centralLocking);
    $query->bindParam(':crashSensor', $crashSensor);
    $query->bindParam(':leatherSeats', $leatherSeats);
    $query->bindParam(':vehicle_id', $vehicle_id, PDO::PARAM_INT);
    $query->execute();

    header("Location: manage-vehicle.php");
    exit();
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Vehicle</title>
    <!-- Add your CSS and stylesheets here -->
</head>
<body>
    <?php include('includes/header-owner.php'); ?>

    <div style="margin: 50px auto; width: 80%; max-width: 800px; padding: 20px; background-color: #f8f9fa; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px;">
        <h3 style="text-align: center; margin-bottom: 30px;">Edit Vehicle Details</h3>
        
        <form method="post" action="">
            <div class="form-group mb-3">
                <label for="VehiclesTitle" class="form-label">Vehicle Title:</label>
                <input type="text" name="VehiclesTitle" id="VehiclesTitle" class="form-control" value="<?php echo htmlentities($vehicle->VehiclesTitle); ?>" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="VehiclesBrand" class="form-label">Brand:</label>
                <select name="VehiclesBrand" id="VehiclesBrand" class="form-control" required>
                    <?php foreach ($brands as $brand) { ?>
                        <option value="<?php echo $brand->id; ?>" <?php if ($brand->id == $vehicle->VehiclesBrand) echo 'selected'; ?>>
                            <?php echo htmlentities($brand->BrandName); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            
            <div class="form-group mb-3">
                <label for="VehiclesOverview" class="form-label">Overview:</label>
                <textarea name="VehiclesOverview" id="VehiclesOverview" class="form-control" rows="4" required><?php echo htmlentities($vehicle->VehiclesOverview); ?></textarea>
            </div>
            
            <div class="form-group mb-3">
                <label for="PricePerDay" class="form-label">Price/Day:</label>
                <input type="text" name="PricePerDay" id="PricePerDay" class="form-control" value="<?php echo htmlentities($vehicle->PricePerDay); ?>" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="FuelType" class="form-label">Fuel Type:</label>
                <input type="text" name="FuelType" id="FuelType" class="form-control" value="<?php echo htmlentities($vehicle->FuelType); ?>" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="ModelYear" class="form-label">Model Year:</label>
                <input type="text" name="ModelYear" id="ModelYear" class="form-control" value="<?php echo htmlentities($vehicle->ModelYear); ?>" required>
            </div>
            
            <div class="form-group mb-3">
                <label for="SeatingCapacity" class="form-label">Seating Capacity:</label>
                <input type="number" name="SeatingCapacity" id="SeatingCapacity" class="form-control" value="<?php echo htmlentities($vehicle->SeatingCapacity); ?>" required>
            </div>
            
            <div class="form-group mb-3">
                <label class="form-label">Features:</label><br>
                <div class="form-check">
                    <input type="checkbox" name="AirConditioner" id="AirConditioner" class="form-check-input" <?php if ($vehicle->AirConditioner) echo 'checked'; ?>>
                    <label for="AirConditioner" class="form-check-label">Air Conditioner</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="PowerDoorLocks" id="PowerDoorLocks" class="form-check-input" <?php if ($vehicle->PowerDoorLocks) echo 'checked'; ?>>
                    <label for="PowerDoorLocks" class="form-check-label">Power Door Locks</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="AntiLockBrakingSystem" id="AntiLockBrakingSystem" class="form-check-input" <?php if ($vehicle->AntiLockBrakingSystem) echo 'checked'; ?>>
                    <label for="AntiLockBrakingSystem" class="form-check-label">Anti-Lock Braking System</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="BrakeAssist" id="BrakeAssist" class="form-check-input" <?php if ($vehicle->BrakeAssist) echo 'checked'; ?>>
                    <label for="BrakeAssist" class="form-check-label">Brake Assist</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="PowerSteering" id="PowerSteering" class="form-check-input" <?php if ($vehicle->PowerSteering) echo 'checked'; ?>>
                    <label for="PowerSteering" class="form-check-label">Power Steering</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="DriverAirbag" id="DriverAirbag" class="form-check-input" <?php if ($vehicle->DriverAirbag) echo 'checked'; ?>>
                    <label for="DriverAirbag" class="form-check-label">Driver Airbag</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="PassengerAirbag" id="PassengerAirbag" class="form-check-input" <?php if ($vehicle->PassengerAirbag) echo 'checked'; ?>>
                    <label for="PassengerAirbag" class="form-check-label">Passenger Airbag</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="PowerWindows" id="PowerWindows" class="form-check-input" <?php if ($vehicle->PowerWindows) echo 'checked'; ?>>
                    <label for="PowerWindows" class="form-check-label">Power Windows</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="CDPlayer" id="CDPlayer" class="form-check-input" <?php if ($vehicle->CDPlayer) echo 'checked'; ?>>
                    <label for="CDPlayer" class="form-check-label">CD Player</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="CentralLocking" id="CentralLocking" class="form-check-input" <?php if ($vehicle->CentralLocking) echo 'checked'; ?>>
                    <label for="CentralLocking" class="form-check-label">Central Locking</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="CrashSensor" id="CrashSensor" class="form-check-input" <?php if ($vehicle->CrashSensor) echo 'checked'; ?>>
                    <label for="CrashSensor" class="form-check-label">Crash Sensor</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="LeatherSeats" id="LeatherSeats" class="form-check-input" <?php if ($vehicle->LeatherSeats) echo 'checked'; ?>>
                    <label for="LeatherSeats" class="form-check-label">Leather Seats</label>
                </div>
            </div>
            
            <div class="form-group d-flex justify-content-between">
                <button type="submit" class="btn btn-primary px-4">Update Vehicle</button>
                <a href="manage-vehicles.php" class="btn btn-secondary px-4">Cancel</a>
            </div>
        </form>
    </div>
    <?php include 'includes/footer-owner.php'; ?>

</body>
</html>
