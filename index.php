<?php
require_once 'db.php';
require_once 'auth.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = getCurrentUser();

// Total carbon footprint
$stmt = $conn->prepare("SELECT SUM(co2e) as total FROM emissions WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$totalFootprint = $result->fetch_assoc()['total'] ?? 0;

// Recent activities
$stmt = $conn->prepare("SELECT * FROM emissions WHERE user_id = ? ORDER BY entry_date DESC LIMIT 5");
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentActivities = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// User goal
$stmt = $conn->prepare("SELECT carbon_goal FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$activeGoal = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CarbonTracker - Dashboard</title>

<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

body {
  font-family: 'Inter', sans-serif;
  background: #f9fafb;
  color: #1e293b;
}

.navbar {
  background: #fff;
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  border-bottom: 1px solid #e2e8f0;
}

.logo {
  font-size: 1.6rem;
  font-weight: bold;
  color: #2b9348;
}

.nav-links {
  display: flex;
  gap: 2rem;
  list-style: none;
}

.nav-links a {
  text-decoration: none;
  color: #334155;
}

.nav-links a:hover {
  color: #2b9348;
}

.btn {
  padding: 0.5rem 1.2rem;
  border-radius: 30px;
  color: white;
  background: #2b9348;
  text-decoration: none;
}

.logout-btn { background: #ef4444; }

.container {
  max-width: 1200px;
  margin: 2rem auto;
  padding: 0 2rem;
}

.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
}

.card {
  background: #fff;
  padding: 1.5rem;
  border-radius: 1rem;
  box-shadow: 0 8px 15px rgba(0,0,0,0.05);
}

.card h3 {
  color: #2b9348;
  margin-bottom: 1rem;
}

.carbon-value {
  font-size: 2rem;
  font-weight: bold;
  color: #16a34a;
}

.progress-bar {
  background: #e2e8f0;
  border-radius: 10px;
  overflow: hidden;
  margin-top: 1rem;
}

.progress-fill {
  background: #2b9348;
  height: 25px;
  color: white;
  text-align: center;
  line-height: 25px;
  font-size: 0.85rem;
}

.activity-list { list-style: none; }

.activity-item {
  padding: 0.8rem 0;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
}

.activity-date {
  font-size: 0.85rem;
  color: #64748b;
}
</style>
</head>

<body>

<nav class="navbar">
    <div class="logo">🌍 CarbonTracker</div>
    <ul class="nav-links">
        <li><a href="index.php">Dashboard</a></li>
        <li><a href="log_data.php">Log Data</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="goals.php">Goals</a></li>
        <li><a href="about.php">About</a></li>
    </ul>
    <a href="logout.php" class="btn logout-btn">Logout</a>
</nav>

<div class="container">
    <h1 style="margin-bottom:2rem;">
        Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋
    </h1>

    <div class="dashboard-grid">

        <!-- Total Carbon -->
        <div class="card">
            <h3>📊 Total Carbon Footprint</h3>
            <div class="carbon-value">
                <?php echo number_format($totalFootprint, 2); ?> kg CO₂
            </div>
        </div>

        <!-- Goal -->
        <?php if ($activeGoal): ?>
        <?php 
        $goalAmount = $activeGoal['carbon_goal'] ?? 0;

        if ($goalAmount > 0) {
            $progress = min(100, ($totalFootprint / $goalAmount) * 100);
        } else {
            $progress = 0;
        }
        ?>
        <div class="card">
            <h3>🎯 Active Goal</h3>
            <div class="carbon-value">
                <?php echo number_format($goalAmount, 2); ?> kg CO₂
            </div>

            <div class="progress-bar">
                <div class="progress-fill" style="width: <?php echo $progress; ?>%">
                    <?php echo round($progress, 1); ?>%
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- Activities -->
    <div class="card" style="margin-top:2rem;">
        <h3>📝 Recent Activities</h3>

        <?php if (empty($recentActivities)): ?>
            <p>No activities yet. <a href="log_data.php">Start tracking!</a></p>
        <?php else: ?>
            <ul class="activity-list">
                <?php foreach ($recentActivities as $activity): ?>
                <li class="activity-item">
                    <div>
                        <strong>
                            <?php 
                            echo ucfirst($activity['category'] ?? $activity['type'] ?? 'Activity'); 
                            ?>
                        </strong>
                        <div class="activity-date">
                            <?php echo date('M d, Y', strtotime($activity['entry_date'])); ?>
                        </div>
                    </div>
                    <div>
                        <?php echo number_format($activity['co2e'], 2); ?> kg CO₂
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

</div>

</body>
</html>