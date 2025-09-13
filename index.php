<?php
session_start();
include "conn.php";

$message = "";



if (isset($_POST['add_event'])) {
  $title       = trim($_POST['title']);
  $description = trim($_POST['description']);
  $category    = trim($_POST['category']);
  $event_date  = $_POST['event_date'];
  $event_time  = $_POST['event_time'];
  $venue       = trim($_POST['venue']);
  $organized_id = $_SESSION['user_id'];

  
  $image = null;
  if (!empty($_FILES['image']['name'])) {
    $targetDir = "uploads/events/";
    if (!is_dir($targetDir)) {
      mkdir($targetDir, 0777, true);
    }
    $imageName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $imageName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
      $image = $imageName;
    }
  }

  if ($title && $category && $event_date && $event_time && $venue) {
    $stmt = $conn->prepare("INSERT INTO events (title, description, category, date, time, venue, image, organizer_id) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssi", $title, $description, $category, $event_date, $event_time, $venue, $image, $organized_id);

    if ($stmt->execute()) {
      $message = "✅ Event added successfully.";
    } else {
      $message = "❌ Something went wrong. Try again.";
    }
  } else {
    $message = "⚠️ Please fill all required fields.";
  }
}


$result = $conn->query("SELECT * FROM events WHERE status='pending' ORDER BY `date` ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventSphere</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .announcements {
        padding: 60px 0;
        background: #f8f9fa;
    }
    .section-title {
        text-align: center;
        font-weight: 700;
        margin-bottom: 40px;
        color: #333;
    }
    .announcement-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }
    .announcement-card {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
        text-align: center;
    }
    .announcement-card:hover {
        transform: translateY(-5px);
    }
    .announcement-card .icon {
        font-size: 35px;
        color: #ffc107;
        margin-bottom: 15px;
    }
    .announcement-card h3 {
        font-size: 20px;
        margin-bottom: 10px;
        font-weight: bold;
    }
    .announcement-card p {
        font-size: 15px;
        color: #555;
        min-height: 60px;
    }
    .read-more {
        display: inline-block;
        margin-top: 10px;
        font-weight: 600;
        color: #0d6efd;
        text-decoration: none;
    }
    .read-more:hover {
        text-decoration: underline;
    }
  </style>
</head>

<body>

  <?php include('header.php'); ?>

<main>
    
    <section class="hero-banner">
        <div class="container">
            <div class="hero-content">
                <h1>Welcome to EventSphere</h1>
                <p>Discover, participate, and create unforgettable college experiences</p>
                <div class="hero-buttons">
                    <a href="events.php" class="btn btn-primary">Explore Events</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="uploads/images/eventsphere.png" alt="EventSphere Banner">
            </div>
        </div>
    </section>

    
    <section class="announcements">
        <div class="container">
 <h2 class="section-title">Upcoming Events</h2>
            <div class="announcement-cards">

              <?php if($result->num_rows > 0): ?>
                <?php while($event = $result->fetch_assoc()): ?>
                  <div class="announcement-card">
                      <div class="icon">
                          <i class="fas fa-bullhorn"></i>
                      </div>
                      <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                      <p><?php echo htmlspecialchars(substr($event['description'], 0, 100)); ?>...</p>
                      <a href="#" class="read-more" data-bs-toggle="modal" 
                         data-bs-target="#eventModal<?php echo $event['event_id']; ?>">
                         Read More <i class="fas fa-arrow-right"></i>
                      </a>
                  </div>

                  
                  <div class="modal fade" id="eventModal<?php echo $event['event_id']; ?>" tabindex="-1">
                      <div class="modal-dialog modal-lg modal-dialog-centered">
                          <div class="modal-content">
                              <div class="modal-header bg-warning text-dark">
                                  <h5 class="modal-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                  <img src="uploads/events/<?php echo htmlspecialchars($event['image'] ?: 'default.jpg'); ?>" 
                                       class="img-fluid mb-3 rounded">
                                  <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                                  <p><strong>Category:</strong> <?php echo htmlspecialchars($event['category']); ?></p>
                                  <p><strong>Date:</strong> <?php echo htmlspecialchars($event['date']); ?></p>
                                  <p><strong>Time:</strong> <?php echo htmlspecialchars($event['time']); ?></p>
                                  <p><strong>Location:</strong> <?php echo htmlspecialchars($event['venue']); ?></p>
                              </div>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                              </div>
                          </div>
                      </div>
                  </div>
                <?php endwhile; ?>
              <?php else: ?>
                  <div class="announcement-card text-center">
                      <div class="icon">
                          <i class="fas fa-info-circle"></i>
                      </div>
                      <h3>No Pending Events</h3>
                      <p>Currently there are no pending events to display.</p>
                  </div>
              <?php endif; ?>

            </div>
        </div>
    </section>

    
    <?php
include ("conn.php"); 


$result = $conn->query("SELECT * FROM events WHERE status='approved' ORDER BY `date` ASC LIMIT 3");
?>

<section class="upcoming-events">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center">
           
                  <h2 class="section-title">📢 Announcements & Notifications</h2>
            <a href="events.php" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($event = $result->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm border-1 h-100 rounded-3">
                            <div class="event-date  text-center py-2">
                                <span class="day d-block fs-3 fw-bold">
                                    <?php echo date("d", strtotime($event['date'])); ?>
                                </span>
                                <span class="month text-uppercase">
                                    <?php echo date("M", strtotime($event['date'])); ?>
                                </span>
                            </div>
                            <img src="uploads/events/<?php echo htmlspecialchars($event['image'] ?: 'default.jpg'); ?>" 
                                 class="card-img-top" alt="Event Image" style="height:200px; object-fit:cover;">
                            <div class="card-body text-center">
                                <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                <p><i class="fas fa-clock"></i> <?php echo htmlspecialchars($event['time']); ?></p>
                                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($event['venue']); ?></p>
                                <button class="btn btn-outline  btn-sm" data-bs-toggle="modal" 
                                        data-bs-target="#eventModal<?php echo $event['event_id']; ?>">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>

                    
                    <div class="modal fade" id="eventModal<?php echo $event['event_id']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <img src="uploads/events/<?php echo htmlspecialchars($event['image'] ?: 'default.jpg'); ?>" 
                                         class="img-fluid mb-3 rounded">
                                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                                    <p><strong>Category:</strong> <?php echo htmlspecialchars($event['category']); ?></p>
                                    <p><strong>Date:</strong> <?php echo htmlspecialchars($event['date']); ?></p>
                                    <p><strong>Time:</strong> <?php echo htmlspecialchars($event['time']); ?></p>
                                    <p><strong>Location:</strong> <?php echo htmlspecialchars($event['venue']); ?></p>
                                </div>
                                <div class="modal-footer">
                                    <a href="Events.php" class="btn btn-success">Register</a>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        No upcoming events found.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>


    
    <section class="quick-links">
        <div class="container">
            <h2 class="section-title">Get Started with EventSphere</h2>
            <div class="link-cards">
                <?php if(!isset($_SESSION)) { session_start(); } ?>

<?php if(!isset($_SESSION['user_id'])): ?>
<div class="link-card">
    <div class="link-icon">
        <i class="fas fa-user-plus"></i>
    </div>
    <h3>Create Account</h3>
    <p>Join our community to participate in events</p>
    <a href="login.php" class="btn btn-outline">Sign Up</a>
</div>
<?php endif; ?>

                
                <div class="link-card">
                    <div class="link-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3>Browse Events</h3>
                    <p>Discover upcoming events and activities</p>
                    <a href="events.php" class="btn btn-primary">Explore</a>
                </div>
                
                <div class="link-card">
                    <div class="link-icon">
                        <i class="fas fa-images"></i>
                    </div>
                    <h3>View Gallery</h3>
                    <p>Check out photos from past events</p>
                    <a href="gallery.php" class="btn btn-outline">View Photos</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
