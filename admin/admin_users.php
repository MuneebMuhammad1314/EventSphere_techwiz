<?php
require 'conn.php';
require_admin();

$pageTitle = "USERS";


if (isset($_GET['promote']) || isset($_GET['demote'])) {
    $id = (int)($_GET['promote'] ?? $_GET['demote']);
    $role = isset($_GET['promote']) ? 'organizer' : 'student';
    $pdo->prepare("UPDATE users SET role=? WHERE user_id=?")->execute([$role, $id]);
    header("Location: admin_users.php");
    exit;
}

$users = $pdo->query("SELECT u.*, d.full_name FROM users u LEFT JOIN user_details d ON d.user_id = u.user_id ORDER BY created_at DESC")->fetchAll();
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
                        <th>Email</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($users as $u): ?>
                    <tr>
                        <td><?=$u['user_id']?></td>
                        <td><?=htmlspecialchars($u['email'])?></td>
                        <td><?=htmlspecialchars($u['full_name'] ?? '')?></td>
                        <td><?=$u['role']?></td>
                        <td><?=$u['created_at']?></td>
                        <td>
                            <?php if($u['role'] !== 'organizer'): ?>
                                <a class="btn btn-sm btn-success" href="?promote=<?=$u['user_id']?>">Make Organizer</a>
                            <?php endif;?>
                            <?php if($u['role'] !== 'student'): ?>
                                <a class="btn btn-sm btn-secondary" href="?demote=<?=$u['user_id']?>">Make Student</a>
                            <?php endif;?>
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
