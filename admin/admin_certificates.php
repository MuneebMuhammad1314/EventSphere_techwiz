<?php
require 'conn.php';
require_admin();

// Handle certificate upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['certfile'])) {
    $event_id = (int)$_POST['event_id'];
    $student_id = (int)$_POST['student_id'];
    $f = $_FILES['certfile'];
    if ($f['error'] === 0) {
        $name = time() . '_' . basename($f['name']);
        $dest = __DIR__ . '/../uploads/certificates/';
        if (!is_dir($dest)) mkdir($dest, 0755, true);
        move_uploaded_file($f['tmp_name'], $dest . $name);
        $url = 'uploads/certificates/' . $name;
        $pdo->prepare("INSERT INTO certificates (event_id, student_id, certificate_url) VALUES (?,?,?)")
            ->execute([$event_id,$student_id,$url]);
    }
    header("Location: admin_certificates.php");
    exit;
}

// Fetch data
$rows = $pdo->query("SELECT c.*, e.title as event_title, u.email 
                     FROM certificates c 
                     JOIN events e ON c.event_id=e.event_id 
                     LEFT JOIN users u ON c.student_id=u.user_id 
                     ORDER BY issued_on DESC")->fetchAll();
$events = $pdo->query("SELECT event_id, title FROM events ORDER BY date DESC")->fetchAll();
$students = $pdo->query("SELECT user_id, email FROM users WHERE role='student'")->fetchAll();
$pageTitle = "CERTIFICATE";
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

.card { background: #fff; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.table-hover tbody tr:hover { background-color: #e0f7fa; }

</style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="page-header"><?=$pageTitle?></div>

<div class="content">
    <div class="card p-4 mb-4">
        <h5 class="mb-3">Issue Certificate</h5>
        <form method="post" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-3">
                    <select name="event_id" class="form-select" required>
                        <?php foreach($events as $ev): ?>
                        <option value="<?=$ev['event_id']?>"><?=htmlspecialchars($ev['title'])?></option>
                        <?php endforeach;?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="student_id" class="form-select" required>
                        <?php foreach($students as $s): ?>
                        <option value="<?=$s['user_id']?>"><?=htmlspecialchars($s['email'])?></option>
                        <?php endforeach;?>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="file" name="certfile" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Upload</button>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
    <table class="table table-hover table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Event</th>
                <th>User</th>
                <th>URL</th>
                <th>Issued On</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($rows as $r): ?>
            <tr>
                <td><?=$r['certificate_id']?></td>
                <td><?=htmlspecialchars($r['event_title'])?></td>
                <td><?=htmlspecialchars($r['email'])?></td>
                <td><a href="../<?=htmlspecialchars($r['certificate_url'])?>" target="_blank">View</a></td>
                <td><?=$r['issued_on']?></td>
            </tr>
        <?php endforeach;?>
        </tbody>
    </table>
    </div>
</div>

</body>
</html>
