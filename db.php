<?php
// db.php - Database configuration for Carbon Tracker
// This file contains all database connection logic and helper functions

session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'carbon_tracker');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Create tables if they don't exist
function createTables($conn) {
    // Users table
    $sql_users = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100),
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL,
        carbon_goal DECIMAL(10,2) DEFAULT NULL
    )";
    
    // Emissions table
    $sql_emissions = "CREATE TABLE IF NOT EXISTS emissions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        category VARCHAR(50) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        co2e DECIMAL(10,2) NOT NULL,
        entry_date DATE NOT NULL,
        notes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $conn->query($sql_users);
    $conn->query($sql_emissions);
}

// Call table creation
createTables($conn);

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

// Helper function to get user data
function getUserData($conn, $user_id) {
    $stmt = $conn->prepare("SELECT id, username, email, carbon_goal FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Helper function to get user emissions
function getUserEmissions($conn, $user_id, $limit = null) {
    $sql = "SELECT * FROM emissions WHERE user_id = ? ORDER BY entry_date DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Helper function to calculate CO2 based on category
function calculateCO2($category, $amount) {
    $factors = [
        'electricity' => 0.233,
        'transport_car' => 0.192,
        'flight' => 0.115,
        'diet' => 0.85,
        'waste' => 0.45
    ];
    $factor = $factors[$category] ?? 0.2;
    return round($amount * $factor, 2);
}

// Helper function to add emission
function addEmission($conn, $user_id, $category, $amount, $date, $notes) {
    $co2e = calculateCO2($category, $amount);
    $stmt = $conn->prepare("INSERT INTO emissions (user_id, category, amount, co2e, entry_date, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdsss", $user_id, $category, $amount, $co2e, $date, $notes);
    return $stmt->execute();
}

// Helper function to get total footprint
function getTotalFootprint($conn, $user_id) {
    $stmt = $conn->prepare("SELECT SUM(co2e) as total FROM emissions WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

// Helper function to get weekly total
function getWeeklyTotal($conn, $user_id) {
    $stmt = $conn->prepare("SELECT SUM(co2e) as total FROM emissions WHERE user_id = ? AND entry_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['total'] ?? 0;
}

// Helper function to get monthly data
function getMonthlyData($conn, $user_id) {
    $stmt = $conn->prepare("SELECT DATE_FORMAT(entry_date, '%Y-%m') as month, SUM(co2e) as total FROM emissions WHERE user_id = ? GROUP BY DATE_FORMAT(entry_date, '%Y-%m') ORDER BY month DESC LIMIT 6");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Helper function to get category breakdown
function getCategoryBreakdown($conn, $user_id) {
    $stmt = $conn->prepare("SELECT category, SUM(co2e) as total FROM emissions WHERE user_id = ? GROUP BY category");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Helper function to update user goal
function updateGoal($conn, $user_id, $goal) {
    $stmt = $conn->prepare("UPDATE users SET carbon_goal = ? WHERE id = ?");
    $stmt->bind_param("di", $goal, $user_id);
    return $stmt->execute();
}
?>