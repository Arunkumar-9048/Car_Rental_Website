<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Page-specific styles */
        .admin-dashboard .header {
            background-color: #333;
            padding: 10px 20px;
        }

        .admin-dashboard .header .navbar-brand img {
            max-height: 50px;
            margin-right: 20px;
        }

        .admin-dashboard .navbar-nav .nav-link {
            color: white !important;
            margin-right: 20px; /* Add space between menu items */
        }

        .dropdown-item{
            color: white;
        }

        .admin-dashboard .navbar-nav .dropdown-menu {
            background-color: #444;
        }

        .admin-dashboard .navbar-nav .dropdown-item:hover {
            background-color: #555;
            color: white;
        }

        .admin-dashboard .fa-user {
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        /* Hide the dropdown arrow */
        .admin-dashboard .navbar-nav .dropdown-toggle::after {
            display: none;
        }

        .admin-dashboard .navbar-nav .nav-item:hover .dropdown-menu {
            display: block;
        }

        /* Ensure the logout button matches the design */
        .admin-dashboard .logout {
            border: none;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }

        .admin-dashboard .user-icon {
            display: inline-block;
        }
    </style>
</head>
<body class="admin-dashboard">
    <div class="header">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand" href="owner-dashboard.php">
                <img src="assets/images/favicon-icon/ol.png" alt="Logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="owner-dashboard.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="carDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Vehicle
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="carDropdown">
                            <li><a class="dropdown-item" href="add-vehicle.php">Add Vehicle</a></li>
                            <li><a class="dropdown-item" href="manage-vehicle.php">Manage Vehicle</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="bookingsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Bookings
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="bookingsDropdown">
                            <li><a class="dropdown-item" href="manage-bookings.php">New Bookings</a></li>
                            <li><a class="dropdown-item" href="confirmed-bookings.php">Confirmed Bookings</a></li>
                            <li><a class="dropdown-item" href="cancelled-bookings.php">Cancelled Bookings</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact-owner.php">Contact</a>
                    </li>
                </ul>

                <div class="user-icon dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-user"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="background-color: #444;" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="update-profile.php">Profile</a></li>
                        <li><a class="dropdown-item" href="change-password.php">Change Password</a></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Handle dropdown display
        document.querySelectorAll('.nav-item.dropdown').forEach(function (dropdown) {
            dropdown.addEventListener('mouseenter', function () {
                closeAllDropdowns();
                dropdown.classList.add('show');
                dropdown.querySelector('.dropdown-menu').classList.add('show');
            });

            dropdown.addEventListener('mouseleave', function () {
                closeAllDropdowns();
            });
        });

        function closeAllDropdowns() {
            document.querySelectorAll('.nav-item.dropdown').forEach(function (dropdown) {
                dropdown.classList.remove('show');
                dropdown.querySelector('.dropdown-menu').classList.remove('show');
            });
        }
    </script>
</body>
</html>
