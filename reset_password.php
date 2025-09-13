<?php
session_start();
include "conn.php";
$message = "";

if(!isset($_SESSION['reset_email'])){
    header("Location: forgot_password.php");
    exit;
}

$email = $_SESSION['reset_email'];

if(isset($_POST['reset_password'])){
    $otp = intval($_POST['otp']);
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if($otp == $_SESSION['reset_otp'] && time() - $_SESSION['otp_time'] <= 300){
        if($new_pass === $confirm_pass){
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password=? WHERE email=?");
            $stmt->bind_param("ss", $hashed_pass, $email);
            $stmt->execute();
            unset($_SESSION['reset_email'], $_SESSION['reset_otp'], $_SESSION['otp_time']);
            $message = "✅ Password reset successfully! <a href='login.php'>Login</a>";
        } else {
            $message = "❌ Passwords do not match!";
        }
    } else {
        $message = "❌ Invalid or expired OTP!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9ff, #dce7ff);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            border: 1px solid #dee2e6;
        }
        .card h3 {
            font-weight: 600;
            color: #2c3e50;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
        }
        .btn-success {
            border-radius: 10px;
            font-weight: 600;
            padding: 12px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card p-4 mx-auto" style="max-width: 420px;">
        <h3 class="text-center mb-3">Reset Password</h3>
        <?php if($message) echo "<div class='alert alert-info text-center'>$message</div>"; ?>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">OTP</label>
                <input type="number" name="otp" class="form-control" placeholder="Enter OTP" required>
            </div>
            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password" required>
            </div>
            <button type="submit" name="reset_password" class="btn btn-success w-100">Reset Password</button>
        </form>
    </div>
</div>
</body>
</html>
