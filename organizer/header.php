<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}


if (empty($user_image)) {
    $user_image = "/Eventsphere/uploads/images/studentavatar.png"; 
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

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventSphere</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #4361ee;
      --secondary-color: #3a0ca3;
      --accent-color: #7209b7;
      --light-color: #f8f9fa;
      --dark-color: #212529;
      --sidebar-width: 280px;
      --transition-speed: 0.3s;
    }

    
    .navbar {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      background: #fff;
      padding: 0.7rem 1rem;
    }

    .navbar-brand {
      font-weight: 800;
      font-size: 24px;
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .navbar-brand:hover {
      opacity: 0.9;
    }

    .sidebar-toggle {
      background: var(--primary-color);
      color: white;
      border: none;
      border-radius: 10px;
      width: 42px;
      height: 42px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all var(--transition-speed);
      box-shadow: 0 4px 8px rgba(67, 97, 238, 0.2);
    }

    .sidebar-toggle:hover {
      background: var(--secondary-color);
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(67, 97, 238, 0.3);
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      border: none;
      border-radius: 8px;
      padding: 8px 18px;
      font-weight: 500;
      transition: all 0.2s;
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(67, 97, 238, 0.3);
    }

    .btn-outline-primary {
      border: 2px solid var(--primary-color);
      color: var(--primary-color);
      border-radius: 8px;
      padding: 8px 18px;
      font-weight: 500;
      transition: all 0.2s;
    }

    .btn-outline-primary:hover {
      background: var(--primary-color);
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(67, 97, 238, 0.2);
    }


    .avatar {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: all var(--transition-speed);
    }

    .avatar:hover {
      transform: scale(1.1);
      cursor: pointer;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .offcanvas-start {
      width: var(--sidebar-width);
      background: linear-gradient(to bottom, #ffffff, #f8f9fa);
      box-shadow: 4px 0 15px rgba(0, 0, 0, 0.05);
    }

    .offcanvas-header {
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      padding: 1.2rem 1.5rem;
      background: var(--primary-color);
      color: white;
    }

    .offcanvas-title {
      font-weight: 700;
      font-size: 1.4rem;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .btn-close {
      filter: invert(1);
      opacity: 0.8;
    }

    .offcanvas-body {
      padding: 1rem 0;
    }

    .sidebar-link {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 25px;
      color: #495057;
      font-weight: 500;
      text-decoration: none;
      transition: all var(--transition-speed);
      margin: 4px 10px;
      border-radius: 12px;
    }

    .sidebar-link:hover {
      background: var(--primary-color);
      color: #fff;
      transform: translateX(5px);
      box-shadow: 0 4px 8px rgba(67, 97, 238, 0.2);
    }

    .sidebar-link i {
      width: 20px;
      text-align: center;
    }

    .sidebar-link.active {
      background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
      color: #fff;
      box-shadow: 0 4px 8px rgba(67, 97, 238, 0.2);
    }

    .dropdown-menu {
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      border: none;
      padding: 0.5rem;
      margin-top: 10px;
    }

    .dropdown-item {
      border-radius: 8px;
      padding: 0.6rem 1rem;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: all 0.2s;
    }

    .dropdown-item:hover {
      background: #f8f9fa;
    }

    .dropdown-divider {
      margin: 0.4rem 0;
    }


    @media (max-width: 768px) {
      .navbar-brand {
        font-size: 20px;
      }

      .sidebar-toggle {
        width: 38px;
        height: 38px;
      }

      .btn-primary,
      .btn-outline-primary {
        padding: 7px 14px;
        font-size: 14px;
      }

      .offcanvas-start {
        width: 250px;
      }
    }

    @media (max-width: 576px) {
      .navbar-brand span {
        display: none;
      }

      .navbar-brand {
        font-size: 24px;
      }

      .avatar {
        width: 38px;
        height: 38px;
      }
    }

    @keyframes slideIn {
      from {
        transform: translateX(-20px);
        opacity: 0;
      }

      to {
        transform: translateX(0);
        opacity: 1;
      }
    }

    .sidebar-link {
      animation: slideIn 0.3s ease-out;
      animation-fill-mode: both;
    }

    .sidebar-link:nth-child(1) {
      animation-delay: 0.1s;
    }

    .sidebar-link:nth-child(2) {
      animation-delay: 0.15s;
    }

    .sidebar-link:nth-child(3) {
      animation-delay: 0.2s;
    }

    .sidebar-link:nth-child(4) {
      animation-delay: 0.25s;
    }

    .sidebar-link:nth-child(5) {
      animation-delay: 0.3s;
    }
  </style>
</head>

<body>

  
  <nav class="navbar navbar-expand-lg navbar-light sticky-top">
    <div class="container-fluid">
      
      <button class="sidebar-toggle me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
        <i class="fas fa-bars"></i>
      </button>

      
      <a class="navbar-brand" href="index.php">
        <i class="fas fa-calendar-alt"></i>
        <span>EventSphere</span>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
        aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      
      <div class="collapse navbar-collapse" id="navbarMenu">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <?php if (!isset($_SESSION['user_id'])): ?>
            
            <li class="nav-item me-2">
              <a href="login.php" class="btn btn-primary">Login</a>
            </li>
            <li class="nav-item">
              <a href="registration.php" class="btn btn-outline-primary">Register</a>
            </li>
          <?php else: ?>
            
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="uploads/<?= htmlspecialchars($user_image) ?>" alt="Profile"
                                    class="rounded-circle border" width="50" height="50">
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                <?php if ($_SESSION['role'] === 'admin'): ?>
                  <li><a class="dropdown-item" href="admin_dashboard.php"><i class="fas fa-cog text-primary"></i>Admin Panel</a></li>
                <?php elseif ($_SESSION['role'] === 'organizer'): ?>
                  <li><a class="dropdown-item" href="profile.php"><i class="fas fa-chart-line text-info"></i>Organizer Panel</a></li>
                <?php else: ?>
                  <li><a class="dropdown-item" href="student_dashboard.php"><i class="fas fa-graduation-cap text-success"></i>My Dashboard</a></li>
                <?php endif; ?>
                <li>
                  <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
              </ul>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

 <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title"><i class="fas fa-compass"></i> Navigation</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <a class="sidebar-link <?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">
      <i class="fas fa-home"></i> Home
    </a>
    <a class="sidebar-link <?= $current_page == 'view.php' ? 'active' : '' ?>" href="view.php">
      <i class="fas fa-eye"></i> View Events
    </a>
    <a class="sidebar-link <?= $current_page == 'attendance.php' ? 'active' : '' ?>" href="attendance.php">
      <i class="fas fa-clipboard-check"></i> Attendance
    </a>
    <a class="sidebar-link <?= $current_page == 'waitlist.php' ? 'active' : '' ?>" href="waitlist.php">
      <i class="fas fa-clock"></i> Waitlist
    </a>
    <a class="sidebar-link <?= $current_page == 'upcoming.php' ? 'active' : '' ?>" href="upcoming.php">
      <i class="fas fa-phone-alt"></i> Upcoming
    </a>
   
    <a class="sidebar-link <?= $current_page == 'expired_events.php' ? 'active' : '' ?>" href="expired_events.php">
      <i class="fas fa-calendar-times"></i> Expired Events
    </a>
  </div>
</div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>