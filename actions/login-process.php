<?php
session_start();
require_once '../includes/db.php';
require __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

/* =====================================================
   1. SIGN UP LOGIC
===================================================== */
if (isset($_POST['signup_btn'])) {

    $name     = trim($_POST['full_name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    try {

        // Check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = :email");
        $check->execute(['email' => $email]);

        if ($check->rowCount() > 0) {
            header("Location: ../admin/login.php?action=signup&error=email_exists");
            exit();
        }

        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert user
        $stmt = $conn->prepare("
            INSERT INTO users (name, email, password, role)
            VALUES (:name, :email, :password, 'user')
        ");

        $stmt->execute([
            'name'     => $name,
            'email'    => $email,
            'password' => $hashed_password
        ]);

        header("Location: ../admin/login.php?msg=signup_success");
        exit();

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}


/* =====================================================
   2. LOGIN LOGIC
===================================================== */
if (isset($_POST['login_btn'])) {

    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    try {

        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            header("Location: ../admin/login.php?error=user_not_found");
            exit();
        }

        if (!password_verify($password, $user['password'])) {
            header("Location: ../admin/login.php?error=wrong_password");
            exit();
        }

        // Remember Me
        if (isset($_POST['remember_me'])) {
            setcookie("user_email", $email, time() + (86400 * 30), "/");
        } else {
            if (isset($_COOKIE['user_email'])) {
                setcookie("user_email", "", time() - 3600, "/");
            }
        }

        // Set session
        $_SESSION['admin_auth'] = true;
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        $_SESSION['admin_role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../index.php");
        }

        exit();

    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}


/* =====================================================
   3. FORGOT PASSWORD LOGIC
===================================================== */
if (isset($_POST['forgot_btn'])) {

    $email = trim($_POST['reset_email']);

    try {

        $stmt = $conn->prepare("SELECT name FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            header("Location: ../admin/forgot-password.php?error=user_not_found");
            exit();
        }

        // Generate secure token
        $token = bin2hex(random_bytes(32));

        // Store token in DB
        $update = $conn->prepare("
            UPDATE users 
            SET reset_token = :token 
            WHERE email = :email
        ");

        $update->execute([
            'token' => $token,
            'email' => $email
        ]);

        // Send Email
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'testmail.dev26@gmail.com';     // CHANGE
        $mail->Password   = 'qglx bohi udeo hcgp';        // CHANGE (16 digit app password)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('support@aeronix.com', 'AERONIX Support');
        $mail->addAddress($email, $user['name']);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Request - AERONIX';

        $resetLink = "http://localhost/AERONIX/admin/reset-password.php?token=" . $token;

        $mail->Body = "
            <div style='font-family: Arial, sans-serif; padding:20px; border:1px solid #eee;'>
                <h3 style='color:#0284c7;'>Hello {$user['name']},</h3>
                <p>We received a request to reset your password.</p>
                <p>Click below to reset it:</p>
                <a href='$resetLink' 
                   style='background:#0284c7;color:white;padding:12px 25px;
                          text-decoration:none;border-radius:5px;display:inline-block;'>
                   Reset Password
                </a>
                <br><br>
                <p style='font-size:12px;color:#666;'>
                    If you did not request this, please ignore this email.
                </p>
            </div>
        ";

        $mail->send();
       
        header("Location: ../admin/forgot-password.php?status=sent");
        exit();

    } catch (Exception $e) {
        die("Mail Error: " . $e->getMessage());
    }
}


/* =====================================================
   4. DEFAULT REDIRECT
===================================================== */
header("Location: ../admin/login.php");
exit();
?>