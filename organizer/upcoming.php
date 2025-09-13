<?php
session_start();


$conn = mysqli_connect('localhost', 'root', '', 'eventsphere');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$message = "";


$result = $conn->query("SELECT * FROM events WHERE status='pending' ORDER BY `date` ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pending Events - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php include('header.php'); ?>  

<div class="container mt-5">
    <h2 class="text-center text-primary mb-4">Pending Events</h2>

    <?php if ($message): ?>
        <div class="alert alert-info text-center"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($event = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <img src="../uploads/events/<?php echo htmlspecialchars($event['image'] ?: 'default.jpg'); ?>" 
                             class="card-img-top" alt="Event Image" style="height:200px; object-fit:cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                            <button class="btn btn-info btn-sm" data-bs-toggle="modal" 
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
                                <img src="../uploads/events/<?php echo htmlspecialchars($event['image'] ?: 'default.jpg'); ?>" 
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
            <div class="col-12">
                <div class="alert alert-danger text-center">No pending events found.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
