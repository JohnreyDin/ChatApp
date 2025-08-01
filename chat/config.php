<?php
/**
 * Database configuration file
 * This file contains all database connection settings
 * Update these values according to your MySQL/phpMyAdmin setup
 */

// Database connection parameters
$host = 'localhost';        // Database host (usually localhost for local development)
$dbname = 'chat_app';      // Name of your database
$username = 'root';        // MySQL username (default is 'root' for XAMPP/WAMP)
$password = '';            // MySQL password (default is empty for XAMPP/WAMP)

try {
    // Create PDO connection with error handling
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set PDO attributes for better error handling and security
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    
} catch(PDOException $e) {
    // If connection fails, stop execution and show error
    die("Database connection failed: " . $e->getMessage());
}

/**
 * Function to sanitize input data
 * Removes whitespace and prevents basic XSS attacks
 */
function sanitizeInput($data) {
    $data = trim($data);                    // Remove whitespace
    $data = stripslashes($data);            // Remove backslashes
    $data = htmlspecialchars($data);        // Convert special characters to HTML entities
    return $data;
}

/**
 * Function to validate email format
 * Returns true if email is valid, false otherwise
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Function to hash passwords securely
 * Uses PHP's built-in password_hash function with bcrypt
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Function to verify password against hash
 * Returns true if password matches hash, false otherwise
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>