<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$current_page = basename($_SERVER['PHP_SELF']);

if (empty($user_image)) {
    $user_image = "images/studentavatar.png"; 
}
if (isset($_SESSION['user_id'])) {
    include "conn.php";
    $uid = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT profile_pic FROM user_details WHERE user_id=?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->bind_result($db_image);
    if ($stmt->fetch() && !empty($db_image)) {
        $user_image = $db_image;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventSphere - College Event Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }


        .announcement-bar {

            color: #fff;
            padding: 8px 0;
            font-size: 14px;
            text-align: center;
        }

        .announcement-bar i {
            margin-right: 6px;
        }


        .navbar-custom {
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .navbar-custom .nav-link {
            font-weight: 500;
            margin: 0 8px;
        }

        .navbar-custom .nav-link.active {
            color: #007bff !important;
            font-weight: 600;
        }


        #sidebar {
            height: 100%;
            width: 0;
            position: fixed;
            top: 0;
            right: 0;
            background-color: #f8f9fa;
            overflow-x: hidden;
            transition: 0.3s;
            box-shadow: -2px 0 5px rgba(0, 0, 0, 0.3);
            padding-top: 60px;
            z-index: 1050;
        }

        #sidebar a {
            padding: 12px 20px;
            text-decoration: none;
            display: block;
            color: #333;
        }

        #sidebar a:hover {
            background-color: #ddd;
        }

        #sidebar .closebtn {
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 25px;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <div class="announcement-bar">
        <div class="container">
            <p><i class="fas fa-exclamation-circle"></i> Next big event: Annual Tech Fest - September 25-27, 2025</p>
        </div>
    </div>


    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">
                <i class="fas fa-calendar-alt"></i> EventSphere
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'events.php' ? 'active' : ''; ?>" href="events.php">Events</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'gallery.php' ? 'active' : ''; ?>" href="gallery.php">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?php echo $current_page == 'student_dashboard.php' ? 'active' : ''; ?>" href="student_dashboard.php">Dashboard</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <ul class="navbar-nav mb-2 mb-lg-0">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li class="nav-item"><a href="login.php" class="btn btn-outline-primary me-2">Login</a></li>
                        <li class="nav-item"><a href="registration.php" class="btn btn-primary">Register</a></li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="javascript:void(0);" onclick="openSidebar()" class="d-flex align-items-center">
                                <img src="uploads/<?= htmlspecialchars($user_image) ?>" alt="Profile"
                                    class="rounded-circle border" width="50" height="50">
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

        </div>
    </nav>


    <div id="sidebar">

        <a href="javascript:void(0);" onclick="openSidebar()" class="d-flex align-items-center">
            <img src="uploads/<?= htmlspecialchars($user_image) ?>" alt="Profile"
    class="rounded-circle border" width="40" height="40">

        </a>

        <span class="closebtn" onclick="closeSidebar()">&times;</span>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin_dashboard.php">Admin Panel</a>
        <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'organizer'): ?>
            <a href="organizer_dashboard.php">Organizer Panel</a>
        <?php else: ?>
            <a href="my_pass.php">My Dashboard</a>
        <?php endif; ?>
        <a href="profile.php">Profile</a>
        <a href="view_certificate.php">Certificate</a>
        <a href="logout.php" class="text-danger">Logout</a>
    </div>

    <script>
        function openSidebar() {
            document.getElementById("sidebar").style.width = "250px";
        }

        function closeSidebar() {
            document.getElementById("sidebar").style.width = "0";
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>