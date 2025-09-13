<?php
require 'conn.php';
// session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && $user['role'] === 'admin' && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['user_id'];
        $_SESSION['admin_email'] = $user['email'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $msg = "Invalid credentials or not an admin.";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login - EventSphere</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    height: 100vh;
    background: linear-gradient(135deg, #1b263b, #0f3057);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', sans-serif;
}

.card-login {
    width: 100%;
    max-width: 420px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

.card-login .card-header {
    background: #1abc9c;
    color: #fff;
    text-align: center;
    font-weight: bold;
    font-size: 1.5rem;
    padding: 1.5rem;
}

.card-login .card-body {
    padding: 2rem;
}

.btn-login {
    background: linear-gradient(135deg, #1abc9c, #16a085);
    color: #fff;
    font-weight: 600;
    border: none;
    transition: 0.3s;
}

.btn-login:hover {
    background: linear-gradient(135deg, #16a085, #1abc9c);
}

.text-muted small {
    color: #d1d8e0 !important;
}
</style>
</head>
<body>

<div class="card card-login">
    <div class="card-header">Admin Login</div>
    <div class="card-body">
        <?php if($msg): ?>
            <div class="alert alert-danger"><?=htmlspecialchars($msg)?></div>
        <?php endif;?>
        <form method="post">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-login btn-lg">Login</button>
            </div>
        </form>
        <p class="text-center text-muted mt-3 small">
            Use your admin account to login. If none exists, create one via database.
        </p>
    </div>
</div>

</body>
</html>
