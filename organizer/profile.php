<?php
session_start();
include "conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];
$message = "";


if (isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name']);
    $enrollment_no = trim($_POST['enrollment_no']);

    
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
        $target_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $file_name;
        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);
        $stmt = $conn->prepare("UPDATE user_details SET full_name=?, enrollment_no=?, profile_pic=? WHERE user_id=?");
        $stmt->bind_param("sssi", $full_name, $enrollment_no, $file_name, $uid);
    } else {
        $stmt = $conn->prepare("UPDATE user_details SET full_name=?, enrollment_no=? WHERE user_id=?");
        $stmt->bind_param("ssi", $full_name, $enrollment_no, $uid);
    }

    if ($stmt->execute()) {
        $message = "✅ Profile updated successfully!";
    } else {
        $message = "❌ Error updating profile.";
    }
    $stmt->close();
}


if (isset($_POST['change_password'])) {
    $current_pass = $_POST['current_pass'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    
    $stmt = $conn->prepare("SELECT password FROM users WHERE user_id=?");
    $stmt->bind_param("i", $uid);
    $stmt->execute();
    $stmt->bind_result($hashed_pass);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current_pass, $hashed_pass)) {
        $message = "❌ Current password is incorrect!";
    } elseif ($new_pass !== $confirm_pass) {
        $message = "❌ New password and confirm password do not match!";
    } else {
        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password=? WHERE user_id=?");
        $stmt->bind_param("si", $new_hash, $uid);
        if ($stmt->execute()) {
            $message = "✅ Password changed successfully!";
        } else {
            $message = "❌ Error changing password.";
        }
        $stmt->close();
    }
}


$stmt = $conn->prepare("SELECT email, role FROM users WHERE user_id=?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$stmt->bind_result($email, $role);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare("SELECT full_name, enrollment_no, profile_pic FROM user_details WHERE user_id=?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$stmt->bind_result($full_name, $enrollment_no, $profile_pic);
$stmt->fetch();
$stmt->close();

$profile_pic = $profile_pic ?: 'default-avatar.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile - EventSphere</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<?php include('header.php'); ?>

<div class="container mt-5 mb-5">
    <h2 class="text-center text-primary mb-4">My Profile</h2>

    <?php if ($message): ?>
        <div class="alert alert-info text-center"><?= $message ?></div>
    <?php endif; ?>

    <div class="row">
        
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Account Info</div>
                <div class="card-body">
                    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
                    <p><strong>Role:</strong> <?= htmlspecialchars($role) ?></p>
                </div>
            </div>
        </div>

        
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">Personal Info</div>
                <div class="card-body">
                    <form method="post" enctype="multipart/form-data">
                        <div class="mb-3 text-center">
                            <img src="uploads/<?= htmlspecialchars($profile_pic) ?>" alt="Profile"
                                 class="rounded-circle" width="100" height="100">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($full_name) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Enrollment No</label>
                            <input type="text" name="enrollment_no" class="form-control" value="<?= htmlspecialchars($enrollment_no) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Profile Picture</label>
                            <input type="file" name="profile_pic" class="form-control">
                        </div>
                        <button type="submit" name="update_profile" class="btn btn-success w-100">Update Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white">Change Password</div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_pass" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_pass" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_pass" class="form-control" required>
                        </div>
                        <button type="submit" name="change_password" class="btn btn-warning w-100">Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
