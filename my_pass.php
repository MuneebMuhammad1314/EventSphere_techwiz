<?php
session_start();
include "conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];


$sql = "SELECT r.registration_id, r.status, r.name, r.email, r.enrollment_no, e.title AS event_title, e.date, e.venue
        FROM registrations r
        JOIN events e ON r.event_id = e.event_id
        WHERE r.student_id = ?
        ORDER BY e.date ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Event Passes - EventSphere</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f4f6f9;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        h2.section-heading {
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 30px;
        }

        .card-pass {
            position: relative;
            padding: 25px;
            border-radius: 12px;
            border: none;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-left: 5px solid #0d6efd;
        }

        .card-pass:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .card-pass h5 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 15px;
        }

        .card-pass p {
            margin: 5px 0;
            font-size: 0.95rem;
            color: #555;
        }

        .action-btns {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .action-btns .btn {
            flex: 1;
            min-width: 120px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: 0.2s;
        }

        .action-btns .btn i {
            margin-right: 6px;
        }

        .action-btns .btn-primary {
            background: #0d6efd;
            border: none;
        }

        .action-btns .btn-primary:hover {
            background: #0b5ed7;
        }

        .action-btns .btn-success {
            background: #198754;
            border: none;
        }

        .action-btns .btn-success:hover {
            background: #157347;
        }

        .action-btns .btn-secondary {
            background: #6c757d;
            border: none;
        }

        .modal-header,
        .modal-footer {
            border: none;
        }

        .modal-content {
            border-radius: 12px;
        }
    </style>
</head>

<body>
    <?php include('header.php'); ?>

    <div class="container mt-5 mb-5">
        <h2 class="text-center section-heading">🎟 My Event Passes</h2>

        <div class="row">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php

                    $feedbackGiven = false;
                    if ($row['status'] === 'confirmed') {
                        $fstmt = $conn->prepare("SELECT feedback_id FROM feedback WHERE event_id=? AND student_id=?");
                        $fstmt->bind_param("ii", $row['registration_id'], $uid);
                        $fstmt->execute();
                        $fresult = $fstmt->get_result();
                        if ($fresult && $fresult->num_rows > 0) {
                            $feedbackGiven = true;
                        }
                        $fstmt->close();
                    }
                    ?>
                    <div class="col-md-6">
                        <div class="card-pass" id="pass-<?= $row['registration_id'] ?>">
                            <h5><?= htmlspecialchars($row['event_title']) ?></h5>
                            <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
                            <p><strong>Enrollment No:</strong> <?= htmlspecialchars($row['enrollment_no']) ?></p>
                            <p><strong>Date:</strong> <?= date("d M Y", strtotime($row['date'])) ?></p>
                            <p><strong>Venue:</strong> <?= htmlspecialchars($row['venue']) ?></p>

                            <div class="action-btns">
                                <?php if ($row['status'] === 'confirmed'): ?>
                                    <button class="btn btn-primary" onclick="downloadPass('pass-<?= $row['registration_id'] ?>','<?= htmlspecialchars($row['event_title']) ?>')">
                                        <i class="fa fa-download"></i> Download Pass
                                    </button>
                                    <?php if (!$feedbackGiven): ?>
                                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#feedbackModal" data-eventid="<?= $row['registration_id'] ?>" data-eventtitle="<?= htmlspecialchars($row['event_title']) ?>">
                                            <i class="fa fa-star"></i> Give Feedback
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-secondary" disabled>Feedback Submitted</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100" disabled>⏳ Pending</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">🙁 You have no event registrations yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>


    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h5 class="modal-title" id="feedbackModalLabel">Give Feedback</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="submit_feedback.php" method="post">
                    <div class="modal-body">
                        <input type="hidden" name="event_id" id="modalEventId">
                        <div class="mb-3">
                            <label class="form-label">Rating (1-5)</label>
                            <select name="rating" class="form-select" required>
                                <option value="">Select rating</option>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comments</label>
                            <textarea name="comments" class="form-control" rows="3" placeholder="Write your feedback..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Submit Feedback</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include('footer.php'); ?>

    <script>
        function downloadPass(id, title) {
            const {
                jsPDF
            } = window.jspdf;
            const doc = new jsPDF();
            const card = document.getElementById(id);
            let content = "";
            card.querySelectorAll("h5, p").forEach(el => {
                content += el.textContent + "\n";
            });
            doc.setFontSize(14);
            doc.text(content, 10, 20);
            doc.save(title + "_pass.pdf");
        }


        var feedbackModal = document.getElementById('feedbackModal');
        feedbackModal.addEventListener('show.bs.modal', function(event) {
            var button = event.relatedTarget;
            var eventId = button.getAttribute('data-eventid');
            var eventTitle = button.getAttribute('data-eventtitle');
            var modalTitle = feedbackModal.querySelector('.modal-title');
            var modalEventId = feedbackModal.querySelector('#modalEventId');

            modalTitle.textContent = "Feedback for " + eventTitle;
            modalEventId.value = eventId;
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>