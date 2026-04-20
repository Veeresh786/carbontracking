<?php include 'db.php'; requireLogin(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Log Data | Carbon Tracker</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/forms.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-container">
      <div class="logo"><i class="fas fa-leaf"></i> Carbon<span>Tracker</span></div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="data-entry.php" class="active">Log Data</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="goals.php">Goals</a></li>
        <li><a href="about.php">About</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
      <div class="mobile-menu" id="mobileMenu"><i class="fas fa-bars"></i></div>
    </div>
  </nav>
  <div class="form-container">
    <h2 class="form-title"><i class="fas fa-pen-alt"></i> Record your activity</h2>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $category = $_POST['category'];
        $amount = floatval($_POST['amount']);
        $date = $_POST['date'];
        $notes = $_POST['notes'] ?? '';
        if (addEmission($conn, $_SESSION['user_id'], $category, $amount, $date, $notes)) {
            echo '<div style="background:#d1fae5; padding:1rem; border-radius:0.75rem; margin-bottom:1rem; color:#065f46;">✅ Emission saved successfully!</div>';
        } else {
            echo '<div style="background:#fee2e2; padding:1rem; border-radius:0.75rem; margin-bottom:1rem; color:#991b1b;">❌ Error saving emission.</div>';
        }
    }
    ?>
    <form method="POST">
      <div class="form-group"><label><i class="fas fa-tag"></i> Category *</label><select name="category" required><option value="electricity">⚡ Electricity (kWh)</option><option value="transport_car">🚗 Car travel (km)</option><option value="flight">✈️ Flight (km)</option><option value="diet">🍽️ Meal (heavy meat)</option><option value="waste">🗑️ Waste (kg)</option></select></div>
      <div class="form-group"><label><i class="fas fa-ruler"></i> Amount *</label><input type="number" step="any" name="amount" placeholder="e.g., 120" required></div>
      <div class="form-group"><label><i class="fas fa-calendar-alt"></i> Date *</label><input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required></div>
      <div class="form-group"><label><i class="fas fa-sticky-note"></i> Notes</label><textarea name="notes" rows="2"></textarea></div>
      <button type="submit" class="btn-submit"><i class="fas fa-cloud-upload-alt"></i> Save entry</button>
    </form>
  </div>
  <div style="max-width:680px; margin:1rem auto 3rem; padding:0 1rem;">
    <div class="card" style="padding:1rem;"><h3><i class="fas fa-history"></i> Recent logs</h3>
    <?php
    $recent = getUserEmissions($conn, $_SESSION['user_id'], 5);
    if ($recent->num_rows > 0) {
        echo '<div style="max-height:200px; overflow-y:auto;">';
        while($row = $recent->fetch_assoc()) {
            echo '<div style="border-bottom:1px solid #e2e8f0; padding:8px 0; display:flex; justify-content:space-between;"><span><strong>' . $row['entry_date'] . '</strong> - ' . $row['category'] . ': ' . $row['amount'] . ' units</span><span style="color:#2b9348;">' . $row['co2e'] . ' kg</span></div>';
        }
        echo '</div>';
    } else {
        echo '<p>No entries yet. Start logging above!</p>';
    }
    ?>
    </div>
  </div>
  <footer><div class="footer-content"><p>🌱 Keep logging — small steps add up</p></div></footer>
  <script src="js/app.js"></script>
</body>
</html>