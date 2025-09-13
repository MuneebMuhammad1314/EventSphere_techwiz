<?php
session_start();
include "conn.php";

$message = "";

if (isset($_POST['confirm_registration'])) {
    $registration_id = intval($_POST['registration_id']);
    $stmt = $conn->prepare("SELECT enrollment_no, name, email, event_id, student_id FROM registrations WHERE registration_id=?");
    $stmt->bind_param("i", $registration_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $reg = $res->fetch_assoc();

    if ($reg) {
        $enrollment_no = $reg['enrollment_no'];
        $name = $reg['name'];
        $email = $reg['email'];
        $event_id = $reg['event_id'];
        $student_id = $reg['student_id'];

        $conn->begin_transaction();

        try {
            $stmt_seats = $conn->prepare("SELECT total_seats, seats_booked FROM event_seating WHERE event_id=? FOR UPDATE");
            $stmt_seats->bind_param("i", $event_id);
            $stmt_seats->execute();
            $seat_data = $stmt_seats->get_result()->fetch_assoc();

            $total_seats = intval($seat_data['total_seats']);
            $booked_seats = intval($seat_data['seats_booked']);

            if ($booked_seats < $total_seats) {
                $stmt2 = $conn->prepare("UPDATE registrations SET status='confirmed' WHERE registration_id=?");
                $stmt2->bind_param("i", $registration_id);
                $stmt2->execute();

                $stmt3 = $conn->prepare("UPDATE event_seating SET seats_booked = seats_booked + 1 WHERE event_id=?");
                $stmt3->bind_param("i", $event_id);
                $stmt3->execute();

                $stmt5 = $conn->prepare("INSERT INTO attendance (student_id, name, email, enrollment_no, status, event_id) VALUES (?, ?, ?, ?, 'Absent', ?)");
                $stmt5->bind_param("isssi", $student_id, $name, $email, $enrollment_no, $event_id);
                $stmt5->execute();

                $message = "✅ Registration confirmed. Seat booked!";
            } else {
                $stmt_wait = $conn->prepare("SELECT waitlist_id FROM event_waitlist WHERE user_id=? AND event_id=?");
                $stmt_wait->bind_param("ii", $student_id, $event_id);
                $stmt_wait->execute();
                $res_wait = $stmt_wait->get_result();

                if ($res_wait->num_rows == 0) {
                    $stmt_wait2 = $conn->prepare("INSERT INTO event_waitlist (user_id, event_id) VALUES (?, ?)");
                    $stmt_wait2->bind_param("ii", $student_id, $event_id);
                    $stmt_wait2->execute();
                }

                $stmt_wait3 = $conn->prepare("UPDATE registrations SET status='waiting' WHERE registration_id=?");
                $stmt_wait3->bind_param("i", $registration_id);
                $stmt_wait3->execute();

                $message = "⚠️ Seats full! Student added to waitlist.";
            }

            $conn->commit();
        } catch (Exception $e) {
            $conn->rollback();
            $message = "❌ Error: " . $e->getMessage();
        }
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['book_event'])) {
    $event_id = intval($_POST['event_id']);
    $stmt = $conn->prepare("UPDATE events SET status='booked' WHERE event_id=?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_POST['cancel_book_event'])) {
    $event_id = intval($_POST['event_id']);
    $stmt = $conn->prepare("UPDATE events SET status='approved' WHERE event_id=?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$events_sql = "SELECT e.*, es.total_seats, es.seats_booked 
               FROM events e 
               LEFT JOIN event_seating es ON e.event_id = es.event_id 
               WHERE e.status = 'approved' OR e.status = 'booked'
               ORDER BY e.date ASC, e.time ASC";

$events_result = $conn->query($events_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    body {
        background-color: #f4f7fc;
        font-family: 'Poppins', sans-serif;
    }
    .card {
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .card-img-top {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        height: 200px;
        object-fit: cover;
    }
    .btn-primary {
        background-color: #004aad;
        border: none;
    }
    .btn-primary:hover {
        background-color: #003080;
    }
    .alert {
        border-radius: 10px;
    }
    .modal-content {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    }
    .modal-header {
        background-color: #004aad;
        color: #fff;
        font-weight: 600;
    }
    .modal-header .btn-close {
        filter: invert(1);
    }
    .modal-title {
        font-weight: 600;
    }
    .modal-body {
        padding: 20px;
    }
    .modal-footer {
        border-top: none;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .table-primary {
        background-color: #e3f2fd !important;
    }
    @media(max-width:768px) {
        .card-img-top {
            height: 150px;
        }
    }
</style>
<body>
    <?php include('header.php'); ?>

    <div class="container mt-5 mb-5">
        <h2 class="text-center text-primary mb-4">My Events</h2>

        <?php if (!empty($message)): ?>
            <div class="alert alert-info text-center"><?= $message ?></div>
        <?php endif; ?>

        <div class="row">
            <?php if ($events_result && $events_result->num_rows > 0): ?>
                <?php while ($event = $events_result->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card">
                            <?php
                            $image_path = "../uploads/events/" . $event['image'];
                            if (!empty($event['image']) && file_exists($image_path)):
                            ?>
                                <img src="<?= $image_path ?>" class="card-img-top" alt="<?= htmlspecialchars($event['title']) ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top" alt="No Image">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($event['title']) ?></h5>
                                <p class="card-text mb-1"><strong>Date:</strong> <?= htmlspecialchars($event['date']) ?></p>
                                <p class="card-text mb-1"><strong>Time:</strong> <?= htmlspecialchars($event['time']) ?></p>
                                <p class="card-text mb-1"><strong>Venue:</strong> <?= htmlspecialchars($event['venue']) ?></p>
                                <p class="card-text mb-1"><strong>Seats:</strong> <?= intval($event['seats_booked']) ?>/<?= intval($event['total_seats']) ?>
                                    <?php if ($event['status'] === 'booked'): ?>
                                        <span class="text-danger fw-bold">Booked</span>
                                    <?php elseif (intval($event['seats_booked']) >= intval($event['total_seats'])): ?>
                                        <span class="text-danger fw-bold">Full</span>
                                    <?php else: ?>
                                        <span class="text-success fw-bold">Available</span>
                                    <?php endif; ?>
                                </p>
                                <button type="button" class="btn btn-primary w-100 mt-2" data-bs-toggle="modal" data-bs-target="#eventModal<?= $event['event_id'] ?>">View Registrations</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="eventModal<?= $event['event_id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?= htmlspecialchars($event['title']) ?> - Registrations</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <table class="table table-bordered table-hover text-center">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Enrollment No</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $reg_sql = "SELECT * FROM registrations WHERE event_id = " . $event['event_id'] . " ORDER BY registration_id ASC";
                                            $reg_result = $conn->query($reg_sql);
                                            if ($reg_result && $reg_result->num_rows > 0):
                                                while ($reg = $reg_result->fetch_assoc()):
                                            ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($reg['name']) ?></td>
                                                        <td><?= htmlspecialchars($reg['email']) ?></td>
                                                        <td><?= htmlspecialchars($reg['enrollment_no']) ?></td>
                                                        <td>
                                                            <?php if ($reg['status'] == 'confirmed'): ?>
                                                                <span class="text-success fw-bold">Confirmed</span>
                                                            <?php elseif ($reg['status'] == 'cancelled'): ?>
                                                                <span class="text-danger fw-bold">Cancelled</span>
                                                            <?php else: ?>
                                                                <span class="text-warning fw-bold">Waitlist</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($reg['status'] != 'confirmed'): ?>
                                                                <form method="post">
                                                                    <input type="hidden" name="registration_id" value="<?= $reg['registration_id'] ?>">
                                                                    <button type="submit" name="confirm_registration" class="btn btn-success btn-sm">Confirm</button>
                                                                </form>
                                                            <?php else: ?>
                                                                <span class="text-muted">—</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endwhile;
                                            else: ?>
                                                <tr>
                                                    <td colspan="5">No registrations found.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <?php if ($event['status'] !== 'booked'): ?>
                                        <form method="post">
                                            <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                                            <button type="submit" name="book_event" class="btn btn-danger">Booked</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post">
                                            <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                                            <button type="submit" name="cancel_book_event" class="btn btn-warning">Cancel Booked</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">No events found.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
