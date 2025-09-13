<?php
require 'conn.php';
require_admin();

require __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


if (isset($_GET['approve'])) {
    $id = (int)$_GET['approve'];
    $stmt = $pdo->prepare("UPDATE events SET status='approved' WHERE event_id=?");
    $stmt->execute([$id]);

    $stmt2 = $pdo->prepare("SELECT * FROM events WHERE event_id=?");
    $stmt2->execute([$id]);
    $event = $stmt2->fetch();

    if ($event) {
        $users = $pdo->query("SELECT u.email, ud.full_name 
                              FROM users u 
                              LEFT JOIN user_details ud ON u.user_id=ud.user_id 
                              WHERE u.email IS NOT NULL")->fetchAll();
        if ($users) {
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'muneebarshad1314@gmail.com';
                $mail->Password = 'ghkt tfud sdyy pibl'; // Gmail app password
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('muneebarshad1314@gmail.com', 'EventSphere');
                $mail->isHTML(true);
                $mail->Subject = "New Event Approved: " . $event['title'];
                $mailBody = "
                    <h3>🎉 Good News! 🎉</h3>
                    <p>A new event has just been <b>approved</b> on EventSphere!</p>
                    <p>Participate Now!</p>
                ";
                $mail->Body = $mailBody;

                // ✅ Fast way: Add all users in BCC
                foreach ($users as $u) {
                    $mail->addBCC($u['email'], $u['full_name'] ?? '');
                }

                $mail->send();
            } catch (Exception $e) {
                error_log("Email sending failed: " . $mail->ErrorInfo);
            }
        }
    }

    header("Location: admin_events.php");
    exit;
}

if (isset($_GET['reject'])) {
    $id = (int)$_GET['reject'];
    $pdo->prepare("UPDATE events SET status='rejected' WHERE event_id=?")->execute([$id]);
    header("Location: admin_events.php");
    exit;
}

if (isset($_GET['expire'])) {
    $id = (int)$_GET['expire'];
    $pdo->prepare("UPDATE events SET status='expired' WHERE event_id=?")->execute([$id]);
    header("Location: admin_events.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM events WHERE event_id=?")->execute([$id]);
    header("Location: admin_events.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_event'])) {
    $id = (int)$_POST['event_id'];
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $venue = $_POST['venue'];
    $total_seats = (int)$_POST['total_seats'];
    $pdo->prepare("UPDATE events SET title=?, description=?, date=?, time=?, venue=?, total_seats=? WHERE event_id=?")
        ->execute([$title,$desc,$date,$time,$venue,$total_seats,$id]);
    header("Location: admin_events.php");
    exit;
}

$edit_event = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE event_id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_event = $stmt->fetch();
}

$events = $pdo->query("SELECT e.*, u.email as organizer_email 
                       FROM events e 
                       LEFT JOIN users u ON e.organizer_id = u.user_id 
                       ORDER BY created_at DESC")->fetchAll();
$pageTitle = "MANAGE EVENTS";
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
.card { border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.table-hover tbody tr:hover { background-color: #e0f7fa; }
</style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="page-header"><?=$pageTitle?></div>

<div class="content">
    <?php if($edit_event): ?>
    <div class="card p-4 mb-4">
        <h5>Edit Event #<?= $edit_event['event_id'] ?></h5>
        <form method="post">
            <input type="hidden" name="event_id" value="<?= $edit_event['event_id'] ?>">
            <div class="mb-2"><input name="title" class="form-control" value="<?=htmlspecialchars($edit_event['title'])?>"></div>
            <div class="mb-2"><textarea name="description" class="form-control"><?=htmlspecialchars($edit_event['description'])?></textarea></div>
            <div class="row g-2">
                <div class="col"><input type="date" name="date" class="form-control" value="<?=$edit_event['date']?>"></div>
                <div class="col"><input type="time" name="time" class="form-control" value="<?=$edit_event['time']?>"></div>
                <div class="col"><input name="venue" class="form-control" value="<?=htmlspecialchars($edit_event['venue'])?>"></div>
                <div class="col"><input type="number" name="total_seats" class="form-control" value="<?= $edit_event['total_seats'] ?>"></div>
            </div>
            <div class="mt-2">
                <button class="btn btn-success" name="edit_event">Save</button> 
                <a href="admin_events.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
    <table class="table table-hover table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Title</th><th>Date & Time</th><th>Organizer</th><th>Status</th><th>Seats</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($events as $e): ?>
            <tr>
                <td><?=$e['event_id']?></td>
                <td><?=htmlspecialchars($e['title'])?></td>
                <td><?=$e['date']?> <?=$e['time']?></td>
                <td><?=htmlspecialchars($e['organizer_email'])?></td>
                <td><?=$e['status']?></td>
                <td><?=$e['total_seats']?></td>
                <td>
                    <?php if($e['status'] !== 'approved'): ?>
                        <a class="btn btn-sm btn-success" href="?approve=<?=$e['event_id']?>">Approve</a>
                    <?php endif;?>
                    <?php if($e['status'] !== 'rejected'): ?>
                        <a class="btn btn-sm btn-warning" href="?reject=<?=$e['event_id']?>">Reject</a>
                    <?php endif;?>
                    <?php if($e['status'] !== 'expired'): ?>
                        <a class="btn btn-sm btn-secondary" href="?expire=<?=$e['event_id']?>" onclick="return confirm('Mark this event as expired?')">Expire</a>
                    <?php endif;?>
                    <a class="btn btn-sm btn-primary" href="?edit=<?=$e['event_id']?>">Edit</a>
                    <a class="btn btn-sm btn-danger" href="?delete=<?=$e['event_id']?>" onclick="return confirm('Delete this event?')">Delete</a>
                </td>
            </tr>
        <?php endforeach;?>
        </tbody>
    </table>
    </div>
</div>

</body>
</html>
