<?php
session_start();
require 'vendor/autoload.php'; 
include "conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['ajax']) && $_POST['ajax']=="1"){
    $response = ["status"=>"error","message"=>"Something went wrong"];
    if(isset($_POST['email'])){
        $email = trim($_POST['email']);
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if($stmt->num_rows > 0){
            $otp = rand(100000,999999);
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_otp'] = $otp;
            $_SESSION['otp_time'] = time();
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; 
                $mail->SMTPAuth = true;
                $mail->Username = 'muneebarshad1314@gmail.com'; 
                $mail->Password = 'ghkt tfud sdyy pibl'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                $mail->setFrom('muneebarshad1314@gmail.com', 'EventSphere');
                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Password Reset OTP';
                $mail->Body = "Your OTP for password reset is: <b>$otp</b>. It expires in 5 minutes.";
                $mail->send();
                $response = ["status"=>"success","message"=>"✅ OTP sent to your email."];
            } catch (Exception $e) {
                $response = ["status"=>"error","message"=>"❌ OTP could not be sent. Mailer Error: {$mail->ErrorInfo}"];
            }
        } else {
            $response = ["status"=>"error","message"=>"❌ Email not found!"];
        }
    }
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #f0f4ff, #d9e4ff);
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
        .btn-primary {
            border-radius: 10px;
            font-weight: 600;
            padding: 12px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card p-4 mx-auto" style="max-width: 420px;">
        <h3 class="text-center mb-3">Forgot Password</h3>
        <div id="otpMessage" class="text-center mb-3"></div>
        <form id="otpForm">
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send OTP</button>
        </form>
    </div>
</div>
<script>
$("#otpForm").submit(function(e){
    e.preventDefault();
    $("#otpMessage").html("⏳ Sending OTP...");
    $.post("", $(this).serialize()+"&ajax=1", function(data){
        let res = JSON.parse(data);
        $("#otpMessage").html(res.message);
        if(res.status==="success"){
            setTimeout(()=>{ window.location.href="reset_password.php"; },1500);
        }
    });
});
</script>
</body>
</html>
