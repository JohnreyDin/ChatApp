<?php
/**
 * Get Messages Handler
 * This file retrieves chat messages from the database
 * It returns the latest messages in JSON format for the frontend
 */

// Include database configuration
require_once 'config.php';

// Set content type to JSON for API responses
header('Content-Type: application/json');

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    // Get the latest 50 messages ordered by creation time
    // You can modify the LIMIT to show more or fewer messages
    $stmt = $pdo->prepare("
        SELECT 
            m.id,
            m.username,
            m.message,
            m.created_at
        FROM messages m
        ORDER BY m.created_at ASC
        LIMIT 50
    ");
    
    $stmt->execute();
    $messages = $stmt->fetchAll();

    // Return messages in JSON format
    echo json_encode([
        'success' => true,
        'messages' => $messages,
        'count' => count($messages)
    ]);

} catch (PDOException $e) {
    // Database error occurred
    echo json_encode(['success' => false, 'message' => 'Database error occurred']);
} catch (Exception $e) {
    // General error occurred
    echo json_encode(['success' => false, 'message' => 'An error occurred while fetching messages']);
}
?>