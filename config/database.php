<?php
/**
 * Database Configuration
 * PageTurner Bookstore
 * 
 * This file contains database connection settings and the PDO connection function.
 * Update these values to match your MySQL server configuration.
 */

// Database connection parameters
define('DB_HOST', 'localhost');      // Database server hostname
define('DB_NAME', 'redacted');   // Database name
define('DB_USER', 'redacted');           // Database username
define('DB_PASS', 'redacted');               // Database password
define('DB_CHARSET', 'utf8mb4');     // Character set

/**
 * Get PDO database connection
 * 
 * Creates and returns a PDO connection to the MySQL database.
 * PDO provides a secure way to interact with the database using prepared statements.
 * 
 * @return PDO|null Returns PDO connection object or null on failure
 */
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        
        // Set PDO error mode to exception for better error handling
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Set default fetch mode to associative array
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
        // Disable emulated prepared statements for real prepared statements
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        
        return $pdo;
    } catch (PDOException $e) {
        // Log error and return null instead of exposing details
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}
?>