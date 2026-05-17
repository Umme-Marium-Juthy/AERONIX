<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    /* CSS Isolation Wrapper */
    .sc-minimalist {
        background-color: #020617;
        color: #ffffff;
        font-family: 'Inter', sans-serif;
        padding: 80px 0;
    }

    .sc-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Hero Styling */
    .sc-intro {
        text-align: center;
        padding: 25px 20px 60px;
        position: relative;
    }
    /* Breadcrumb Styling */
    .sc-intro .breadcrumb {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-bottom: 25px;
      font-size: 14px;
      font-weight: 500;
      font-family: 'Inter', sans-serif;
    }

    .sc-intro .breadcrumb a {
      color: #dee6f2;
      text-decoration: none;
      transition: 0.3s;
    }

    .sc-intro .breadcrumb a:hover {
      color: #38bdf8;
    }

    .sc-intro .breadcrumb .parent {
      color: #597ba9; 
    }

    .sc-intro .breadcrumb .separator {
      color: #475569;
      font-size: 12px;
    }

    .sc-intro .breadcrumb .current {
        color: #38bdf8; 
        font-weight: 600;
    }

    .sc-intro h1 {
        font-size: clamp(40px, 6vw, 70px);
        font-weight: 900;
        letter-spacing: -3px;
        margin-bottom: 20px;
        color: #fff;
    }

    .sc-intro p {
        color: #94a3b8;
        font-size: 20px;
        max-width: 600px;
        margin: 14px auto;
        
    }

    /* Showcase Row Styling */
    .showcase-row {
        display: flex;
        align-items: center;
        gap: 80px;
        margin-bottom: 150px;
        position: relative;
    }

    /* Reverse layout for even rows */
    .showcase-row:nth-child(even) {
        flex-direction: row-reverse;
    }

    .showcase-content {
        flex: 1;
    }

    .showcase-content .label {
        color: #38bdf8;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 2px;
        font-size: 13px;
        display: block;
        margin-bottom: 15px;
    }

    .showcase-content h2 {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 25px;
        letter-spacing: -1px;
    }

    .showcase-content p {
        color: #94a3b8;
        font-size: 18px;
        line-height: 1.7;
        margin-bottom: 35px;
    }

    /* Interactive Image/Graphic Area */
    .showcase-visual {
      flex: 1;
      height: 400px;
      border-radius: 40px;
      overflow: hidden; 
      border: 1px solid rgba(255, 255, 255, 0.08);
      position: relative;
    }

    .showcase-visual img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
      filter: brightness(0.7);
    }

    .showcase-row:hover .showcase-visual img {
      transform: scale(1.1); 
      filter: brightness(1); 
    }
    /* Modern Button */
    .sc-btn {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 14px 28px;
        background: #fff;
        color: #020617;
        text-decoration: none;
        border-radius: 50px;
        font-weight: 700;
        font-size: 15px;
        transition: 0.3s;
    }

    .sc-btn:hover {
        background: #38bdf8;
        transform: scale(1.05);
    }

    /* Responsive */
    @media (max-width: 850px) {
        .showcase-row, .showcase-row:nth-child(even) {
            flex-direction: column;
            text-align: center;
            gap: 40px;
        }
        .showcase-visual { width: 100%; height: 300px; }
    }
</style>

<!-- Sister Concern Page Start -->
<div class="sc-minimalist">
    <!-- Container Start -->
    <div class="sc-container">
        <!-- Hero Section Start -->
        <header class="sc-intro">
            <h1>Sister Concern</h1>
                <p>Innovative divisions working together to build a smarter digital future.</p>
            <div class="breadcrumb">
                <a href="index.php">Home</a> 
                <span class="separator">></span> 
                <span class="parent">Pages</span> 
                <span class="separator">></span> 
                <span class="current">Sister Concern</span>
            </div>
        </header>
        <!-- Hero Section End -->

        <!-- Showcase Row 1 Start -->
        <div class="showcase-row">
            <div class="showcase-content">
                <span class="label">Hardware & IoT</span>
                <h2>AERONIX Tech</h2>
                <p>We bridge the gap between software and the physical world. Our tech division specializes in embedded systems, custom PCB design, and industrial automation that defines efficiency.</p>
                <a href="portfolio.php" class="sc-btn">View Case Studies <i class="fas fa-chevron-right"></i></a>
            </div>
            <div class="showcase-visual">
                <img src="https://encrypted-tbn3.gstatic.com/images?q=tbn:ANd9GcRtNpgg1NngPfG953VcaLoqqy-rF8J4YKSPdFmNZTsYKue0mTGfuoVeYzoXhmvt" alt="Visual Concept">
            </div>
        </div>
        <!-- Showcase Row 1 End -->

        <!-- Showcase Row 2 Start -->
        <div class="showcase-row">
            <div class="showcase-content">
                <span class="label">Infrastructure</span>
                <h2>SkyHost Cloud</h2>
                <p>Scaling should never be a bottleneck. SkyHost provides enterprise-grade server solutions and cloud management designed to handle millions of requests without a blink.</p>
                <a href="infrastructure.php" class="sc-btn">Explore Infrastructure <i class="fas fa-chevron-right"></i></a>
            </div>
            <div class="showcase-visual">
                <img src="https://thumbs.dreamstime.com/b/digital-security-concept-glowing-lock-icon-surrounded-cyber-connections-futuristic-illustration-featuring-glowing-blue-lock-373546434.jpg?w=768" alt="Visual Concept">
            </div>
        </div>
        <!-- Showcase Row 2 End -->

        <!-- Showcase Row 3 Start -->
        <div class="showcase-row">
            <div class="showcase-content">
                <span class="label">Security</span>
                <h2>CyberShield</h2>
                <p>Protection that evolves. CyberShield offers proactive security audits and network defense systems that stay ahead of digital threats in an ever-changing landscape.</p>
                <a href="privacy-policy.php" class="sc-btn">Security Protocol <i class="fas fa-chevron-right"></i></a>
            </div>
            <div class="showcase-visual">
                <img src="https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcRztA7brvySv7g9EhNQcHyRIUBhJPkwuSFb-PB4hmhNv-j6K1GiulzGAQyAC3uy" alt="Visual Concept">
            </div>
        </div>
        <!-- Showcase Row 3 End -->
    </div>
    <!-- Container End -->
</div>
<!-- Sister Concern Page End -->

<?php include 'includes/footer.php'; ?>