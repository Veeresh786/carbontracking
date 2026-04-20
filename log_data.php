<?php
require_once 'db.php';
require_once 'auth.php';
requireLogin();

$userId = getCurrentUser();
$message = '';

// Fetch user's recent activities
$stmt = $pdo->prepare("SELECT * FROM carbon_activities WHERE user_id = ? ORDER BY activity_date DESC LIMIT 5");
$stmt->execute([$userId]);
$recentActivities = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $activity_type = $_POST['activity_type'];
    $description = trim($_POST['description']);
    $carbon_footprint = floatval($_POST['carbon_footprint']);
    $activity_date = $_POST['activity_date'];
    
    // Validate inputs
    if (empty($description)) {
        $message = '<div class="error">❌ Description is required.</div>';
    } elseif ($carbon_footprint <= 0) {
        $message = '<div class="error">❌ Carbon footprint must be greater than 0.</div>';
    } elseif (empty($activity_date)) {
        $message = '<div class="error">❌ Activity date is required.</div>';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO carbon_activities (user_id, activity_type, description, carbon_footprint, activity_date, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
            if ($stmt->execute([$userId, $activity_type, $description, $carbon_footprint, $activity_date])) {
                $message = '<div class="success">✅ Activity logged successfully!</div>';
                // Clear form data by redirecting to prevent resubmission
                echo '<script>setTimeout(function(){ window.location.href = "data-entry.php?success=1"; }, 1500);</script>';
            } else {
                $message = '<div class="error">❌ Error logging activity. Please try again.</div>';
            }
        } catch (PDOException $e) {
            $message = '<div class="error">❌ Database error: ' . $e->getMessage() . '</div>';
        }
    }
}

if (isset($_GET['success'])) {
    $message = '<div class="success">✅ Activity logged successfully!</div>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log Data - CarbonTracker</title>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Inter', sans-serif;
  background: #f9fafb;
  color: #1e293b;
}

/* Navbar */
.navbar {
  background: #ffffff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.03);
  padding: 1rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid #e2e8f0;
  flex-wrap: wrap;
  gap: 1rem;
}

.logo {
  font-size: 1.6rem;
  font-weight: 700;
  color: #2b9348;
}

.logo i {
  margin-right: 0.5rem;
}

.nav-links {
  display: flex;
  gap: 2rem;
  list-style: none;
  flex-wrap: wrap;
}

.nav-links a {
  text-decoration: none;
  font-weight: 500;
  color: #334155;
  transition: color 0.2s;
}

.nav-links a:hover {
  color: #2b9348;
}

.btn {
  padding: 0.5rem 1.2rem;
  border-radius: 40px;
  background: #2b9348;
  color: white;
  text-decoration: none;
  transition: background 0.2s;
}

.btn:hover {
  background: #1f6e38;
}

.btn-outline {
  background: transparent;
  border: 1px solid #2b9348;
  color: #2b9348;
}

.btn-outline:hover {
  background: #2b9348;
  color: white;
}

/* Container */
.container {
  max-width: 1200px;
  margin: 2.5rem auto;
  padding: 0 1.5rem;
}

/* Grid Layout */
.grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 2rem;
}

/* Card */
.card {
  background: #ffffff;
  border-radius: 1.5rem;
  padding: 2rem;
  box-shadow: 0 15px 30px rgba(0,0,0,0.05);
}

.card h2 {
  color: #2b9348;
  margin-bottom: 1.5rem;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

/* Form */
.form-group {
  margin-bottom: 1.2rem;
}

label {
  display: block;
  margin-bottom: 0.4rem;
  font-weight: 500;
  color: #334155;
}

input, select, textarea {
  width: 100%;
  padding: 0.75rem;
  border-radius: 0.5rem;
  border: 1px solid #cbd5e1;
  font-size: 0.95rem;
  transition: all 0.2s;
  font-family: inherit;
}

input:focus, select:focus, textarea:focus {
  outline: none;
  border-color: #2b9348;
  box-shadow: 0 0 0 3px rgba(43, 147, 72, 0.1);
}

textarea {
  resize: vertical;
  min-height: 80px;
}

/* Button */
button {
  width: 100%;
  padding: 0.8rem;
  background: #2b9348;
  color: white;
  border: none;
  border-radius: 40px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  margin-top: 1rem;
}

button:hover {
  background: #1f6e38;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(43, 147, 72, 0.3);
}

button:active {
  transform: translateY(0);
}

/* Messages */
.success {
  background: #d1fae5;
  color: #065f46;
  padding: 0.75rem;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  border-left: 4px solid #10b981;
}

.error {
  background: #fee2e2;
  color: #991b1b;
  padding: 0.75rem;
  border-radius: 0.5rem;
  margin-bottom: 1rem;
  border-left: 4px solid #ef4444;
}

/* Recent Activities Table */
.activities-list {
  max-height: 500px;
  overflow-y: auto;
}

.activity-item {
  padding: 1rem;
  border-bottom: 1px solid #e2e8f0;
  transition: background 0.2s;
}

.activity-item:hover {
  background: #f9fafb;
}

.activity-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 0.5rem;
}

.activity-type {
  font-weight: 600;
  color: #2b9348;
  text-transform: capitalize;
}

.activity-date {
  font-size: 0.85rem;
  color: #64748b;
}

.activity-description {
  color: #475569;
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
}

.activity-footprint {
  font-weight: 600;
  color: #dc2626;
  font-size: 0.9rem;
}

.empty-state {
  text-align: center;
  padding: 3rem;
  color: #94a3b8;
}

.empty-state i {
  font-size: 3rem;
  margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
  .grid-2 {
    grid-template-columns: 1fr;
  }
  
  .navbar {
    flex-direction: column;
    text-align: center;
  }
  
  .nav-links {
    justify-content: center;
  }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="logo">
        <i class="fas fa-leaf"></i> Carbon<span style="color:#1e6a3b;">Tracker</span>
    </div>
    <ul class="nav-links">
        <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
        <li><a href="data-entry.php" class="active"><i class="fas fa-plus-circle"></i> Log Data</a></li>
        <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
        <li><a href="goals.php"><i class="fas fa-bullseye"></i> Goals</a></li>
        <li><a href="about.php"><i class="fas fa-info-circle"></i> About</a></li>
    </ul>
    <a href="logout.php" class="btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
</nav>

<div class="container">
    <div class="grid-2">
        <!-- Log Activity Form -->
        <div class="card">
            <h2><i class="fas fa-pen-alt"></i> Log Carbon Activity</h2>
            
            <?php echo $message; ?>
            
            <form method="POST" id="activityForm">
                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Activity Type</label>
                    <select name="activity_type" required>
                        <option value="">Select activity type</option>
                        <option value="transportation">🚗 Transportation</option>
                        <option value="energy">💡 Energy Usage</option>
                        <option value="diet">🍽️ Diet</option>
                        <option value="shopping">🛍️ Shopping</option>
                        <option value="waste">🗑️ Waste</option>
                        <option value="water">💧 Water Usage</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-align-left"></i> Description</label>
                    <textarea name="description" rows="3" placeholder="e.g., Drove 10 km to work, Used washing machine, etc." required></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-cloud"></i> Carbon Footprint (kg CO₂)</label>
                    <input type="number" step="0.01" name="carbon_footprint" placeholder="e.g., 2.5" required>
                    <small style="color:#64748b;">Enter the estimated CO2 emissions for this activity</small>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-calendar"></i> Activity Date</label>
                    <input type="date" name="activity_date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <button type="submit"><i class="fas fa-save"></i> Log Activity</button>
            </form>
        </div>

        <!-- Recent Activities -->
        <div class="card">
            <h2><i class="fas fa-history"></i> Recent Activities</h2>
            <div class="activities-list">
                <?php if (count($recentActivities) > 0): ?>
                    <?php foreach ($recentActivities as $activity): ?>
                        <div class="activity-item">
                            <div class="activity-header">
                                <span class="activity-type">
                                    <i class="fas <?php echo getActivityIcon($activity['activity_type']); ?>"></i>
                                    <?php echo ucfirst($activity['activity_type']); ?>
                                </span>
                                <span class="activity-date">
                                    <i class="fas fa-calendar-alt"></i> 
                                    <?php echo date('M d, Y', strtotime($activity['activity_date'])); ?>
                                </span>
                            </div>
                            <div class="activity-description">
                                <?php echo htmlspecialchars($activity['description']); ?>
                            </div>
                            <div class="activity-footprint">
                                🌫️ <?php echo number_format($activity['carbon_footprint'], 2); ?> kg CO₂
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <p>No activities logged yet.</p>
                        <p style="font-size: 0.9rem; margin-top: 0.5rem;">Start by logging your first activity above!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-hide messages after 3 seconds
setTimeout(function() {
    const messages = document.querySelectorAll('.success, .error');
    messages.forEach(function(message) {
        message.style.display = 'none';
    });
}, 3000);
</script>

</body>
</html>

<?php
function getActivityIcon($type) {
    $icons = [
        'transportation' => 'fa-car',
        'energy' => 'fa-bolt',
        'diet' => 'fa-utensils',
        'shopping' => 'fa-shopping-bag',
        'waste' => 'fa-trash',
        'water' => 'fa-tint'
    ];
    return $icons[$type] ?? 'fa-leaf';
}
?>