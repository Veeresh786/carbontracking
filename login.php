<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | Carbon Tracker</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/forms.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <nav class="navbar"><div class="nav-container"><div class="logo"><i class="fas fa-leaf"></i> Carbon<span>Tracker</span></div><ul class="nav-links"><li><a href="index.php">Home</a></li><li><a href="dashboard.php">Dashboard</a></li><li><a href="data-entry.php">Log Data</a></li><li><a href="reports.php">Reports</a></li><li><a href="goals.php">Goals</a></li><li><a href="about.php">About</a></li><li><a href="login.php" class="active btn-outline-nav">Login</a></li></ul><div class="mobile-menu"><i class="fas fa-bars"></i></div></div></nav>
  <div style="max-width:480px; margin:3rem auto; background:white; border-radius:2rem; overflow:hidden; box-shadow:0 25px 50px -12px rgba(0,0,0,0.15);">
    <div style="background:linear-gradient(135deg,#2b9348,#1e6a3b); padding:2rem; text-align:center; color:white;"><i class="fas fa-leaf" style="font-size:3rem;"></i><h2>Welcome back</h2></div>
    <div style="padding:2rem;">
      <?php
      if ($_SERVER['REQUEST_METHOD'] === 'POST') {
          $username = $_POST['username'];
          $password = $_POST['password'];
          $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
          $stmt->bind_param("s", $username);
          $stmt->execute();
          $result = $stmt->get_result();
          if ($row = $result->fetch_assoc()) {
              if (password_verify($password, $row['password'])) {
                  $_SESSION['user_id'] = $row['id'];
                  $_SESSION['username'] = $row['username'];
                  $stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                  $stmt->bind_param("i", $row['id']);
                  $stmt->execute();
                  header('Location: dashboard.php');
                  exit();
              } else { echo '<div style="background:#fee2e2; padding:0.75rem; border-radius:0.75rem; margin-bottom:1rem; color:#991b1b;">Invalid password.</div>'; }
          } else { echo '<div style="background:#fee2e2; padding:0.75rem; border-radius:0.75rem; margin-bottom:1rem; color:#991b1b;">User not found.</div>'; }
      }
      ?>
      <form method="POST"><div class="form-group"><label>Username</label><input type="text" name="username" required></div><div class="form-group"><label>Password</label><input type="password" name="password" required></div><button type="submit" class="btn-submit">Login</button></form>
      <div style="text-align:center; margin-top:1rem;">Don't have an account? <a href="signup.php">Sign up</a></div>
    </div>
  </div>
  <footer><div class="footer-content"><p>🌱 Carbon Tracker</p></div></footer>
</body>
</html>