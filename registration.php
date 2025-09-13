<?php
session_start();
include "conn.php"; 

$message = "";

if (isset($_POST['register'])) {
    $full_name     = trim($_POST['full_name']);
    $email         = trim($_POST['email']);
    $mobile        = trim($_POST['mobile']);
    $department    = trim($_POST['department']);
    $enrollment_no = trim($_POST['enrollment_no']);
    $password      = trim($_POST['password']);
    $role          = $_POST['role'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    if (!in_array($role, ['student','organizer'])) {
        $role = 'student';
    }

    $check = $conn->prepare("SELECT user_id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $message = "⚠️ Email already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $hashed_password, $role);

        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;
            $stmt2 = $conn->prepare("INSERT INTO user_details (user_id, full_name, mobile, department, enrollment_no) VALUES (?, ?, ?, ?, ?)");
            $stmt2->bind_param("issss", $user_id, $full_name, $mobile, $department, $enrollment_no);
            $stmt2->execute();
            header("Location: login.php?msg=registered");
            exit;
        } else {
            $message = "❌ Something went wrong, please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register - EventSphere</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4e54c8, #8f94fb); 
    min-height: 100vh;
    display: flex;
    flex-direction: column; /* header, main, footer flow */
  }

  main {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 15px;
  }

  .card {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
  }

  /* ✅ Fixed header styling */
  .card .card-header {
    background: #4e54c8 !important;
    color: #fff !important;
    font-weight: 600;
    font-size: 1.25rem;
    text-align: center;
    border-bottom: none !important;
    padding: 15px;
  }

  .btn-primary {
    background: #4e54c8;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    transition: 0.3s;
  }
  .btn-primary:hover {
    background: #3c3fa0;
    transform: translateY(-2px);
  }

  .form-control, .form-select {
    border-radius: 10px;
    padding: 12px;
  }

  .card-footer {
    background: #f8f9fa;
    font-size: 0.9rem;
  }
  a {
    color: #4e54c8;
    font-weight: 500;
  }
  a:hover {
    text-decoration: underline;
  }
</style>

</head>
<body>
  <?php include('header.php'); ?>

  <main>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
          <div class="card">
            <div class="card-header text-center">Create Account</div>
            <div class="card-body p-4">
              <?php if (!empty($message)): ?>
                <div class="alert alert-warning text-center"><?php echo $message; ?></div>
              <?php endif; ?>

              <form method="POST">
                <div class="mb-3">
                  <label class="form-label">Full Name</label>
                  <input type="text" name="full_name" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email</label>
                  <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Mobile</label>
                  <input type="text" name="mobile" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Department</label>
                  <input type="text" name="department" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Enrollment No</label>
                  <input type="text" name="enrollment_no" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Role</label>
                  <select name="role" class="form-select">
                    <option value="student" selected>Student</option>
                    <option value="organizer">Organizer</option>
                  </select>
                </div>
                <button type="submit" name="register" class="btn btn-primary w-100">Register</button>
              </form>
            </div>
            <div class="card-footer text-center">
              Already registered? <a href="login.php">Login</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <?php include('footer.php'); ?>
</body>
</html>
