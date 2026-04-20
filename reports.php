<?php include 'db.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reports | Carbon Tracker</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
  <nav class="navbar"><div class="nav-container"><div class="logo"><i class="fas fa-leaf"></i> Carbon<span>Tracker</span></div><ul class="nav-links"><li><a href="index.php">Home</a></li><li><a href="dashboard.php">Dashboard</a></li><li><a href="data-entry.php">Log Data</a></li><li><a href="reports.php" class="active">Reports</a></li><li><a href="goals.php">Goals</a></li><li><a href="about.php">About</a></li><li><a href="logout.php">Logout</a></li></ul><div class="mobile-menu"><i class="fas fa-bars"></i></div></div></nav>
  <div style="max-width:1280px; margin:2rem auto; padding:0 2rem;">
    <h1>Emissions Report</h1>
    <?php
    $user_id = $_SESSION['user_id'];
    $total = getTotalFootprint($conn, $user_id);
    $entries_result = getUserEmissions($conn, $user_id);
    $entry_count = $entries_result->num_rows;
    ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.5rem; margin:2rem 0;">
      <div class="card"><h3>Total CO₂e</h3><div style="font-size:2rem;"><?php echo number_format($total, 1); ?> kg</div></div>
      <div class="card"><h3>Total Records</h3><div style="font-size:2rem;"><?php echo $entry_count; ?></div></div>
    </div>
    <div class="chart-container"><h3>Monthly Trend</h3><canvas id="monthlyChart" height="200"></canvas></div>
    <div class="chart-container"><h3>Category Breakdown</h3><canvas id="categoryChart" height="200"></canvas></div>
    <div class="chart-container" style="overflow-x:auto;"><h3>All Records</h3>
      <table style="width:100%; border-collapse:collapse;">
        <thead><tr style="background:#f1f5f9;"><th>Date</th><th>Category</th><th>Amount</th><th>CO₂e (kg)</th><th>Notes</th></tr></thead>
        <tbody><?php while($row = $entries_result->fetch_assoc()): ?><tr><td><?php echo $row['entry_date']; ?></td><td><?php echo $row['category']; ?></td><td><?php echo $row['amount']; ?></td><td><?php echo $row['co2e']; ?></td><td><?php echo htmlspecialchars($row['notes'] ?? '-'); ?></td></tr><?php endwhile; ?></tbody>
      </table>
    </div>
  </div>
  <script>
    const monthlyData = <?php $monthly = getMonthlyData($conn, $user_id); $months=[]; $vals=[]; while($row=$monthly->fetch_assoc()) { array_unshift($months,$row['month']); array_unshift($vals,$row['total']); } echo json_encode(['months'=>$months,'values'=>$vals]); ?>;
    const catData = <?php $cat = getCategoryBreakdown($conn, $user_id); $labels=[]; $values=[]; while($row=$cat->fetch_assoc()) { $labels[]=$row['category']; $values[]=$row['total']; } echo json_encode(['labels'=>$labels,'values'=>$values]); ?>;
    new Chart(document.getElementById('monthlyChart'), { type:'bar', data:{ labels:monthlyData.months, datasets:[{ label:'CO₂e (kg)', data:monthlyData.values, backgroundColor:'#2b9348' }] } });
    if(catData.labels.length) new Chart(document.getElementById('categoryChart'), { type:'pie', data:{ labels:catData.labels, datasets:[{ data:catData.values, backgroundColor:['#2b9348','#f59e0b','#3b82f6','#ef4444','#8b5cf6'] }] } });
  </script>
</body>
</html>