<?php
/**
 * User Login Handler
 * This file processes user login requests
 * It validates credentials and authenticates users
 */

// Include database configuration
require_once 'config.php';

// Set content type to JSON for API responses
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get and sanitize input data
    $username = isset($_POST['username']) ? sanitizeInput($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Validate required fields
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        exit;
    }

    // Find user in database by username
    $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Check if user exists and password is correct
    if ($user && verifyPassword($password, $user['password'])) {
        // Login successful
        // You can start a session here if needed for more advanced authentication
        // session_start();
        // $_SESSION['user_id'] = $user['id'];
        // $_SESSION['username'] = $user['username'];
        
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful',
            'user_id' => $user['id'],
            'username' => $user['username']
        ]);
    } else {
        // Login failed - invalid credentials
        echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
    }

} catch (PDOException $e) {
    // Database error occurred
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    // General error occurred
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>