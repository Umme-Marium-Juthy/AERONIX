<?php
session_start();
require_once '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Check CSRF Token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Security Alert: Invalid Request Source.");
    }

    // 2. Robot Check
    if (!isset($_POST['robot_check'])) {
        die("Please verify that you are not a robot.");
    }

    // 3. Data Cleaning (XSS & SQL Injection Prevention)
    $name    = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email   = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone   = htmlspecialchars(strip_tags(trim($_POST['phone'])));
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    // 4. Validation
    if (empty($name) || empty($email) || empty($message)) {
        die("Missing required fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    try {
        // 5. Database Insertion using Prepared Statements
        $sql = "INSERT INTO contact_messages (name, email, phone, message) VALUES (:name, :email, :phone, :message)";
        $stmt = $conn->prepare($sql);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':message', $message);
        
        if ($stmt->execute()) {
            
            unset($_SESSION['csrf_token']);
            echo "<script>alert('Message Sent Successfully!'); window.location.href='../contact.php';</script>";
        }

    } catch (PDOException $e) {
        error_log($e->getMessage()); 
        die("System Error: We could not process your request at this time.");
    }
} else {
    header("Location: ../index.php");
    exit;
}
?>