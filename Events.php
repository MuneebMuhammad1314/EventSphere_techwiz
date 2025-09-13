<?php
session_start();
include "conn.php";

$message = "";

if (isset($_POST['save_participation'])) {
  if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php?msg=login_required");
    exit;
  }

  $event_id      = intval($_POST['event_id']);
  $user_id       = $_SESSION['user_id'];
  $name          = trim($_POST['name']);
  $email         = trim($_POST['email']);
  $enrollment_no = trim($_POST['enrollment_no']);
  $status        = 'approved';

  $stmt = $conn->prepare("INSERT IGNORE INTO registrations (event_id, student_id, name, email, enrollment_no, status) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("iissss", $event_id, $user_id, $name, $email, $enrollment_no, $status);
  $stmt->execute();
  $message = $stmt->affected_rows ? "✅ Your participation has been recorded!" : "❌ Something went wrong.";
}

$result = $conn->query("SELECT event_id, title, description, category, `date`, `time`, venue, image, status FROM events WHERE status IN ('approved','booked') ORDER BY `date` ASC");
$events = [];
while ($row = $result->fetch_assoc()) {
  $events[] = $row;
}
?>

<?php include "header.php"; ?>

<style>
  .event-card .card {
    height: 100%;
    min-height: 420px;
    display: flex;
    flex-direction: column;
    border-radius: 12px;
    overflow: hidden;
    transition: transform .2s ease-in-out;
  }
  .event-card .card:hover {
    transform: translateY(-5px);
  }
  .card-img-top {
    height: 200px;
    object-fit: cover;
    width: 100%;
  }
  .card-body {
    flex-grow: 1;
  }
  .modal-content {
    border-radius: 15px;
    overflow: hidden;
    border: none;
    box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.15);
    font-family: 'Poppins', sans-serif;
  }
  .modal-header {
    background: #004aad;
    color: #fff;
    border-bottom: none;
  }
  .modal-header .btn-close {
    filter: invert(1);
  }
  .modal-body {
    padding: 20px;
  }
  .modal-event-image {
    width: 100%;
    max-height: 400px;
    object-fit: contain;
    margin-bottom: 15px;
    border-radius: 8px;
  }
</style>
<main>
  <section class="page-header">
    <div class="container">
      <h1>Events</h1>
      <p>Discover and participate in our exciting college events</p>
    </div>
  </section>

  <section class="events-section">
    <div class="container">

      <?php if ($message): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
      <?php endif; ?>

      <div class="text-center mb-4">
        <input type="text" id="searchBox" class="form-control w-50 mx-auto" placeholder="Search events by title, category or venue...">
      </div>

      <div class="row" id="eventsGrid">
        <?php if (!empty($events)): ?>
          <?php $count=0; foreach ($events as $event): $count++; ?>
            <div class="col-md-6 col-lg-4 mb-4 event-card" style="<?= $count > 6 ? 'display:none;' : '' ?>">
              <div class="card shadow h-100 w-100">
                <?php if ($event['image']): ?>
                  <img src="uploads/events/<?= htmlspecialchars($event['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($event['title']) ?>">
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title"><?= htmlspecialchars($event['title']) ?></h5>
                  <p class="card-text"><?= substr(htmlspecialchars($event['description']), 0, 100) ?>...</p>
                  <p><i class="fas fa-tags"></i> <?= $event['category'] ?> <br>
                    <i class="fas fa-clock"></i> <?= $event['time'] ?> <br>
                    <i class="fas fa-map-marker-alt"></i> <?= $event['venue'] ?>
                  </p>
                  <?php if ($event['status'] === 'booked'): ?>
                    <span class="badge bg-danger mt-auto">Booked</span>
                  <?php else: ?>
                    <button class="btn btn-primary mt-auto" data-bs-toggle="modal" data-bs-target="#eventModal<?= $event['event_id'] ?>">View Details</button>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <div class="modal fade" id="eventModal<?= $event['event_id'] ?>" tabindex="-1">
              <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title"><?= htmlspecialchars($event['title']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <?php if ($event['image']): ?>
                      <img src="uploads/events/<?= htmlspecialchars($event['image']) ?>" class="modal-event-image" alt="<?= htmlspecialchars($event['title']) ?>">
                    <?php endif; ?>
                    <p><strong>Date:</strong> <?= $event['date'] ?> | <strong>Time:</strong> <?= $event['time'] ?></p>
                    <p><strong>Venue:</strong> <?= $event['venue'] ?></p>
                    <p><?= nl2br(htmlspecialchars($event['description'])) ?></p>
                  </div>
                  <div class="modal-footer">
                    <?php if ($event['status'] === 'booked'): ?>
                      <span class="badge bg-danger">This event is already booked</span>
                    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
                      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#participateModal<?= $event['event_id'] ?>" data-bs-dismiss="modal">Participate</button>
                    <?php else: ?>
                      <a href="login.php" class="btn btn-light">Login to Participate</a>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>

            <div class="modal fade" id="participateModal<?= $event['event_id'] ?>" tabindex="-1">
              <div class="modal-dialog modal-md modal-dialog-centered">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Participate in <?= htmlspecialchars($event['title']) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <form method="post">
                    <div class="modal-body">
                      <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                      <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= $_SESSION['name'] ?? '' ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $_SESSION['email'] ?? '' ?>" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Enrollment No</label>
                        <input type="text" name="enrollment_no" class="form-control" value="<?= $_SESSION['enrollment_no'] ?? '' ?>" required>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="submit" name="save_participation" class="btn btn-success">Confirm Participation</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center">No events found.</p>
        <?php endif; ?>
      </div>

      <?php if (count($events) > 6): ?>
        <div class="text-center mt-3">
          <button id="loadMoreBtn" class="btn btn-outline-primary">Load More</button>
          <div id="loadingSpinner" class="mt-3" style="display:none;">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<script>
  document.getElementById("searchBox").addEventListener("keyup", function() {
    let query = this.value.toLowerCase();
    document.querySelectorAll(".event-card").forEach(card => {
      let text = card.innerText.toLowerCase();
      card.style.display = text.includes(query) ? "block" : "none";
    });
  });

  const loadMoreBtn = document.getElementById("loadMoreBtn");
  const loadingSpinner = document.getElementById("loadingSpinner");
  if (loadMoreBtn) {
    loadMoreBtn.addEventListener("click", function() {
      loadMoreBtn.style.display = "none";
      loadingSpinner.style.display = "block";
      setTimeout(() => {
        document.querySelectorAll(".event-card").forEach(card => {
          card.style.display = "block";
        });
        loadingSpinner.style.display = "none";
      }, 1000);
    });
  }
</script>

<?php include "footer.php"; ?>
