<?php
/**
 * AERONIX Project - Database Configuration
 * Connection Method: PDO (Modern & Secure)
 */

// 1. Database parameters
$host     = 'localhost';
$db_name  = 'aeronix_db'; // Your database name
$username = 'root';       // XAMPP default user
$password = '';           // XAMPP default password (usually empty)

try {
    // 2. Data Source Name (DSN) creation and charset setting (required for Bangla)
    $dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";
    
    // 3. PDO options setup (error handling and data fetching mode)
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Throw exceptions on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch data as associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                 // For security, use actual prepared statements
    ];

    // 4. Establishing the database connection
    $conn = new PDO($dsn, $username, $password, $options);

    /** * For development purposes, uncomment the following line to check the connection
     * echo "Database Connected Successfully!"; 
     */

} catch (PDOException $e) {
    // 5. If the connection fails, display an error message
    // For security on a live server, it's better to show a custom message instead of the actual error
    die("Database connection failed: " . $e->getMessage());
}
?>