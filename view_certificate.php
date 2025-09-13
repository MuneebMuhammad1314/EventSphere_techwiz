<?php

session_start();
require 'conn.php'; 


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT c.*, e.title AS event_title 
                       FROM certificates c 
                       JOIN events e ON c.event_id = e.event_id 
                       WHERE c.student_id=? 
                       ORDER BY c.issued_on DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

$certs = [];
while($row = $result->fetch_assoc()) {
    $certs[] = $row;
}

$stmt->close();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>My Certificates</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php
    include('header.php');
    ?>
<div class="container my-5">
    <h3>My Certificates</h3>
    <?php if(empty($certs)): ?>
        <p>You have not received any certificates yet.</p>
    <?php else: ?>
        <div class="row">
            <?php foreach($certs as $c): ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?=htmlspecialchars($c['event_title'])?></h5>
                        <p>Issued on: <?=$c['issued_on']?></p>
                        <?php 
                        $ext = pathinfo($c['certificate_url'], PATHINFO_EXTENSION);
                        if(in_array(strtolower($ext), ['jpg','jpeg','png','gif'])): ?>
                            <img src="<?=htmlspecialchars($c['certificate_url'])?>" class="img-fluid mb-2">
                        <?php else: ?>
                            <p>Certificate file: <?=htmlspecialchars(basename($c['certificate_url']))?></p>
                        <?php endif; ?>
                        <a href="<?=htmlspecialchars($c['certificate_url'])?>" class="btn btn-primary btn-sm" download>Download</a>
                        <a href="<?=htmlspecialchars($c['certificate_url'])?>" class="btn btn-secondary btn-sm" target="_blank">View</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
    include('footer.php');
    ?>
</body>
</html>
