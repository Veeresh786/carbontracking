<?php include 'db.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Carbon Tracker</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/dashboard.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
  <nav class="navbar">
    <div class="nav-container">
      <div class="logo"><i class="fas fa-leaf"></i> Carbon<span>Tracker</span></div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="dashboard.php" class="active">Dashboard</a></li>
        <li><a href="data-entry.php">Log Data</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="goals.php">Goals</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
      </ul>
      <div class="mobile-menu" id="mobileMenu"><i class="fas fa-bars"></i></div>
    </div>
  </nav>
  <div class="dashboard-header"><h1>Your Carbon Dashboard</h1><p>Track your progress and stay climate conscious.</p></div>
  <div style="max-width:1280px; margin:0 auto; padding:0 2rem">
    <?php
    $user_id = $_SESSION['user_id'];
    $total = getTotalFootprint($conn, $user_id);
    $weekly = getWeeklyTotal($conn, $user_id);
    $emissions_result = getUserEmissions($conn, $user_id);
    $entry_count = $emissions_result->num_rows;
    $avg_per_entry = $entry_count > 0 ? round($total / $entry_count, 1) : 0;
    ?>
    <div class="summary-cards">
      <div class="card"><h3>Total footprint</h3><div class="value"><?php echo number_format($total, 1); ?> <span class="unit">kg CO₂e</span></div></div>
      <div class="card"><h3>Past 7 days</h3><div class="value"><?php echo number_format($weekly, 1); ?> <span class="unit">kg</span></div></div>
      <div class="card"><h3>Average per entry</h3><div class="value"><?php echo $avg_per_entry; ?> <span class="unit">kg</span></div></div>
      <div class="card"><h3>Total entries</h3><div class="value"><?php echo $entry_count; ?></div></div>
    </div>
    <div class="quick-actions"><a href="data-entry.php" class="btn-icon"><i class="fas fa-plus-circle"></i> Add new emission</a><a href="reports.php" class="btn-icon"><i class="fas fa-chart-simple"></i> View detailed report</a></div>
    <div class="chart-container"><h3><i class="fas fa-chart-line"></i> Monthly emissions trend</h3><canvas id="emissionsChart" width="400" height="200"></canvas></div>
    <div class="chart-container"><h3><i class="fas fa-chart-pie"></i> Breakdown by category</h3><canvas id="categoryPieChart" width="400" height="200"></canvas></div>
    <div class="card" id="goalProgressCard" style="margin: 1.5rem 0;">
      <h3><i class="fas fa-flag-checkered"></i> Monthly goal progress</h3>
      <?php
      $user_data = getUserData($conn, $user_id);
      $goal = $user_data['carbon_goal'];
      if ($goal) {
          $current_month = date('Y-m');
          $stmt = $conn->prepare("SELECT SUM(co2e) as current FROM emissions WHERE user_id = ? AND DATE_FORMAT(entry_date, '%Y-%m') = ?");
          $stmt->bind_param("is", $user_id, $current_month);
          $stmt->execute();
          $current_result = $stmt->get_result();
          $current_row = $current_result->fetch_assoc();
          $current_total = $current_row['current'] ?? 0;
          $percent = min(100, ($current_total / $goal) * 100);
          $is_over = $current_total > $goal;
          echo '<p>Target: <strong>' . number_format($goal, 1) . ' kg</strong> | Current: <strong>' . number_format($current_total, 1) . ' kg</strong></p>';
          echo '<div style="background:#e2e8f0; border-radius:20px; height:12px; overflow:hidden; margin:10px 0;"><div style="width:' . $percent . '%; background:' . ($is_over ? '#e53e3e' : '#2b9348') . '; height:100%;"></div></div>';
          echo '<p style="font-size:0.85rem;">' . ($is_over ? '⚠️ Exceeded target' : '✅ On track!') . '</p>';
      } else {
          echo '<p>No goal set. <a href="goals.php">Set a monthly target →</a></p>';
      }
      ?>
    </div>
  </div>
  <footer><div class="footer-content"><p>🌱 Carbon Tracker — Act for climate</p></div></footer>
  <script>
    const monthlyData = <?php
        $monthly_result = getMonthlyData($conn, $user_id);
        $months = []; $values = [];
        while($row = $monthly_result->fetch_assoc()) {
            array_unshift($months, $row['month']);
            array_unshift($values, $row['total']);
        }
        echo json_encode(['months' => $months, 'values' => $values]);
    ?>;
    const categoryData = <?php
        $cat_result = getCategoryBreakdown($conn, $user_id);
        $categories = []; $cat_values = [];
        $cat_labels = ['electricity'=>'⚡ Electricity', 'transport_car'=>'🚗 Car', 'flight'=>'✈️ Flight', 'diet'=>'🍽️ Diet', 'waste'=>'🗑️ Waste'];
        while($row = $cat_result->fetch_assoc()) {
            $categories[] = $cat_labels[$row['category']] ?? $row['category'];
            $cat_values[] = $row['total'];
        }
        echo json_encode(['labels' => $categories, 'values' => $cat_values]);
    ?>;
    new Chart(document.getElementById('emissionsChart'), { type: 'line', data: { labels: monthlyData.months, datasets: [{ label: 'CO₂ emissions (kg)', data: monthlyData.values, borderColor: '#2b9348', fill: true, tension: 0.3 }] } });
    if(categoryData.labels.length) new Chart(document.getElementById('categoryPieChart'), { type: 'doughnut', data: { labels: categoryData.labels, datasets: [{ data: categoryData.values, backgroundColor: ['#2b9348','#f59e0b','#3b82f6','#ef4444','#8b5cf6'] }] } });
  </script>
</body>
</html>