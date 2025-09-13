<?php
// admin/admin_attendance.php
require 'conn.php';
require_admin();

// toggle attendance via GET
if (isset($_GET['toggle']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $row = $pdo->prepare("SELECT attended FROM attendance WHERE attendance_id=?")->execute([$id]);
    $stmt = $pdo->prepare("SELECT attended FROM attendance WHERE attendance_id=?");
    $stmt->execute([$id]);
    $r = $stmt->fetch();
    if ($r) {
        $new = $r['attended'] ? 0 : 1;
        $pdo->prepare("UPDATE attendance SET attended=?, marked_on=CURRENT_TIMESTAMP WHERE attendance_id=?")->execute([$new, $id]);
    }
    header("Location: admin_attendance.php");
    exit;
}

$rows = $pdo->query("SELECT a.*, e.title as event_title, u.email FROM attendance a JOIN events e ON a.event_id=e.event_id LEFT JOIN users u ON a.student_id = u.user_id ORDER BY marked_on DESC")->fetchAll();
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

.sidebar-header a {
    font-size: 1.3rem;
    color: #fff;
    text-decoration: none;
}

.nav-link {
    color: #cfd8dc;
    padding: 12px 20px;
    margin: 4px 0;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.nav-link:hover {
    background: #1abc9c;
    color: #fff !important;
    transform: translateX(5px);
}

.nav-link.active {
    background: #0f3057;
    color: #fff !important;
}

/* Sidebar footer */
.sidebar-footer a {
    text-decoration: none;
}

/* Top page header */
.page-header {
    position: fixed;
    left: 240px; /* sidebar width */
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
    margin-top: 60px; /* top header height */
    padding: 30px 20px;
    width: 100%;
}

.table-hover tbody tr:hover {
    background-color: #e0f7fa;
}
.test{
  align-items: center;
}
</style>
</head>
<body>

<?php include 'admin_header.php'; ?>

<div class="page-header">
    <h1 class="text-center test" >Attendance </h1>
</div>

<div class="content">
    <div class="table-responsive">
    <table class="table table-hover table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Event</th>
                <th>Name</th>
                <th>Email</th>
                <th>Enroll</th>
                <th>Attended</th>
                <th>Marked On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($rows as $a): ?>
            <tr>
                <td><?=$a['attendance_id']?></td>
                <td><?=htmlspecialchars($a['event_title'])?></td>
                <td><?=htmlspecialchars($a['name'])?></td>
                <td><?=htmlspecialchars($a['email'])?></td>
                <td><?=htmlspecialchars($a['enrollment_no'])?></td>
                <td>
                    <?php if($a['attended']): ?>
                        <span class="badge bg-success">Yes</span>
                    <?php else: ?>
                        <span class="badge bg-danger">No</span>
                    <?php endif; ?>
                </td>
                <td><?=$a['marked_on']?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="?toggle=<?=$a['attendance_id']?>">Toggle</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

</body>
</html>
