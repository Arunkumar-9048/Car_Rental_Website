<?php
// Include the database connection file
include('includes/config.php');

// Initialize variables
$error = '';
$success = '';
$verification_stage = true; // Indicates if we're in the verification stage

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['verify'])) {
        // Get the verification data
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        // Check if the email and phone exist
        $sql_check = "SELECT * FROM tblowners WHERE email = :email AND phone = :phone";
        $query_check = $dbh->prepare($sql_check);
        $query_check->bindParam(':email', $email, PDO::PARAM_STR);
        $query_check->bindParam(':phone', $phone, PDO::PARAM_STR);
        $query_check->execute();

        if ($query_check->rowCount() > 0) {
            $verification_stage = false; // Proceed to password reset stage
        } else {
            $error = "Email and Phone do not match our records!";
        }
    } elseif (isset($_POST['reset'])) {
        // Get the reset data
        $email = $_POST['email'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if ($new_password !== $confirm_password) {
            $error = "Passwords do not match!";
        } else {
            // Encrypt the new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            // Update the password in the database
            $sql_update = "UPDATE tblowners SET pass = :pass WHERE email = :email";
            $query_update = $dbh->prepare($sql_update);
            $query_update->bindParam(':pass', $hashed_password, PDO::PARAM_STR);
            $query_update->bindParam(':email', $email, PDO::PARAM_STR);

            if ($query_update->execute()) {
              $success = "Password reset successful! <a href='login-owner.php' style='text-decoration: none; color: #155724; font-weight: bold;'>Go to Login</a>";
              $verification_stage = true; // Reset to verification stage
          }
           else {
                $error = "Error: Password reset failed!";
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
    <title>Forgot Password</title>
    <style>
        /* Include the same styles as in the previous page */
        body {
            background-image: url('assets/images/rc2.jpg');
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
        <!-- Header content, if needed -->
    </div>

    <div class="container">
        <h2>Forgot Password</h2>

        <!-- Error Message -->
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($verification_stage): ?>
            <!-- Verification Form -->
            <form action="forgotpass-owner.php" method="POST">
                <input type="email" id="email" name="email" placeholder="Email" required>
                <input type="text" id="phone" name="phone" placeholder="Phone" pattern="\d{10}" title="Phone number must be exactly 10 digits" required>
                <button type="submit" name="verify">Verify</button>
            </form>
        <?php else: ?>
            <!-- Reset Password Form -->
            <form action="forgotpass-owner.php" method="POST">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <input type="password" id="new_password" name="new_password" placeholder="New Password" required>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                <button type="submit" name="reset">Reset Password</button>
            </form>
        <?php endif; ?>

    </div>

</body>
</html>
