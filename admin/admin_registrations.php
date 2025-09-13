<?php
require 'conn.php';
require_admin();

$pageTitle = "REGISTRATION";

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    if ($action === 'confirm') {
        $pdo->prepare("UPDATE registrations SET status='confirmed' WHERE registration_id=?")->execute([$id]);
    } elseif ($action === 'cancel') {
        $pdo->prepare("UPDATE registrations SET status='cancelled' WHERE registration_id=?")->execute([$id]);
        $pdo->prepare("UPDATE attendance SET attended=0 WHERE registration_id=?")->execute([$id]);
    } elseif ($action === 'waitlist') {
        $pdo->prepare("UPDATE registrations SET status='waitlist' WHERE registration_id=?")->execute([$id]);
    }
    header("Location: admin_registrations.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance_action'])) {
    $rid = (int)$_POST['registration_id'];
    $att = ($_POST['attendance_action'] === 'present') ? 1 : 0;

    $stmt = $pdo->prepare("SELECT event_id, student_id, name, email, enrollment_no FROM registrations WHERE registration_id=?");
    $stmt->execute([$rid]);
    $reg = $stmt->fetch();
    if ($reg) {
        $stmt2 = $pdo->prepare("SELECT attendance_id FROM attendance WHERE event_id=? AND student_id=?");
        $stmt2->execute([$reg['event_id'], $reg['student_id']]);
        $a = $stmt2->fetch();
        if ($a) {
            $pdo->prepare("UPDATE attendance SET attended=?, marked_on=CURRENT_TIMESTAMP WHERE attendance_id=?")->execute([$att, $a['attendance_id']]);
        } else {
            $pdo->prepare("INSERT INTO attendance (event_id, student_id, name, email, enrollment_no, attended) VALUES (?,?,?,?,?,?)")
                ->execute([$reg['event_id'], $reg['student_id'], $reg['name'], $reg['email'], $reg['enrollment_no'], $att]);
        }
        if ($att) {
            $pdo->prepare("UPDATE registrations SET status='confirmed' WHERE registration_id=?")->execute([$rid]);
        }
    }
    header("Location: admin_registrations.php");
    exit;
}

$stmt = $pdo->query("SELECT r.*, e.title AS event_title FROM registrations r JOIN events e ON r.event_id=e.event_id ORDER BY r.registered_on DESC");
$regs = $stmt->fetchAll();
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

.btn-sm { margin: 2px 0; }

</style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="page-header"><?=$pageTitle?></div>

<div class="content">
    <h4><?=$pageTitle?></h4>
    <div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Enroll</th>
                    <th>Status</th>
                    <th>Registered On</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($regs as $r): ?>
                <tr>
                    <td><?=$r['registration_id']?></td>
                    <td><?=htmlspecialchars($r['event_title'])?></td>
                    <td><?=htmlspecialchars($r['name'])?></td>
                    <td><?=htmlspecialchars($r['email'])?></td>
                    <td><?=htmlspecialchars($r['enrollment_no'])?></td>
                    <td><?=$r['status']?></td>
                    <td><?=$r['registered_on']?></td>
                    <td>
                        <a class="btn btn-sm btn-success" href="?action=confirm&id=<?=$r['registration_id']?>">Confirm</a>
                        <a class="btn btn-sm btn-warning" href="?action=waitlist&id=<?=$r['registration_id']?>">Waitlist</a>
                        <a class="btn btn-sm btn-danger" href="?action=cancel&id=<?=$r['registration_id']?>" onclick="return confirm('Cancel registration?')">Cancel</a>
                        <form method="post" style="display:inline-block">
                            <input type="hidden" name="registration_id" value="<?=$r['registration_id']?>">
                            <button class="btn btn-sm btn-primary" name="attendance_action" value="present">Mark Present</button>
                            <button class="btn btn-sm btn-secondary" name="attendance_action" value="absent">Mark Absent</button>
                        </form>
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
