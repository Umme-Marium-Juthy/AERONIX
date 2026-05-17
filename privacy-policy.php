<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
   /* 1. Privacy Hero Section */
    .privacy-hero {
      position: relative;
      padding: 100px 0;
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); 
      text-align: center;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
   }
  /*2.Background Animation */
    .privacy-hero::before {
      content: "";
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, rgba(90, 73, 248, 0.1) 0%, transparent 70%);
      animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

  /* 3. Privacy Hero Title */
    .privacy-hero h1 {
      font-size: 48px;
      font-weight: 800;
      color: #ffffff !important;
      margin-bottom: 15px;
      position: relative;
      z-index: 2;
      text-transform: uppercase;
      letter-spacing: 2px;
      text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); 
    }

  /* 4. Breadcrumb Style */
    .privacy-hero .breadcrumb-container {
      padding: 25px 0;
      background: transparent;
    }
    .privacy-hero .breadcrumb {
      position: relative;
      z-index: 2;
      color: rgba(255, 255, 255, 0.8);
      font-size: 16px;
      font-weight: 500;
      display: flex;
      justify-content: center;
    }

    .privacy-hero .breadcrumb a {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      transition: 0.3s;
    }

    .privacy-hero .breadcrumb a:hover {
      color: #5a49f8; 
    }

    .privacy-hero .separator {
      margin: 0 10px;
      color: #5a49f8;
      font-weight: bold;
    }

    .privacy-hero .current {
      color: #ffffff;
    }

/* 5. Mobile Responsive */
@media (max-width: 768px) {
    .privacy-hero {
        padding: 60px 0;
    }
    .privacy-hero h1 {
        font-size: 32px;
    }
}
.privacy-content-section {
    padding: 80px 0;
    background-color: #f8fafc; 
}

.privacy-card {
    background: #ffffff;
    padding: 50px;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    max-width: 900px;
    margin: 0 auto;
}

/* Privacy Page Titles */
.privacy-card h2 {
    font-size: 24px;
    color: #0f172a !important;
    margin: 30px 0 15px;
    font-weight: 700;
    text-align: left !important;
    background: none !important;
    -webkit-text-fill-color: initial !important;
}

.privacy-card p {
    color: #475569 !important;
    line-height: 1.8;
    margin-bottom: 20px;
    font-size: 16px;
}

/* List Style for Privacy Page */
.fancy-list.dark-text li {
    color: #334155 !important; 
    font-size: 16px;
    margin-bottom: 10px;
}

.fancy-list.dark-text li i {
    color: #5a49f8; 
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .privacy-card {
        padding: 30px 20px;
    }
}
</style>
<!-- Privacy Policy Page Start -->
<div class="privacy-policy-page">

    <!-- Privacy Hero Section Start -->
    <section class="service-hero privacy-hero">
        <div class="hero-overlay"></div> 
        <div class="container hero-container">
            <h1>Privacy Policy</h1>
            <div class="breadcrumb-container">
                <div class="breadcrumb">
                    <a href="index.php" class="breadcrumb-link">Home</a>
                    <i class="fas fa-chevron-right separator"></i>
                    <span class="breadcrumb-text">Pages</span> 
                    <i class="fas fa-chevron-right separator"></i>
                    <span class="current-page">Privacy Policy</span>
                </div>
            </div>
        </div>
    </section>
    <!-- Privacy Hero Section End -->

    <!-- Privacy Content Section Start -->
    <section class="privacy-content-section">
        <div class="container">
            <div class="privacy-card">
                <h2>1. Introduction</h2>
                <p>Welcome to AERONIX. We are committed to protecting your personal information and your right to privacy. If you have any questions or concerns about our policy, or our practices with regards to your personal information, please contact us.</p>

                <h2>2. Information We Collect</h2>
                <p>We collect personal information that you voluntarily provide to us when expressing an interest in obtaining information about us or our products and services. This may include:</p>
                <ul class="fancy-list dark-text">
                    <li><i class="fa-solid fa-circle-check"></i> Name and Contact Data</li>
                    <li><i class="fa-solid fa-circle-check"></i> Credentials (passwords, etc.)</li>
                    <li><i class="fa-solid fa-circle-check"></i> Payment Data for services</li>
                </ul>

                <h2>3. How We Use Your Information</h2>
                <p>We use personal information collected via our website for a variety of business purposes described below:</p>
                <ul class="fancy-list dark-text">
                    <li>To facilitate account creation and logon process.</li>
                    <li>To send administrative information to you.</li>
                    <li>To fulfill and manage your orders.</li>
                </ul>

                <h2>4. Data Security</h2>
                <p>We have implemented appropriate technical and organizational security measures designed to protect the security of any personal information we process. However, please also remember that we cannot guarantee that the internet itself is 100% secure.</p>

                <h2>5. Contact Us</h2>
                <p>If you have questions or comments about this policy, you may email us at <strong>support@aeronix.com</strong> or by post to:</p>
                <address style="font-style: normal; color: #64748b; margin-top: 10px;">
                    AERONIX Smart Software Solutions<br>
                    Dhaka, Bangladesh.
                </address>
            </div>
        </div>
    </section>
    <!-- Privacy Content Section End -->
</div>
<!-- Privacy Policy Page End -->


<?php include 'includes/footer.php'; ?>