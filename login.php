<?php
session_start();
include "conn.php"; 

$message = "";

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role']    = $user['role']; 

        if ($user['role'] === "student") {
            header("Location: index.php");
        } elseif ($user['role'] === "organizer") {
            header("Location: organizer/index.php");
        } elseif ($user['role'] === "admin") {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $message = "❌ Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login - EventSphere</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
 <style>
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4e54c8, #8f94fb); 
    min-height: 100vh;
    margin: 0;
    display: flex;
    flex-direction: column;
  }
  main {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding-top: 40px;   /* header se gap */
    padding-bottom: 40px;/* footer se gap */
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
  .form-control {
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
      <div class="col-md-5">
        <div class="card">
          <div class="card-header text-center">Login</div>
          <div class="card-body p-4">
            <?php if (!empty($message)): ?>
              <div class="alert alert-danger text-center"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registered'): ?>
              <div class="alert alert-success text-center">✅ Registration successful! Please login.</div>
            <?php endif; ?>

            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" required placeholder="Enter your email">
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter your password">
              </div>
              <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
            </form>

            <div class="mt-3 text-center">
              <a href="forgot_password.php">Forgot Password?</a>
            </div>
          </div>
          <div class="card-footer text-center">
            Don’t have an account? <a href="registration.php">Register</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php
include('footer.php');
?>
</body>
</html>
