<?php 

session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
include 'includes/header.php'; 
?>
<!-- Contact Section Start -->
<section class="contact-section" style="padding: 100px 0; background: #f8fafc; min-height: 90vh; display: flex; align-items: center;">
    <div class="container">
        <div style="max-width: 500px; margin: 0 auto; background: #ffffff; padding: 45px; border-radius: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.08); border: 1px solid #e2e8f0;">
            
            <h2 style=" text-align: center; margin-bottom: 10px; font-size: 28px; font-weight: 800;">Get in Touch</h2>
            <p style="text-align: center; color: #64748b; margin-bottom: 35px; font-size: 15px;">Send us a message and we'll reply shortly.</p>

            <form action="actions/contact-process.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 14px;">Full Name</label>
                    <input type="text" name="name" placeholder="John Doe" required style="width: 100%; padding: 14px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 14px;">Email Address</label>
                    <input type="email" name="email" placeholder="example@aeronix.com" required style="width: 100%; padding: 14px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 14px;">Phone Number</label>
                    <input type="tel" name="phone" placeholder="+880 1XXX XXXXXX" required style="width: 100%; padding: 14px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #334155; font-size: 14px;">Your Message</label>
                    <textarea name="message" rows="4" placeholder="How can we help you?" required style="width: 100%; padding: 14px; border-radius: 10px; border: 1px solid #cbd5e1; outline: none; resize: none;"></textarea>
                </div>

                <div class="captcha-container" style="margin-bottom: 30px; padding: 12px; background: #fdfdfd; border: 1px solid #e2e8f0; border-radius: 8px; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 10px; position: relative;">
                        <input type="checkbox" id="robot_check" name="robot_check" required style="width: 22px; height: 22px; cursor: pointer;" onclick="verifyHuman()">
                        <div id="captcha_loader" style="display: none; width: 18px; height: 18px; border: 2px solid #f3f3f3; border-top: 2px solid #5a49f8; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                        <label for="robot_check" id="robot_label" style="color: #475569; font-size: 14px; cursor: pointer; font-weight: 500;">I'm not a robot</label>
                    </div>
                    <div style="text-align: right;">
                        <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA" style="width: 24px; opacity: 0.7;">
                        <p style="margin: 0; font-size: 8px; color: #94a3b8;">reCAPTCHA</p>
                    </div>
                </div>

                <div style="text-align: center;">
                    <button type="submit" class="contact-btn-new">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Contact Section End -->

<style>
    .contact-section .container h2 {
      color: #183064 !important;
      -webkit-text-fill-color: #183064 !important;
      background: none !important; 
      background-clip: initial !important;
      -webkit-background-clip: initial !important;
      opacity: 1 !important;
      display: block !important;
    }
    .contact-btn-new {
      width: 100%; 
      padding: 15px; 
      background: #5a49f8; 
      color: white; 
      border: none; 
      border-radius: 12px; 
      font-weight: 700; 
      cursor: pointer; 
      transition: 0.3s; 
      font-size: 16px; 
    }
    .contact-btn-new:hover {
      background: #4338ca; 
      transform: translateY(-2px); 
    }
    @keyframes spin {
      0% { transform: rotate(0deg); } 
      100% { transform: rotate(360deg); } 
    }
</style>

<!-- Captcha Script -->
<script>
function verifyHuman() {
    const checkbox = document.getElementById('robot_check');
    const loader = document.getElementById('captcha_loader');
    const label = document.getElementById('robot_label');
    if (checkbox.checked) {
        checkbox.style.display = 'none';
        loader.style.display = 'block';
        setTimeout(() => {
            loader.style.display = 'none';
            checkbox.style.display = 'block';
            label.innerText = "Verified ✅";
            label.style.color = "#16a34a";
        }, 1200);
    }
}
</script>

<?php include 'includes/footer.php'; ?>