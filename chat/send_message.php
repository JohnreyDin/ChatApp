<?php
/**
 * Send Message Handler
 * This file processes new chat messages
 * It validates the message and saves it to the database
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
    $message = isset($_POST['message']) ? sanitizeInput($_POST['message']) : '';

    // Validate required fields
    if (empty($username) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Username and message are required']);
        exit;
    }

    // Validate message length (1-500 characters)
    if (strlen($message) > 500) {
        echo json_encode(['success' => false, 'message' => 'Message too long (max 500 characters)']);
        exit;
    }

    if (strlen($message) < 1) {
        echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
        exit;
    }

    // Verify that the username exists in the users table
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Invalid user']);
        exit;
    }

    // Insert the message into the database
    $stmt = $pdo->prepare("INSERT INTO messages (user_id, username, message, created_at) VALUES (?, ?, ?, NOW())");
    $result = $stmt->execute([$user['id'], $username, $message]);

    if ($result) {
        // Message sent successfully
        echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
    } else {
        // Failed to send message
        echo json_encode(['success' => false, 'message' => 'Failed to send message']);
    }

} catch (PDOException $e) {
    // Database error occurred
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    // General error occurred
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>