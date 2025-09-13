<?php
require 'conn.php';
require_admin();

if (!isset($_GET['event_id']) || !is_numeric($_GET['event_id'])) die("Invalid Event");

$event_id = (int)$_GET['event_id'];
$stmt = $pdo->prepare("SELECT * FROM events WHERE event_id=?");
$stmt->execute([$event_id]);
$event = $stmt->fetch();
if (!$event) die("Event not found");

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_media'])) {
    $caption = $_POST['caption'] ?? '';
    $uploaded_by = $_SESSION['user_id'] ?? null;

    if (isset($_FILES['media_file']) && $_FILES['media_file']['error'] === 0) {
        $file = $_FILES['media_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_image = ['jpg','jpeg','png','gif'];
        $allowed_video = ['mp4','webm','avi','mov'];

        if (in_array($ext, $allowed_image)) $type = 'image';
        elseif (in_array($ext, $allowed_video)) $type = 'video';
        else { $message = "Invalid file type!"; $type = null; }

        if ($type) {
            $filename = uniqid() . '.' . $ext;
            $destination = __DIR__ . '/../uploads/gallery/' . $filename;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $stmt2 = $pdo->prepare("INSERT INTO media_gallery (event_id, file_type, file_url, caption, uploaded_by) VALUES (?, ?, ?, ?, ?)");
                $stmt2->execute([$event_id, $type, $filename, $caption, $uploaded_by]);
                $message = "Media uploaded successfully!";
            } else $message = "Failed to move uploaded file!";
        }
    } else $message = "No file uploaded!";
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Add Media - <?=htmlspecialchars($event['title'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'admin_header.php'; ?>

<div class="content">
    <h2 class="mb-4 border bg-info text-center">Add Media for Event</h2>

    <?php if($message): ?>
        <div class="alert alert-info"><?=htmlspecialchars($message)?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">File (Image/Video)</label>
            <input type="file" name="media_file" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Caption (optional)</label>
            <input type="text" name="caption" class="form-control">
        </div>
        <button class="btn btn-success" name="upload_media">Upload Media</button>
        <a href="admin_media.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
