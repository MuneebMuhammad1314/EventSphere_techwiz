<?php

require_once __DIR__ . '/conn.php';
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<aside class="sidebar">
    <div class="sidebar-header p-4 text-center text-light">
        <a class="navbar-brand text-light fw-bold" href="admin_dashboard.php">EventSphere Admin</a>
    </div>

    <ul class="nav flex-column mt-3">
        <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_events.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_registrations.php">Registrations</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_attendance.php">Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_users.php">Users</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_feedback.php">Feedback</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_media.php">Media</a></li>
        <li class="nav-item"><a class="nav-link" href="admin_certificates.php">Certificates</a></li>
    </ul>

    <div class="sidebar-footer p-3 mt-auto text-center">
        <span class="text-light"><?=htmlspecialchars($_SESSION['admin_email'] ?? '')?></span><br>
        <a class="btn btn-outline-light btn-sm mt-2" href="logout.php">Logout</a>
    </div>
</aside>

<style>

body {
    display: flex;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f2f5f9;
}


.sidebar {
    width: 240px;
    min-height: 100vh;
    background: linear-gradient(180deg, #1b263b, #162447); /* Dark blue gradient */
    position: fixed;
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding-bottom: 20px;
    box-shadow: 2px 0 5px rgba(0,0,0,0.2);
}

.sidebar-header a {
    font-size: 1.3rem;
}

.nav-link {
    color: #cfd8dc;
    padding: 12px 20px;
    margin: 4px 0;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: #1abc9c;
    color: #fff !important;
    transform: translateX(5px);
}

.nav-link.active {
    background: #0f3057;
    color: #fff !important;
}


.sidebar-footer a {
    text-decoration: none;
}


.content {
    margin-left: 240px; 
    padding: 40px 30px;
    width: 100%;
}
</style>
