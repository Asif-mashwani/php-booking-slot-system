<?php
include 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  $email = trim($_POST['email']);
  $password = trim($_POST['password']);

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 1) {

    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {

      $_SESSION['user_id'] = $user['id'];
      $_SESSION['role'] = $user['role'];

      header("Location: admin_appointments.php");
      exit;

    } else {
      $error = "Invalid password";
    }

  } else {
    $error = "User not found";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background:linear-gradient(135deg,#0d1b2a,#1b263b);
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:Inter,sans-serif;
}
.login-card{
    background:#fff;
    padding:35px;
    border-radius:16px;
    width:100%;
    max-width:420px;
    box-shadow:0 30px 60px rgba(0,0,0,.3);
}
</style>
</head>

<body>

<div class="login-card">
    <h4 class="fw-bold mb-2 text-center">Admin Login</h4>
    <p class="text-muted text-center mb-4">Clinic Appointment System</p>

    <?php if($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
        <button class="btn btn-dark w-100">Login</button>
    </form>
</div>

</body>
</html>
