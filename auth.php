<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only declare getCurrentUser here
function getCurrentUser() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['user_id'])) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? 'User',
            'email' => $_SESSION['email'] ?? ''
        ];
    }
    return null;
}

// Don't redeclare isLoggedIn() - it's already in db.php
// Just use the one from db.php when needed
?>