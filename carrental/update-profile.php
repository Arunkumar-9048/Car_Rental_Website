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

// Initialize error/success message variables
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
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));

    // Validate the inputs
    if (empty($name) || empty($email) || empty($phone)) {
        $error = "Name, email, and phone are required.";
    } else {
        // Check if the email or phone already exists for another owner
        $sql_check = "SELECT * FROM tblowners WHERE (email = :email OR phone = :phone) AND id != :id";
        $stmt_check = $dbh->prepare($sql_check);
        $stmt_check->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt_check->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt_check->bindParam(':id', $owner_id, PDO::PARAM_INT);
        $stmt_check->execute();

        if ($stmt_check->rowCount() > 0) {
            $error = "Email or phone number already in use.";
        } else {
            // If a new password is entered, hash it; otherwise, keep the old passwor

            // Update the data in the tblowners table
            try {
                $sql_update = "UPDATE tblowners SET name = :name, email = :email, phone = :phone, pass = :pass WHERE id = :id";
                $stmt_update = $dbh->prepare($sql_update);
                $stmt_update->bindParam(':name', $name, PDO::PARAM_STR);
                $stmt_update->bindParam(':email', $email, PDO::PARAM_STR);
                $stmt_update->bindParam(':phone', $phone, PDO::PARAM_STR);
                $stmt_update->bindParam(':pass', $hashed_password, PDO::PARAM_STR);
                $stmt_update->bindParam(':id', $owner_id, PDO::PARAM_INT);
                $stmt_update->execute();

                $message = "Profile updated successfully!";
            } catch (PDOException $e) {
                $error = "Error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Styling unchanged */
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
    </style>
</head>
<body>
<?php include 'includes/header-owner.php'; ?>
<div class="container">
    <h2>Update Profile</h2>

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

    <?php if (!empty($owner)): ?>
    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" class="form-control" value="<?php echo $owner['name']; ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo $owner['email']; ?>" required>
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" class="form-control" value="<?php echo $owner['phone']; ?>" required pattern="\d{10}" title="Please enter a valid 10-digit phone number">
        </div>



        <button type="submit" class="btn btn-submit btn-block" style="Background-color: #007bff; color: white; font-weight: bold;">Update Profile</button>
    </form>
    <?php endif; ?>
</div><br><br>

<style>
        footer {
            background-color: #343a40;
            color: white;
            padding: 0 20px;
            height: 400px;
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


<footer>
    <div class="container1" style="padding-top: 5%">
        <div class="row" style="padding-left:10%;">
            <!-- About Section -->
            <div class="col-md-4" style="width:20%;">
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
            <div class="col-md-4 footer-map" style="padding-left:10%;">
                <h5>Our Location</h5>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3935.0360725306527!2d76.89306757502473!3d9.50559209057603!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b0648c2aaf0d469%3A0x8fc4ccb02c1a3b8e!2sSREE%20SABAREESA%20COLLEGE!5e0!3m2!1sen!2sin!4v1723968004831!5m2!1sen!2sin"  style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>            </div>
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
