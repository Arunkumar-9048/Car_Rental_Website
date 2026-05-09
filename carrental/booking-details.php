<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['owner_id'])) {
    // If not logged in, redirect to login page
    header("Location: login-owner.php");
    exit();
}

// Include the database configuration file
include('includes/config.php');

// Retrieve the booking ID from the URL
$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

// Fetch the booking details based on the booking ID
try {
    $sql = "SELECT b.*, v.VehiclesTitle, br.BrandName 
            FROM tblbooking b 
            JOIN tblvehicles v ON b.VehicleId = v.id 
            JOIN tblbrands br ON v.VehiclesBrand = br.id
            WHERE b.id = :booking_id";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        $error = "No booking found with that ID.";
    }
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
<?php include 'includes/header-owner.php'; ?>


<div class="container mt-5">
    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php else: ?>
        <h2>Booking Details</h2>
        <table class="table table-bordered">
            <tr>
                <th>Booking Number</th>
                <td><?php echo htmlspecialchars($booking['BookingNumber']); ?></td>
            </tr>
            <tr>
                <th>User Email</th>
                <td><?php echo htmlspecialchars($booking['userEmail']); ?></td>
            </tr>
            <tr>
                <th>Vehicle Brand</th>
                <td><?php echo htmlspecialchars($booking['BrandName']); ?></td>
            </tr>
            <tr>
                <th>Vehicle Title</th>
                <td><?php echo htmlspecialchars($booking['VehiclesTitle']); ?></td>
            </tr>
            <tr>
                <th>From Date</th>
                <td><?php echo htmlspecialchars($booking['FromDate']); ?></td>
            </tr>
            <tr>
                <th>To Date</th>
                <td><?php echo htmlspecialchars($booking['ToDate']); ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?php echo htmlspecialchars($booking['Status'] == 1 ? 'Confirmed' : ($booking['Status'] == 2 ? 'Cancelled' : 'Pending')); ?></td>
            </tr>
            <tr>
                <th>Message</th>
                <td><?php echo htmlspecialchars($booking['message']); ?></td>
            </tr>
            <tr>
                <th>Posting Date</th>
                <td><?php echo htmlspecialchars($booking['PostingDate']); ?></td>
            </tr>
        </table>
        <a href="javascript:history.back()" class="btn btn-secondary">Back to Bookings</a>
    <?php endif; ?>
</div><br><br>
<?php include 'includes/footer-owner.php'; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
