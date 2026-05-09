<?php
// Include the database connection file
include('includes/config.php');

// Initialize variables
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare the SQL query to fetch the owner data
    $sql = "SELECT * FROM tblowners WHERE email = :email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();

    // Check if the owner exists
    if ($query->rowCount() > 0) {
        $owner = $query->fetch(PDO::FETCH_ASSOC);

        // Verify the password
        if (password_verify($password, $owner['pass'])) {
            // Start the session
            session_start();
            
            // Store the owner ID and name in the session
            $_SESSION['owner_id'] = $owner['id'];
            $_SESSION['owner_name'] = $owner['name'];

            // Redirect to the owner's dashboard or another page
            header("Location: owner-dashboard.php");
            exit();
        } else {
            $error = "Invalid email or password!";
        }
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Login</title>
    <style>
        body {
            background-image: url('assets/images/rc.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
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
            text-align: right;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        .header a {
            text-decoration: none;
            color: #fff;
            padding: 10px 20px;
            background-color: #007bff;
            border-radius: 5px;
        }
        .header a:hover {
            background-color: #0056b3;
        }
        .container {
            background-color: rgb(5, 1, 3, 0.3);
            backdrop-filter: blur(7px);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
            margin-top: 100px;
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
        label {
            display: block;
            margin: 15px 0 5px;
        }
        input[type="email"], input[type="password"] {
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
        <!-- Header content, if needed -->
    </div>

    <div class="container">
        <h2>Owner Login</h2>
        
        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login-owner.php" method="POST">
            <input type="email" id="email" name="email" placeholder="Email" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form><br>
        
        <a href="register-owner.php" style="text-align: left; text-decoration: none; color: red;">Register</a><br><br>
        <a href="forgotpass-owner.php" style="text-align: left; text-decoration: none; color: red;">Forgot Password</a><br>
        
    </div>

</body>
</html>
