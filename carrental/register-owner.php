<?php
// Include the database connection file
include('includes/config.php');

// Initialize variables
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // Encrypt the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if the email or phone already exists
    $sql_check = "SELECT * FROM tblowners WHERE email = :email OR phone = :phone";
    $query_check = $dbh->prepare($sql_check);
    $query_check->bindParam(':email', $email, PDO::PARAM_STR);
    $query_check->bindParam(':phone', $phone, PDO::PARAM_STR);
    $query_check->execute();

    if ($query_check->rowCount() > 0) {
        $error = "Email or Phone already exists!";
    } else {
        // Prepare the SQL query to insert the data
        $sql_insert = "INSERT INTO tblowners (name, email, phone, pass) VALUES (:name, :email, :phone, :pass)";
        $query_insert = $dbh->prepare($sql_insert);

        // Bind the parameters
        $query_insert->bindParam(':name', $name, PDO::PARAM_STR);
        $query_insert->bindParam(':email', $email, PDO::PARAM_STR);
        $query_insert->bindParam(':phone', $phone, PDO::PARAM_STR);
        $query_insert->bindParam(':pass', $hashed_password, PDO::PARAM_STR);

        // Execute the query
        if ($query_insert->execute()) {
            $success = "Registration successful!";
        } else {
            $error = "Error: Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Registration</title>
    <style>
        body {
        background-image: url('assets/images/rc2.jpg');
        background-size: cover; /* Ensures the image covers the entire background */
        background-position: center; /* Centers the image */
        background-repeat: no-repeat; /* Prevents the image from repeating */
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        min-height: 100vh;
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
        }
        .header a {
            text-decoration: none;
            color: #fff;
            padding: 10px 20px;
            margin: 0 10px;
            background-color: #007bff;
            border-radius: 5px;
        }
        .header a:hover {
            background-color: #0056b3;
        }
        .container {
            background-color: transparent;
            background-color: rgb(5, 1, 3, 0.3); /* Optional: Adds a semi-transparent background for better visibility */
            backdrop-filter: blur(7px); /* Applies the blur effect to the background */
            border-radius: 8px; /* Optional: Rounds the corners */
            padding: 20px; /* Optional: Adds padding inside the container */
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
            margin-top: 100px; /* Adjust this to add space below the fixed header */
            color: white;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #f5c6cb;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
            border: 1px solid #c3e6cb;
        }
        label {
            display: block;
            margin: 15px 0 5px;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 20px;
            border-radius: 5px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        button {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <div class="header">
    </div>

    <div class="container">
        <h2>Owner Registration</h2>
        
        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form action="register-owner.php" method="POST">
            <input type="text" id="name" name="name" placeholder="Name" required>

            <input type="email" id="email" name="email" placeholder="Email" required>

            <input type="text" id="phone" name="phone" placeholder="Phone" pattern="\d{10}" title="Phone number must be exactly 10 digits" required>

            <input type="password" id="password" name="password" placeholder="Password" required>

            <button type="submit">Register</button><br><br>
            <a href="login-owner.php" style="text-align: left; text-decoration: none; color: red;">Login</a>
        </form>
    </div>

</body>
</html>
