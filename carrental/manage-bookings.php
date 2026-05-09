<?php
// Start the session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['owner_id'])) {
    // If not logged in, redirect to login page
    header("Location: login-owner.php");
    exit();
}

// Retrieve user information from session
$owner_id = $_SESSION['owner_id'];

// Include the database configuration file
include('includes/config.php');

// Handle status update form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    try {
        $update_sql = "UPDATE tblbooking SET Status = :status WHERE id = :booking_id";
        $update_stmt = $dbh->prepare($update_sql);
        $update_stmt->bindParam(':status', $status, PDO::PARAM_INT);
        $update_stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $update_stmt->execute();

        // Optional: Show a success message
        $message = "Booking status updated successfully.";
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Fetch the bookings
try {
    $sql = "SELECT b.id, b.BookingNumber, b.userEmail, b.VehicleId, b.FromDate, b.ToDate, b.message, b.Status, b.PostingDate, v.VehiclesTitle, br.BrandName
            FROM tblbooking b
            JOIN tblvehicles v ON b.VehicleId = v.id
            JOIN tblbrands br ON v.VehiclesBrand = br.id
            WHERE v.oid = :owner_id AND b.Status = 0";
    
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':owner_id', $owner_id, PDO::PARAM_INT);
    $stmt->execute();
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Bookings</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            margin-top: 80px; /* Adjust this to match the height of your fixed header */
            padding: 20px;
        }
        .header {
            background-color: #333;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .status-dropdown {
            width: 120px;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-control {
            display: inline-block;
            width: auto;
            vertical-align: middle;
        }
        .form-control.select {
            width: auto;
        }
        .btn-update {
            margin: 0;
        }
    </style>
</head>
<body>

<?php include 'includes/header-owner.php'; ?>

<div class="container">
    <?php if (isset($message)): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($bookings): ?>
        <form method="post" action="">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Booking Number</th>
                        <th>User Email</th>
                        <th>Vehicle Title</th>
                        <th>Vehicle Brand</th>
                        <th>From Date</th>
                        <th>To Date</th>
                        <th>Message</th>
                        <th>Posting Date</th>
                        <th>Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['BookingNumber']); ?></td>
                            <td><?php echo htmlspecialchars($booking['userEmail']); ?></td>
                            <td><?php echo htmlspecialchars($booking['VehiclesTitle']); ?></td>
                            <td><?php echo htmlspecialchars($booking['BrandName']); ?></td>
                            <td><?php echo htmlspecialchars($booking['FromDate']); ?></td>
                            <td><?php echo htmlspecialchars($booking['ToDate']); ?></td>
                            <td><?php echo htmlspecialchars($booking['message']); ?></td>
                            <td><?php echo htmlspecialchars($booking['PostingDate']); ?></td>
                            <td>
                                <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking['id']); ?>">
                                <div class="form-group">
                                    <select name="status" class="form-control status-dropdown">
                                        <option value="1" <?php echo $booking['Status'] == 1 ? 'selected' : ''; ?>>Confirm</option>
                                        <option value="2" <?php echo $booking['Status'] == 2 ? 'selected' : ''; ?>>Cancel</option>
                                    </select>
                                </div>
                                <button type="submit" name="update_status" class="btn btn-primary btn-update">Update</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </form>
    <?php else: ?>
        <p>No bookings found.</p>
    <?php endif; ?>
</div><br><br>
<?php include 'includes/footer-owner.php'; ?>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
