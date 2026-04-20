<?php include 'db.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Set Goals | Carbon Tracker</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/forms.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-container">
      <div class="logo"><i class="fas fa-leaf"></i> Carbon<span>Tracker</span></div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="data-entry.php">Log Data</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="goals.php" class="active">Goals</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
      <div class="mobile-menu" id="mobileMenu"><i class="fas fa-bars"></i></div>
    </div>
  </nav>
  <div class="form-container">
    <h2 class="form-title"><i class="fas fa-flag-checkered"></i> Carbon reduction goal</h2>
    <?php
    $user_data = getUserData($conn, $_SESSION['user_id']);
    $current_goal = $user_data['carbon_goal'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['goal'])) {
        $goal = floatval($_POST['goal']);
        if (updateGoal($conn, $_SESSION['user_id'], $goal)) {
            echo '<div style="background:#d1fae5; padding:0.75rem; border-radius:0.75rem; margin-bottom:1rem; color:#065f46;">✅ Goal saved successfully!</div>';
            $current_goal = $goal;
        }
    }
    ?>
    <div class="card" style="margin-bottom:2rem; text-align:center;">
      <h3>📊 Current monthly target</h3>
      <div style="font-size:2rem; font-weight:700; color:#2b9348;"><?php echo $current_goal ? number_format($current_goal, 1) . ' kg CO₂' : 'Not set'; ?></div>
    </div>
    <form method="POST">
      <div class="form-group"><label><i class="fas fa-chart-line"></i> Monthly CO₂ target (kg)</label><input type="number" step="5" name="goal" value="<?php echo $current_goal; ?>" placeholder="e.g., 80 kg" required></div>
      <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Save goal</button>
    </form>
    <div style="margin-top:2rem;"><h3><i class="fas fa-lightbulb"></i> Tips to reach your goal</h3>
      <ul style="margin-top:1rem;"><li>🚲 Replace short car trips with biking</li><li>💡 Switch to LED bulbs</li><li>🥗 Try plant-based meals</li><li>♻️ Reduce waste by recycling</li></ul>
    </div>
  </div>
  <?php
  $current_month = date('Y-m');
  $stmt = $conn->prepare("SELECT SUM(co2e) as current FROM emissions WHERE user_id = ? AND DATE_FORMAT(entry_date, '%Y-%m') = ?");
  $stmt->bind_param("is", $_SESSION['user_id'], $current_month);
  $stmt->execute();
  $current_total = $stmt->get_result()->fetch_assoc()['current'] ?? 0;
  ?>
  <div style="max-width:680px; margin:1rem auto 3rem; padding:0 1rem;">
    <div class="card"><h3>This month's progress</h3><p>Current emissions: <strong><?php echo number_format($current_total, 1); ?> kg</strong></p>
    <?php if($current_goal): $percent = min(100, ($current_total / $current_goal) * 100); ?>
      <div style="background:#e2e8f0; border-radius:20px; height:10px; overflow:hidden;"><div style="width:<?php echo $percent; ?>%; background:<?php echo $current_total > $current_goal ? '#e53e3e' : '#2b9348'; ?>; height:100%;"></div></div>
    <?php endif; ?>
    </div>
  </div>
  <footer><div class="footer-content"><p>🌱 Small goals lead to big changes</p></div></footer>
</body>
</html>