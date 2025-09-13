<?php
require 'conn.php';
require_admin();

// counts
$counts = [];
$tables = [
  'events' => 'total_events',
  'users' => 'total_users',
  'registrations' => 'total_registrations',
  'feedback' => 'total_feedback',
  'media_gallery' => 'total_media'
];
foreach($tables as $tbl => $key) {
  $stmt = $pdo->query("SELECT COUNT(*) as c FROM {$tbl}");
  $row = $stmt->fetch();
  $counts[$key] = $row['c'] ?? 0;
}

// fetch recent events
$recent_events = $pdo->query("SELECT event_id,title,date,status FROM events ORDER BY created_at DESC LIMIT 8")->fetchAll();
$pageTitle = "Dashboard";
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

/* Sidebar */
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
    box-shadow: 2px 0 5px rgba(0,0,0,0.2);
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

/* Top page header */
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

/* Content area */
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
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card p-3 text-center bg-primary text-white">
                <h5>Events</h5>
                <h2><?=$counts['total_events']?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center bg-success text-white">
                <h5>Users</h5>
                <h2><?=$counts['total_users']?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center bg-warning text-dark">
                <h5>Registrations</h5>
                <h2><?=$counts['total_registrations']?></h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 text-center bg-info text-white">
                <h5>Feedback</h5>
                <h2><?=$counts['total_feedback']?></h2>
            </div>
        </div>
    </div>

    <h5 class="mb-3">Recent Events</h5>
    <div class="table-responsive">
    <table class="table table-hover table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($recent_events as $e): ?>
            <tr>
                <td><?= $e['event_id'] ?></td>
                <td><?= htmlspecialchars($e['title']) ?></td>
                <td><?= $e['date'] ?></td>
                <td><?= $e['status'] ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="admin_events.php?edit=<?=$e['event_id']?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="admin_events.php?delete=<?=$e['event_id']?>" onclick="return confirm('Delete event?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

</body>
</html>
