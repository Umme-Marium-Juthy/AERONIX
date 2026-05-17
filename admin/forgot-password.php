<?php 
$path_prefix = "../"; 
include('../includes/header.php'); 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    @import url('../assets/css/style.css');
    
    * { text-decoration: none; box-sizing: border-box; }
    
    .auth-container {
        min-height: 100vh;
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
        transition: 0.3s;
        font-size: 15px;
    }

    .input-group input:focus {
        border-color: #38bdf8;
        box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
        outline: none;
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
        margin-bottom: 15px;
        font-size: 16px;
    }

    .btn-auth:hover {
        background: #0369a1;
    }

    .auth-footer p { color: #64748b; font-size: 14px; }
    .auth-footer a { 
        color: #0284c7; 
        font-weight: 600; 
        display: inline-flex; 
        align-items: center; 
        gap: 5px; 
        text-decoration: none;
    }
    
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
            <h2>Reset Password</h2>
            <p>Enter your email address and we'll send you a link to reset your password.</p>
        </div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'sent'): ?>
            <div class="alert alert-success">
                <i class="fa fa-check-circle"></i> A reset link has been sent to your email.
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error']) && $_GET['error'] == 'user_not_found'): ?>
            <div class="alert alert-error">
                <i class="fa fa-times-circle"></i> No account found with this email.
            </div>
        <?php endif; ?>

        <form action="../actions/login-process.php" method="POST">
            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="reset_email" placeholder="Email Address" required>
            </div>
            
            <button type="submit" name="forgot_btn" class="btn-auth">Send Reset Link</button>
        </form>
        
        <div class="auth-footer">
            <p><a href="login.php"><i class="fa fa-arrow-left"></i> Back to Login</a></p>
        </div>
    </div>
</div>

<?php include ('../includes/footer.php'); ?>