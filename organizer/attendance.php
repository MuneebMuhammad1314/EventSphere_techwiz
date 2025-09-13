<?php
session_start();
include "conn.php"; 

if (isset($_POST['mark_present'])) {
    $attendance_id = intval($_POST['attendance_id']);
    $stmt = $conn->prepare("UPDATE attendance SET attended = 1 WHERE attendance_id = ?");
    $stmt->bind_param("i", $attendance_id);
    $stmt->execute();
}

if (isset($_POST['mark_absent'])) {
    $attendance_id = intval($_POST['attendance_id']);
    $stmt = $conn->prepare("UPDATE attendance SET attended = 0 WHERE attendance_id = ?");
    $stmt->bind_param("i", $attendance_id);
    $stmt->execute();
}

$events_sql = "
SELECT e.*, es.total_seats, es.seats_booked
FROM events e
LEFT JOIN event_seating es ON e.event_id = es.event_id
ORDER BY e.date ASC, e.time ASC
";
$events_result = $conn->query($events_sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Attendance - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #f4f7fc;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .btn-primary {
            background: #004aad;
            border: none;
        }

        .btn-primary:hover {
            background: #003080;
        }

        .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }

        .modal-header {
            background: #004aad;
            color: #fff;
            font-weight: 600;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }

        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .status-present {
            background: rgba(40, 167, 69, 0.15);
            color: #28a745;
        }

        .status-absent {
            background: rgba(220, 53, 69, 0.15);
            color: #dc3545;
        }

        .btn-action {
            border-radius: 8px;
            padding: 0.4rem 0.8rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-present {
            background: #28a745;
            color: white;
        }

        .btn-present:hover {
            background: #218838;
        }

        .btn-absent {
            background: #dc3545;
            color: white;
        }

        .btn-absent:hover {
            background: #c82333;
        }

        .table thead th {
            text-align: center;
            background: #e3f2fd;
            color: #004aad;
        }

        .table tbody td {
            text-align: center;
            vertical-align: middle;
        }

        @media(max-width:768px) {
            .card-img-top {
                height: 150px;
            }
        }
    </style>
</head>

<body>
    <?php include('header.php'); ?>

    <div class="container mt-5 mb-5">
        <h2 class="text-center text-primary mb-4">Events & Attendance</h2>
        <div class="row">
            <?php if ($events_result && $events_result->num_rows > 0): ?>
                <?php while ($event = $events_result->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card">
                            <?php
                            $img = "../uploads/events/" . $event['image'];
                            if (!empty($event['image']) && file_exists($img)):
                            ?>
                                <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlspecialchars($event['title']) ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($event['title']) ?></h5>
                                <p class="card-text mb-1"><strong>Date:</strong> <?= $event['date'] ?></p>
                                <p class="card-text mb-1"><strong>Time:</strong> <?= $event['time'] ?></p>
                                <p class="card-text mb-1"><strong>Seats:</strong> <?= intval($event['seats_booked']) ?>/<?= intval($event['total_seats']) ?></p>
                                <button class="btn btn-primary w-100 mt-2" data-bs-toggle="modal" data-bs-target="#attendanceModal<?= $event['event_id'] ?>">View Attendance</button>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="attendanceModal<?= $event['event_id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title"><?= htmlspecialchars($event['title']) ?> - Attendance</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Email</th>
                                                    <th>Enrollment</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $att_sql = "SELECT a.attendance_id, a.name, a.email, a.enrollment_no, a.attended, r.registration_id
                                        FROM attendance a
                                        LEFT JOIN registrations r ON a.enrollment_no = r.enrollment_no AND a.event_id = r.event_id
                                        WHERE a.event_id = " . $event['event_id'] . " AND r.status='confirmed'
                                        ORDER BY a.attendance_id ASC";
                                                $att_res = $conn->query($att_sql);
                                                if ($att_res && $att_res->num_rows > 0):
                                                    while ($row = $att_res->fetch_assoc()):
                                                ?>
                                                        <tr>
                                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                                            <td><?= htmlspecialchars($row['email']) ?></td>
                                                            <td><?= htmlspecialchars($row['enrollment_no']) ?></td>
                                                            <td>
                                                                <span class="status-badge <?= $row['attended'] ? 'status-present' : 'status-absent' ?>">
                                                                    <?= $row['attended'] ? 'Present' : 'Absent' ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <form method="post" class="d-inline">
                                                                    <input type="hidden" name="attendance_id" value="<?= $row['attendance_id'] ?>">
                                                                    <input type="hidden" name="registration_id" value="<?= $row['registration_id'] ?? '' ?>">
                                                                    <button type="submit" name="mark_present" class="btn-action btn-present me-1" <?= $row['attended'] ? 'disabled' : '' ?>>Present</button>
                                                                    <button type="submit" name="mark_absent" class="btn-action btn-absent" <?= !$row['attended'] ? 'disabled' : '' ?>>Absent</button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    <?php endwhile;
                                                else: ?>
                                                    <tr>
                                                        <td colspan="5" class="text-center">No confirmed registrations for this event.</td>
                                                    </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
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
                    <div class="alert alert-warning text-center">No events found.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>