<?php 
$path_prefix = "../";
require_once '../includes/db.php'; 
include('../includes/header.php'); 

$token = isset($_GET['token']) ? $_GET['token'] : '';
$msg = '';
$error = '';

// 1. Token verify
if (empty($token)) {
    header("Location: login.php");
    exit();
}

// 2. Password update logic
if (isset($_POST['update_pass_btn'])) {
    $new_pass = $_POST['new_password'];
    $conf_pass = $_POST['confirm_password'];

    if (strlen($new_pass) < 6) {
        $error = "Password must be at least 6 characters long!";
    } elseif ($new_pass !== $conf_pass) {
        $error = "Passwords do not match!";
    } else {
        $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
        
        // Token check and password update
        $stmt = $conn->prepare("UPDATE users SET password = :password, reset_token = NULL WHERE reset_token = :token");
        $stmt->execute(['password' => $hashed_password, 'token' => $token]);

        if ($stmt->rowCount() > 0) {
            $msg = "Password updated successfully! <a href='login.php' style='color:#0284c7; font-weight:bold;'>Login here</a>";
        } else {
            $error = "Invalid token or link expired.";
        }
    }
}
?>

<style>
    .auth-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8fafc;
        padding: 20px;
        padding-top: 110px;
    }
    .auth-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 40px;
        border-radius: 16px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        text-align: center;
    }
    .auth-header img { width: 50px; margin-bottom: 15px; }
    .auth-header h2 { color: #1e293b; font-size: 24px; font-weight: 700; margin-bottom: 8px; }
    .auth-header p { color: #64748b; font-size: 14px; margin-bottom: 25px; }

    .input-group { position: relative; margin-bottom: 20px; text-align: left; }
    .input-group i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }
    .input-group input {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 12px 15px 12px 45px;
        border-radius: 10px;
        color: #334155;
        box-sizing: border-box;
    }
    .btn-auth {
        width: 100%;
        background: #0284c7;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-auth:hover { background: #0369a1; }
    .alert {
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: left;
    }
    .alert-success { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
    .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
</style>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header">
            <img src="../assets/images/icon/favicon-96x96.png" alt="Logo">
            <h2>New Password</h2>
            <p>Enter your new password below to regain access.</p>
        </div>

        <?php if($msg): ?>
            <div class="alert alert-success"><i class="fa fa-check-circle"></i> <?php echo $msg; ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-error"><i class="fa fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <?php if(!$msg): ?>
        <form method="POST">
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="new_password" placeholder="New Password" required>
            </div>
            <div class="input-group">
                <i class="fa fa-check-double"></i>
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            </div>
            <button type="submit" name="update_pass_btn" class="btn-auth">Update Password</button>
        </form>
        <?php endif; ?>
        
        <div style="margin-top: 20px;">
            <a href="login.php" style="color: #64748b; font-size: 14px; text-decoration: none;">
                <i class="fa fa-arrow-left"></i> Back to Login
            </a>
        </div>
    </div>
</div>

<?php include('../includes/footer.php'); ?>