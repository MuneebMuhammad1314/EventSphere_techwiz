<?php
include "header.php";
require "conn.php";


$expiredEventsQuery = "
    SELECT e.*, es.total_seats, es.seats_booked
    FROM events e
    LEFT JOIN event_seating es ON e.event_id = es.event_id
    WHERE e.status = 'expired'
    ORDER BY e.date ASC, e.time ASC
";
$expiredEvents = $conn->query($expiredEventsQuery);
?>
  <style>
      /* Global */
body {
    background-color: #f4f7fc;
    font-family: 'Poppins', sans-serif;
    color: #333;
}

/* Page header */
.page-header {
    background: linear-gradient(135deg, #004aad, #0073e6);
    color: #fff;
    padding: 60px 0;
    text-align: center;
    border-radius: 0 0 30px 30px;
    margin-bottom: 30px;
}

.page-header h1 {
    font-weight: 700;
    font-size: 2.5rem;
}

.page-header p {
    font-size: 1.1rem;
    opacity: 0.9;
}

/* Event Card */
.event-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    margin-bottom: 25px;
    overflow: hidden;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.event-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
}

.event-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.event-info {
    padding: 20px;
    flex-grow: 1;
}

.event-info h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
    color: #004aad;
}

.event-info p {
    margin: 4px 0;
    font-size: 0.95rem;
}

.event-info .btn {
    margin-top: 10px;
    border-radius: 12px;
    padding: 8px 15px;
    font-size: 0.9rem;
}

/* Buttons */
.btn-primary {
    background-color: #004aad;
    border: none;
    transition: all 0.2s ease-in-out;
}

.btn-primary:hover {
    background-color: #003080;
    transform: scale(1.05);
}

.btn-danger {
    border-radius: 12px;
    padding: 8px 15px;
    font-size: 0.9rem;
    background-color: #d9534f;
    border: none;
}

.btn-danger:hover {
    background-color: #b52b27;
}

/* Modal */
.modal-content {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 35px rgba(0, 0, 0, 0.2);
}

.modal-header {
    background: #004aad;
    color: #fff;
    font-weight: 600;
    border-bottom: none;
}

.modal-header .btn-close {
    filter: invert(1);
}

.modal-body img {
    border-radius: 15px;
    margin-bottom: 15px;
}

.modal-body p {
    font-size: 0.95rem;
    margin-bottom: 8px;
}

/* Responsive */
@media(max-width: 768px) {
    .page-header h1 {
        font-size: 1.8rem;
    }
    .event-img {
        height: 160px;
    }
}
  
    </style>
<main>
    <section class="page-header">
        <div class="container">
            <h1>Expired Events</h1>
            <p>These events have ended and are marked as expired</p>
        </div>
    </section>

    <section class="events-section">
        <div class="container">
            <div class="row">
                <?php if ($expiredEvents && $expiredEvents->num_rows > 0): ?>
                    <?php while ($event = $expiredEvents->fetch_assoc()): ?>
                        <div class="col-md-4">
                            <div class="event-card h-100">
                                <img src="../uploads/events/<?php echo htmlspecialchars($event['image']); ?>" alt="Event Image" class="event-img">
                                <div class="event-info">
                                    <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                                    <p><strong>Date:</strong> <?php echo $event['date']; ?></p>
                                    <p><strong>Time:</strong> <?php echo $event['time']; ?></p>
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#eventModal<?php echo $event['event_id']; ?>">View Details</button>
                                </div>
                            </div>
                        </div>

                        
                        <div class="modal fade" id="eventModal<?php echo $event['event_id']; ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><?php echo htmlspecialchars($event['title']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="../uploads/events/<?php echo htmlspecialchars($event['image']); ?>" class="img-fluid mb-3" alt="Event Image">
                                        <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                                        <p><strong>Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?></p>
                                        <p><strong>Category:</strong> <?php echo htmlspecialchars($event['category']); ?></p>
                                        <p><strong>Date:</strong> <?php echo $event['date']; ?> | <strong>Time:</strong> <?php echo $event['time']; ?></p>

                                        <?php if (!empty($event['total_seats'])): ?>
                                            <p><strong>Seats:</strong> <?php echo $event['seats_booked'] . " / " . $event['total_seats']; ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="modal-footer">
                                        <form action="delete_event.php" method="post" onsubmit="return confirm('Are you sure you want to delete this event permanently?');">
                                           <a href="delete_event.php?id=<?= $event['event_id'] ?>" 
   class="btn btn-danger"
   onclick="return confirm('Are you sure you want to delete this event?')">
   Delete
</a>

                                        </form>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center">No expired events found.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

