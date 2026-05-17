<?php 
$path_prefix = "../"; 
include('../includes/header.php'); 

$mode = isset($_GET['action']) && $_GET['action'] == 'signup' ? 'signup' : 'login';
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    @import url('../assets/css/style.css');
    
    * { text-decoration: none; }
    .auth-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: radial-gradient(circle at top right, #0f172a, #020617); 
        padding: 20px;
        padding-top: 110px;
    }

    .auth-box {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 40px;
        border-radius: 24px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        text-align: center;
    }

    .auth-header img { width: 60px; margin-bottom: 20px; }
    .auth-header h2 { color: #fff; font-size: 28px; margin-bottom: 8px; }
    .auth-header p { color: #94a3b8; font-size: 14px; margin-bottom: 30px; }

    .input-group {
      position: relative;
      width: 100%;
      margin-bottom: 20px; 
    }

    .input-group svg:not(#togglePassword){
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      width: 16px; /* আইকনের সাইজ ঠিক রাখতে */
      height: 16px;
      z-index: 10;
      pointer-events: none;
    }

    .input-group input {
      width: 100%;
      background: rgba(15, 23, 42, 0.5);
      border: 1px solid rgba(56, 189, 248, 0.2);
      padding: 12px 15px 12px 45px; 
      border-radius: 12px !important;
      color: #fff;
      transition: 0.3s;
      display: block;
      box-sizing: border-box;
      position: relative;
      z-index: 1;
    }

    .input-group input:focus {
      border-color: #38bdf8;
      box-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
      outline: none;
    }

    .input-group svg#togglePassword {
      position: absolute;
      right: 15px;
      left: auto;
      top: 50%;
      transform: translateY(-50%);
      color: #64748b;
      z-index: 20;
      cursor: pointer !important;
      pointer-events: auto !important;
      width: 18px;
      height: 18px;
      padding: 5px;
    }

    .btn-auth {
        width: 100%;
        background: linear-gradient(135deg, #38bdf8, #1d4ed8);
        color: white;
        border: none;
        padding: 14px;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        margin-bottom: 15px;
    }
    .btn-auth:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(56, 189, 248, 0.4);
    }
    .auth-options {    
      margin-bottom: 15px;
      display: flex; 
      justify-content: space-between; 
      color: #94a3b8; font-size: 13px;
   }
    .auth-options a { 
        color: #38bdf8; 
        text-decoration: none;
    }
    .auth-footer p { color: #94a3b8; }
    .auth-footer a { 
        color: #38bdf8; 
        margin-left: 5px; 
        font-weight: 600; 
        text-decoration: none;}
</style>

<div class="auth-container">
    <div class="auth-box">
        <div class="auth-header">
            <img src="../assets/images/icon/favicon-96x96.png" alt="Logo">
            
            <?php if($mode == 'signup'): ?>
                <h2>Create Account</h2>
                <p>Start your journey with AERONIX</p>
            <?php else: ?>
                <h2>Welcome Back</h2>
                <p>Login to manage your software projects</p>
            <?php endif; ?>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'signup_success'): ?>
            <div style="color: #4ade80; background: rgba(74, 222, 128, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 20px;">
            Registration Successful! Please Login.
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error']) && $_GET['error'] == 'email_exists'): ?>
            <div style="color: #f87171; background: rgba(248, 113, 113, 0.1); padding: 10px; border-radius: 8px; margin-bottom: 20px;">
            Email already registered!
            </div>
        <?php endif; ?>
  
        <form action="../actions/login-process.php" method="POST" class="auth-form">
            
            <?php if($mode == 'signup'): ?>
                <div class="input-group">
                    <i class="fa fa-user"></i>
                    <input type="text" name="full_name" placeholder="Full Name" required>
                </div>
            <?php endif; ?>

            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" value="<?php echo isset($_COOKIE['user_email']) ? $_COOKIE['user_email'] : ''; ?>" required>
            </div>
            
            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <i class="fa fa-eye" id="togglePassword" onclick="togglePass()" style="left: auto; right: 15px; cursor: pointer;"></i>
            </div>
            
            <?php if($mode == 'login'): ?>
                <div class="auth-options">
                    <label style="cursor:pointer">
                        <input type="checkbox"> Remember Me
                    </label>
                    <a href="forgot-password.php">Forgot Password?</a>
                </div>
                <button type="submit" name="login_btn" class="btn-auth">Login to Account</button>
            <?php else: ?>
                <button type="submit" name="signup_btn" class="btn-auth">Create Free Account</button>
            <?php endif; ?>

        </form>
        
        <div class="auth-footer">
            <?php if($mode == 'signup'): ?>
                <p>Already have an account?<a href="login.php?action=login">Login Here</a></p>
            <?php else: ?>
                <p>Don't have an account?<a href="login.php?action=signup">Create Account</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function togglePass() {
    const passwordField = document.getElementById("password");
    const toggleIcon = document.getElementById("togglePassword");

    if (passwordField.type === "password") {
        passwordField.type = "text";
        // Icon color change for better visibility when password is shown
        toggleIcon.style.color = "#38bdf8"; 
    } else {
        passwordField.type = "password";
        toggleIcon.style.color = "#64748b";
    }
}
</script>

<?php include ('../includes/footer.php'); ?>