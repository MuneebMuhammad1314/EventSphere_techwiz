<?php
require 'conn.php';
require_admin();

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $pdo->prepare("DELETE FROM feedback WHERE feedback_id=?")->execute([ (int)$_GET['delete'] ]);
    header("Location: admin_feedback.php");
    exit;
}

$rows = $pdo->query("SELECT f.*, e.title as event_title, u.email FROM feedback f JOIN events e ON f.event_id=e.event_id LEFT JOIN users u ON f.student_id = u.user_id ORDER BY submitted_on DESC")->fetchAll();
$pageTitle = "FEEDBACK";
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
    <div class="card p-4">
        <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>User</th>
                    <th>Rating</th>
                    <th>Comments</th>
                    <th>Submitted On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rows as $r): ?>
                <tr>
                    <td><?=$r['feedback_id']?></td>
                    <td><?=htmlspecialchars($r['event_title'])?></td>
                    <td><?=htmlspecialchars($r['email'])?></td>
                    <td><?=$r['rating']?></td>
                    <td><?=htmlspecialchars($r['comments'])?></td>
                    <td><?=$r['submitted_on']?></td>
                    <td>
                        <a class="btn btn-sm btn-danger" href="?delete=<?=$r['feedback_id']?>" onclick="return confirm('Delete feedback?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach;?>
            </tbody>
        </table>
        </div>
    </div>
</div>

</body>
</html>
