<?php
require 'conn.php';
require_admin();


if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $row = $pdo->prepare("SELECT file_url FROM media_gallery WHERE media_id=?");
    $row->execute([$id]);
    $r = $row->fetch();
    if ($r && file_exists(__DIR__ . '/../uploads/' . basename($r['file_url']))) {
       
    }
    $pdo->prepare("DELETE FROM media_gallery WHERE media_id=?")->execute([$id]);
    header("Location: admin_media.php");
    exit;
}


$events = $pdo->query("SELECT * FROM events ORDER BY created_at DESC")->fetchAll();


$media = $pdo->query("SELECT m.*, e.title as event_title, u.email 
                      FROM media_gallery m 
                      JOIN events e ON m.event_id=e.event_id 
                      LEFT JOIN users u ON m.uploaded_by=u.user_id 
                      ORDER BY uploaded_on DESC")->fetchAll();

$pageTitle = "MEDIA";
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?=$pageTitle?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    display: flex;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f2f5f9;
}

.sidebar {
    width: 240px;
    min-height: 100vh;
    background: linear-gradient(180deg, #1b263b, #162447);
    position: fixed;
    top: 0;
    left: 0;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding-bottom: 20px;
}

.nav-link {
    color: #cfd8dc;
    padding: 12px 20px;
    margin: 4px 0;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-link:hover { background: #1abc9c; color: #fff !important; transform: translateX(5px); }
.nav-link.active { background: #0f3057; color: #fff !important; }

/* Page header */
.page-header {
    position: fixed;
    left: 240px;
    top: 0;
    width: calc(100% - 240px);
    height: 60px;
    background: linear-gradient(180deg, #1b263b, #162447);
    color: #fff;
    display: flex;
    align-items: center;
    padding: 0 20px;
    font-size: 1.4rem;
    font-weight: 500;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    z-index: 900;
    padding-left: 500px;
}

/* Content */
.content {
    margin-left: 240px;
    margin-top: 60px;
    padding: 30px 20px;
    width: 100%;
}

.card { 
    border-radius: 10px; 
    box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
}

.table-hover tbody tr:hover { background-color: #e0f7fa; }

</style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="page-header"><?=$pageTitle?></div>

<div class="content">

    <h4>Events - Add Media</h4>
    <div class="row mb-4">
        <?php foreach($events as $e): ?>
        <div class="col-md-4 mb-3">
            <div class="card h-100 p-3">
                <h5 class="card-title"><?=htmlspecialchars($e['title'])?></h5>
                <p class="card-text">
                    Date: <?=htmlspecialchars($e['date'])?><br>
                    Time: <?=htmlspecialchars($e['time'])?><br>
                    Venue: <?=htmlspecialchars($e['venue'])?>
                </p>
                <a href="add_media.php?event_id=<?=$e['event_id']?>" class="btn btn-primary">Add Media</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <hr>

    <h4>Existing Media</h4>
    <div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>Type</th>
                    <th>File</th>
                    <th>Uploaded By</th>
                    <th>Uploaded On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($media as $m): ?>
                <tr>
                    <td><?=$m['media_id']?></td>
                    <td><?=htmlspecialchars($m['event_title'])?></td>
                    <td><?=$m['file_type']?></td>
                    <td>
                        <a target="_blank" href="../uploads/<?=htmlspecialchars(basename($m['file_url']))?>">
                            <?=htmlspecialchars(basename($m['file_url']))?>
                        </a>
                    </td>
                    <td><?=htmlspecialchars($m['email'])?></td>
                    <td><?=$m['uploaded_on']?></td>
                    <td>
                        <a class="btn btn-sm btn-danger" href="?delete=<?=$m['media_id']?>" onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    </div>

</div>

</body>
</html>
