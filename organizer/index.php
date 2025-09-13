<?php
session_start();
include "conn.php";

$message = "";

if (isset($_POST['add_event'])) {
    $title        = trim($_POST['title']);
    $description  = trim($_POST['description']);
    $category     = trim($_POST['category']);
    $event_date   = $_POST['event_date'];
    $event_time   = $_POST['event_time'];
    $end_date     = !empty($_POST['end_date']) ? $_POST['end_date'] : null;
    $end_time     = !empty($_POST['end_time']) ? $_POST['end_time'] : null;
    $venue        = trim($_POST['venue']);
    $total_seats  = intval($_POST['total_seats']);
    $organizer_id = $_SESSION['user_id'];

    $image = null; 

    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/events/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $imageName;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $image = $imageName; 
        } else {
            $message = " Failed to upload image! Error: " . $_FILES['image']['error'];
        }
    }

    if ($title && $category && $event_date && $event_time && $venue && $total_seats) {
        $stmt = $conn->prepare(
            "INSERT INTO events 
            (title, description, category, date, time, end_date, end_time, venue, total_seats, image, organizer_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        
        if ($stmt) {
            $stmt->bind_param(
                "ssssssssiss",
                $title,
                $description,
                $category,
                $event_date,
                $event_time,
                $end_date,
                $end_time,
                $venue,
                $total_seats,
                $image,
                $organizer_id
            );

            if ($stmt->execute()) {
                $event_id = $conn->insert_id;
                $stmt2 = $conn->prepare(
                    "INSERT INTO event_seating (event_id, total_seats, seats_booked, waitlist_enabled) 
                     VALUES (?, ?, 0, 1)"
                );
                $stmt2->bind_param("ii", $event_id, $total_seats);
                
                if ($stmt2->execute()) {
                    $message = " Event added successfully with $total_seats seats.";
                } else {
                    $message = " Something went wrong with seating info. Try again.";
                }

            } else {
                $message = " Something went wrong with the main event details. Try again.";
            }
        } else {
            $message = " Database query preparation failed.";
        }
    } else {
        $message = " Please fill all required fields including Total Seats.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventSphere - Add Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

  <?php include('header.php'); ?>

  <div class="container page-container">
    <h2 class="page-title"><i class="fas fa-calendar-plus me-2"></i>Create New Event</h2>

    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <div class="event-card">
          <div class="card-header">
            <h5><i class="fas fa-plus-circle"></i>Event Details</h5>
          </div>

          <div class="card-body">
            <?php if (!empty($message)): ?>
              <div class="alert alert-info"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" id="eventForm">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-heading"></i>Event Title</label>
                  <input type="text" name="title" class="form-control" placeholder="Enter event title" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-tag"></i>Category</label>
                  <input type="text" name="category" class="form-control" placeholder="Seminar, Workshop, Sports" required>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label"><i class="fas fa-align-left"></i>Description</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Describe your event..."></textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-calendar-day"></i>Start Date</label>
                  <input type="date" name="event_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-clock"></i>Start Time</label>
                  <input type="time" name="event_time" class="form-control" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-calendar-check"></i>End Date (Optional)</label>
                  <input type="date" name="end_date" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-clock"></i>End Time (Optional)</label>
                  <input type="time" name="end_time" class="form-control">
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label"><i class="fas fa-map-marker-alt"></i>Location</label>
                <input type="text" name="venue" class="form-control" placeholder="Enter event location" required>
              </div>

              <div class="mb-3">
                <label class="form-label"><i class="fas fa-chair"></i>Total Seats</label>
                <input type="number" name="total_seats" class="form-control" min="1" placeholder="Number of available seats" required>
              </div>

              <div class="mb-4">
                <label class="form-label"><i class="fas fa-image"></i>Event Image</label>
                <div class="file-upload-container">
                  <label for="imageUpload" class="file-upload-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Click to upload an image</span>
                    <small>JPG, PNG or GIF (Max 5MB)</small>
                  </label>
                  <input type="file" name="image" id="imageUpload" class="file-input" accept="image/*">
                  <div class="file-preview" id="imagePreview"></div>
                </div>
              </div>

              <button type="submit" name="add_event" class="btn btn-submit">
                <i class="fas fa-plus-circle me-2"></i>Create Event
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.getElementById('imageUpload').addEventListener('change', function(e) {
      const file = e.target.files[0];
      const preview = document.getElementById('imagePreview');
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.innerHTML = `<img src="${e.target.result}" alt="Image preview">`;
          preview.style.display = 'block';
        }
        reader.readAsDataURL(file);
      } else {
        preview.style.display = 'none';
        preview.innerHTML = '';
      }
    });
  </script>
</body>

</html>








<style>
  :root {
    --primary-purple: #6a11cb;
    --secondary-purple: #7e3ff2;
    --dark-purple: #4d089a;
    --light-purple: #f0e6ff;
    --card-bg: rgba(255, 255, 255, 0.95);
    --text-dark: #2d2b55;
    --text-light: #f8f9fa;
  }

  body {
    background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
    font-family: 'Poppins', sans-serif;
    color: var(--text-light);
    min-height: 100vh;
    padding-bottom: 2rem;
  }

  .page-container {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 10px;
    margin-top: 2rem;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);

  }

  .page-title {
    font-weight: 700;
    text-align: center;
    margin-bottom: 2rem;
    color: white;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    position: relative;
    padding-bottom: 15px;
  }

  .page-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #ff7eee, #7e3ff2);
    border-radius: 2px;
  }

  .event-card {
    background: var(--card-bg);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(106, 17, 203, 0.2);
    border: none;
  }

  .card-header {
    background: linear-gradient(135deg, var(--primary-purple), var(--dark-purple));
    color: white;
    border-top-left-radius: 20px;
    border-top-right-radius: 20px;
    padding: 1.5rem;
    text-align: center;
    border: none;
  }

  .card-header h5 {
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
  }

  .card-body {
    padding: 2rem;
    color: var(--text-dark);
  }

  .card-footer {
    background: rgba(240, 230, 255, 0.5);
    border-top: 1px solid rgba(106, 17, 203, 0.1);
    padding: 1.2rem;
    text-align: center;
    border-bottom-left-radius: 20px;
    border-bottom-right-radius: 20px;
  }

  .form-label {
    font-weight: 600;
    color: var(--dark-purple);
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .form-control {
    border-radius: 12px;
    padding: 0.8rem 1rem;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
    font-size: 1rem;
  }

  .form-control:focus {
    border-color: var(--secondary-purple);
    box-shadow: 0 0 0 0.25rem rgba(126, 63, 242, 0.25);
  }

  .form-control::placeholder {
    color: #adb5bd;
  }

  textarea.form-control {
    min-height: 120px;
    resize: vertical;
  }

  .file-upload-container {
    position: relative;
  }

  .file-upload-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border: 2px dashed var(--secondary-purple);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: rgba(126, 63, 242, 0.05);
  }

  .file-upload-label:hover {
    background: rgba(126, 63, 242, 0.1);
    border-color: var(--primary-purple);
  }

  .file-upload-label i {
    font-size: 2rem;
    color: var(--secondary-purple);
    margin-bottom: 0.5rem;
  }

  .file-upload-label span {
    color: var(--dark-purple);
    font-weight: 500;
  }

  .file-upload-label small {
    color: #6c757d;
    margin-top: 0.5rem;
  }

  .file-input {
    position: absolute;
    width: 0;
    height: 0;
    opacity: 0;
  }

  .file-preview {
    margin-top: 1rem;
    text-align: center;
    display: none;
  }

  .file-preview img {
    max-width: 100%;
    max-height: 200px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  }

  .btn-submit {
    background: linear-gradient(135deg, var(--secondary-purple), var(--primary-purple));
    color: white;
    border: none;
    border-radius: 12px;
    padding: 1rem 2rem;
    font-weight: 600;
    font-size: 1.1rem;
    width: 100%;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(126, 63, 242, 0.3);
    margin-top: 1rem;
  }

  .btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(126, 63, 242, 0.4);
    background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
    color: white;
  }

  .btn-back {
    color: var(--secondary-purple);
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
  }

  .btn-back:hover {
    color: var(--dark-purple);
    gap: 12px;
  }

  .alert {
    border-radius: 12px;
    border: none;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.9);
  }

  .required-field:after {
    content: " *";
    color: #dc3545;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .page-container {
      padding: 1rem;
      margin: 1rem;
      border-radius: 15px;
    }

    .card-body {
      padding: 1.5rem;
    }

    .card-header {
      padding: 1.2rem;
    }
  }

  @media (max-width: 576px) {
    .page-title {
      font-size: 1.75rem;
    }

    .form-control {
      padding: 0.7rem 0.9rem;
    }

    .btn-submit {
      padding: 0.8rem 1.5rem;
      font-size: 1rem;
    }
  }

  /* Animation */
  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }

    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .event-card {
    animation: fadeIn 0.5s ease-out;
  }
</style>