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

$message = "";
$error = "";

// Simulate the logged-in owner's ID for demonstration (in real use, retrieve from session)

// Fetch the current owner data from the database
try {
    $sql = "SELECT * FROM tblowners WHERE id = :id";
    $stmt = $dbh->prepare($sql);
    $stmt->bindParam(':id', $owner_id, PDO::PARAM_INT);
    $stmt->execute();
    $owner = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$owner) {
        $error = "Owner not found.";
    }
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $new_password = htmlspecialchars(trim($_POST['new_password']));
    $confirm_password = htmlspecialchars(trim($_POST['confirm_password']));

    // Validate the inputs
    if (empty($new_password) || empty($confirm_password)) {
        $error = "Both password fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update the password in the tblowners table
        try {
            $sql_update = "UPDATE tblowners SET pass = :pass WHERE id = :id";
            $stmt_update = $dbh->prepare($sql_update);
            $stmt_update->bindParam(':pass', $hashed_password, PDO::PARAM_STR);
            $stmt_update->bindParam(':id', $owner_id, PDO::PARAM_INT);
            $stmt_update->execute();

            $message = "Password updated successfully!";
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
            max-width: 600px;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            margin-bottom: 30px;
        }
        .form-group label {
            font-weight: bold;
        }
        .btn-submit {
            background-color: #007bff;
            color: white;
        }
        .btn-submit:hover {
            background-color: #0056b3;
        }
        .message-box {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        footer {
            background-color: #343a40;
            color: white;
            padding: 20px;
        }
        footer a {
            color: #ddd;
            text-decoration: none;
        }
        footer a:hover {
            color: #fff;
        }
        .footer-map iframe {
            width: 100%;
            height: 200px;
            border: 0;
        }
    </style>
</head>
<body>
<?php include 'includes/header-owner.php'; ?>

<div class="container">
    <h2>Change Password</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success message-box">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger message-box">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-submit btn-block" style="Background-color: #007bff; color: white; font-weight: bold; ">Change Password</button>
    </form>
</div><br><br>

<footer>
    <div class="container1">
        <div class="row" style="padding-left:10%;">
            <!-- About Section -->
            <div class="col-md-4">
                <h5>About Us</h5>
                <p>Our car rental platform provides a seamless way to book vehicles for any occasion, offering a wide range of cars at affordable prices. With easy online booking and flexible rental options, we ensure a smooth and convenient experience for our customers.</p>
            </div>

            <!-- Links Section -->
            <div class="col-md-4" style="padding-left:20%;">
                <h5>Useful Links</h5>
                <ul class="list-unstyled">
                    <li><a href="owner-dashboard.php">Home</a></li>
                    <li><a href="manage-vehicle.php">Vehicles</a></li>
                    <li><a href="contact-owner.php">Contact Us</a></li>
                </ul>
            </div>

            <!-- Map Section -->
            <div class="col-md-4 footer-map">
                <h5>Our Location</h5>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3935.0360725306527!2d76.89306757502473!3d9.50559209057603!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b0648c2aaf0d469%3A0x8fc4ccb02c1a3b8e!2sSREE%20SABAREESA%20COLLEGE!5e0!3m2!1sen!2sin!4v1723968004831!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col text-center">
                <p>&copy; 2024@CarRentalPlatform. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>