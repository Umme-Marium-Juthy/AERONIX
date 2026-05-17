<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
   /* ================= BASE & LAYOUT  ================= */
    .software-service-page {
      font-family: 'Inter', sans-serif;
      background: #f7f9fc;
      color: #1f2937;
      overflow-x: hidden;
    }

   /* HERO - Mobile App Specific Image */
    .software-service-page .service-hero {
      background: linear-gradient(120deg, rgba(15,23,42,.9), rgba(22,163,74,.85)),
                url('https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?q=80&w=2070');
      background-size: cover; 
      background-position: center;
      padding: 110px 20px; 
      text-align: center; 
      color: #fff;
    }
    /* HERO Heading */
    .software-service-page .service-hero h1 { 
        font-size: 46px; 
        font-weight: 800; 
        margin-bottom: 10px; 
    }
    /* BREADCRUMB */
    .software-service-page .breadcrumb { 
      font-size: 14px; 
      opacity: 0.8; 
      font-weight: 500;
      background: transparent;
      display: flex;
      justify-content: center;
      list-style: none;
    }

   /* WRAPPER */
    .software-service-page .service-wrapper {
      max-width: 1200px; 
      margin: 80px auto; 
      padding: 0 20px;
      display: grid; 
      grid-template-columns: 320px 1fr;
      gap: 40px;
    }

   /* SIDEBAR CARD */
    .software-service-page .sidebar-card {
      background: #fff; 
      padding: 28px; 
      border-radius: 14px;
      box-shadow: 0 12px 30px rgba(0,0,0,.06); 
      margin-bottom: 30px;
    }
    
    .software-service-page .service-links a {
      display: flex; justify-content: space-between; padding: 14px 16px;
      border-radius: 8px; text-decoration: none; color: #111827;
      font-weight: 600; margin-bottom: 10px; background: #f1f5f9; transition: .25s;
    }
.software-service-page .service-links {
    padding: 0;
}
.software-service-page .service-links li { list-style: none !important; }
.software-service-page .service-links a.active, .software-service-page .service-links a:hover {
    background: #16a34a; color: #fff;
}

/* HELP BOX */
.software-service-page .help-box {
    background: linear-gradient(135deg,#16a34a,#22c55e);
    color: #fff; padding: 40px 30px; border-radius: 16px; text-align: center;
}
.help-box p { color: #ffffff !important; opacity: 0.9 !important; font-size: 15px !important; margin-bottom: 10px !important; }
.help-box h2 { color: #ffffff !important; font-weight: 700 !important; margin-top: 5px !important; }


/* FAQ */
.software-service-page .faq-item { 
    background: #fff; 
    border-radius: 10px; 
    margin-bottom: 12px; 
    box-shadow: 0 8px 20px rgba(0,0,0,.05); 
}

/* FAQ HEADER */
.faq-section h3 {
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #1f2937 !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
}

.software-service-page .faq-header { padding: 18px 20px; font-weight: 700; cursor: pointer; display: flex; justify-content: space-between; }
.software-service-page .faq-body { padding: 0 20px 20px; display: none; color: #4b5563; }

/* MAIN CONTENT */
.software-service-page .service-main img {
     width: 100%; 
     border-radius: 16px; 
     margin-bottom: 25px; 
    }
.service-main h2 {
    color: #253558 !important; 
    opacity: 1 !important;   
    font-weight: 800 !important;
    margin-bottom: 20px !important;
    display: block !important;
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    }
.service-main p { color: #4b5563 !important; line-height: 1.6 !important; font-size: 16px !important; }

/* PROCESS & TECH SECTIONS */
.wd-process-section, .wd-tech-section, .wd-why-section { padding: 60px 0; }
.wd-process-section .section-title, .wd-tech-section .section-title {
    text-align: center !important; width: 100%; display: block; color: #1f2937 !important; font-weight: 800; font-size: 32px; margin-bottom: 40px;
}

.software-service-page .wd-process-section .container h2{
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #263e5f !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
}

.software-service-page .wd-tech-section .container h2{
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #263e5f !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
}
/* ROADMAP */
.process-roadmap { display: flex; justify-content: space-between; position: relative; margin-top: 50px; }
.process-roadmap::before { content: ''; position: absolute; top: 25px; left: 0; width: 100%; height: 2px; background: #e2e8f0; z-index: 1; }
.roadmap-item { position: relative; z-index: 2; text-align: center; flex: 1; }

.roadmap-item p{
    color: #4b5563;
}

.roadmap-number { width: 50px; height: 50px; background: #16a34a; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-weight: bold; box-shadow: 0 0 0 8px #fff; }

/* TECH TAGS */
.tech-tags { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; margin-top: 30px; }
.tech-tag { padding: 10px 25px; background: #fff; border-radius: 50px; font-weight: 600; color: #475569; transition: 0.3s; border: 1px solid #e2e8f0; }
.tech-tag:hover { border-color: #16a34a; color: #16a34a; transform: translateY(-3px); }

/* WHY CHOOSE US */
.why-flex { display: flex; align-items: center; gap: 50px; max-width: 1200px; margin: 0 auto; padding: 0 20px; }
.why-image img { width: 100%; border-radius: 20px; box-shadow: 20px 20px 60px rgba(0,0,0,0.05); }
.why-content {flex: 1;}

.software-service-page .wd-why-section .why-content h2{
    background: none !important; 
    -webkit-background-clip: initial !important;
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #263e5f !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
}

.fancy-list { list-style: none; padding: 0; }
.fancy-list li { margin-bottom: 15px; font-size: 18px; display: flex; align-items: center; gap: 15px; color: #4b5563;}

.fancy-list li i, 
.fancy-list li svg { 
    color: #16a34a !important; 
    font-size: 20px;
    width: 24px; 
    display: inline-flex;
    justify-content: center;
    align-items: center;
}

/* ================= RESPONSIVE DESIGN ================= */

/* For Tablets (992px and below) */
@media (max-width: 992px) {
    .software-service-page .service-wrapper {
        grid-template-columns: 1fr;
        margin: 40px auto;
    }
    
    .software-service-page .service-hero h1 {
        font-size: 36px;
    }

    .why-flex {
        flex-direction: column;
        gap: 30px;
    }

    .why-content {
        order: 1;
    }

    .why-image {
        order: 2;
    }
}

/* For Mobile Phones (768px and below) */
@media (max-width: 768px) {
    .software-service-page .service-hero {
        padding: 60px 20px;
    }

    .software-service-page .service-hero h1 {
        font-size: 28px;
    }

    /* Roadmap vertical layout */
    .process-roadmap {
        flex-direction: column;
        gap: 30px;
        align-items: center;
    }

    .process-roadmap::before {
        display: none; 
    }

    .roadmap-item {
        width: 100%;
        max-width: 300px;
    }

    .roadmap-number {
        margin-bottom: 10px;
    }

    /* Sidebar logic: Order change */
    .software-service-page .sidebar-card {
        margin-bottom: 20px;
    }

    /* Tech Tags */
    .tech-tag {
        padding: 8px 18px;
        font-size: 14px;
    }

    .wd-process-section .section-title, 
    .wd-tech-section .section-title {
        font-size: 26px;
    }
}

/* For Small Mobile (480px and below) */
@media (max-width: 480px) {
    .software-service-page .service-hero h1 {
        font-size: 24px;
    }

    .fancy-list li {
        font-size: 16px;
        text-align: left;
    }
    
    .help-box {
        padding: 30px 20px;
    }
}
</style>

<!-- Mobile App Development page start -->
<div class="software-service-page">

    <!-- HERO SECTION START -->
    <section class="service-hero">
        <h1>Mobile App Development</h1>
        <div class="breadcrumb">Home &nbsp;›&nbsp; Services &nbsp;›&nbsp; Mobile App</div>
    </section>
    <!-- HERO SECTION END -->

    <!-- SERVICE WRAPPER START -->
    <div class="service-wrapper">
        <!-- ================= SIDEBAR START ================= -->
        <aside>
            <div class="sidebar-card"> <!-- All Services -->
                <div class="sidebar-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; border-left: 4px solid #16a34a; padding-left: 15px;">All Services</div>
                <ul class="service-links">
                    <li><a href="software-development.php">Software Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cloud-solutions.php">Cloud Solutions <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="web-development.php">Web Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a class="active" href="mobile-apps.php">Mobile Apps <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="ai-integration.php">AI Integration <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cyber-security.php">Cyber Security <i class="fa-solid fa-arrow-right"></i></a></li>
                </ul>
            </div>
            
            <div class="help-box" style="margin-bottom: 30px !important;">
                <i class="fa-solid fa-mobile-screen-button" style="font-size: 30px; margin-bottom: 15px;"></i>
                <h3>App Idea?</h3>
                <p>Convert your vision into a stunning mobile reality.</p>
                <h2>+208-555-0112</h2>
            </div>
            
            <div class="side-info" style="background: #fff; padding: 25px; border-radius: 14px; border-top: 4px solid #16a34a; box-shadow: 0 12px 30px rgba(0,0,0,.06); margin-bottom: 30px;">
                <h4 style="color: #111827; margin-bottom: 15px; font-weight: 700; font-size: 18px;">App Excellence</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #4b5563;">
                        <i class="fa-solid fa-rocket" style="color: #16a34a; margin-top: 3px;"></i>
                        <span><strong>Native Performance:</strong> Optimized for iOS & Android.</span>
                    </li>
                    <li style="margin-bottom: 0; display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #4b5563;">
                        <i class="fa-solid fa-u" style="color: #16a34a; margin-top: 3px;"></i>
                        <span><strong>UX Driven:</strong> User-centric design approach.</span>
                    </li>
                </ul>
            </div>

            <div class="contact-card" style="background: linear-gradient(135deg, #111827, #1f2937); color: #fff; padding: 25px; border-radius: 14px; text-align: center; box-shadow: 0 12px 30px rgba(0,0,0,.1);">
                <i class="fa-solid fa-circle-question" style="font-size: 30px; margin-bottom: 10px; color: #16a34a;"></i>
                <h4 style="margin-bottom: 10px; color: #fff !important; font-size: 18px;">Still have questions?</h4>
                <p style="font-size: 13px; opacity: 0.8; margin-bottom: 15px;">We're ready to help you build your dream project.</p>
                <a href="contact.php" style="background: #16a34a; color: #fff; padding: 8px 18px; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-block; font-size: 13px;">Contact Us</a>
            </div>
        </aside>
        <!-- ================= SIDEBAR END ================= -->

        <!-- ================= MAIN CONTENT START ================= -->
        <main class="service-main">
            <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?q=80&w=1974" alt="Mobile Development">
            <h2>Innovative iOS & Android Solutions</h2>
            <p>We build high-quality native and cross-platform mobile applications that provide seamless user experiences. Whether you need a complex enterprise app or a consumer-facing product, our team delivers robust, scalable, and secure mobile solutions.</p>

            <div class="benefits" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
                <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <h4 style="margin-top:0;">Our Mobile Expertise</h4>
                    <ul style="padding-left: 20px; color: #4b5563;">
                        <li style="margin-bottom: 8px;">Native iOS (Swift) & Android (Kotlin)</li>
                        <li style="margin-bottom: 8px;">Cross-Platform (Flutter/React Native)</li>
                        <li style="margin-bottom: 0;">App Store & Play Store Deployment</li>
                    </ul>
                </div>
                <img src="https://images.unsplash.com/photo-1522199755839-a2bacb67c546?q=80&w=2072" alt="App Design" style="margin-bottom:0; height: 100%; object-fit: cover; border-radius: 12px;">
            </div>

            <div class="faq-section" style="margin-top: 60px;">
                <h3>Mobile App FAQ</h3>
                <div class="faq-item">
                    <div class="faq-header" onclick="let body = this.nextElementSibling; body.style.display = (body.style.display === 'block' ? 'none' : 'block');">
                        Native vs Cross-Platform: Which is better? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body">
                        Native is best for high performance and complex features. Cross-platform (like Flutter) is cost-effective and faster for launching on both iOS and Android simultaneously.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-header" onclick="let body = this.nextElementSibling; body.style.display = (body.style.display === 'block' ? 'none' : 'block');">
                        Will you help with App Store publishing? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body">
                        Yes, we handle the entire submission process for both Apple App Store and Google Play Store, including assets and guidelines.
                    </div>
                </div>
            </div>
        </main>
        <!-- ================= MAIN CONTENT END ================= -->
    </div>
    <!-- ================= SERVICE WRAPPER END ================= -->

    <!-- ================= PROCESS SECTION START ================= -->
    <section class="wd-process-section" style="background: #fff;">
        <div class="container">
            <h2 class="section-title">App Development Roadmap</h2>
            
            <div class="process-roadmap">
                <div class="roadmap-item">
                    <div class="roadmap-number">01</div>
                    <h4>Strategy</h4>
                    <p>Ideation & wireframing.</p>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-number">02</div>
                    <h4>UI/UX</h4>
                    <p>Designing the interface.</p>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-number">03</div>
                    <h4>Build</h4>
                    <p>Coding & API integration.</p>
                </div>
                <div class="roadmap-item">
                    <div class="roadmap-number">04</div>
                    <h4>Launch</h4>
                    <p>QA & Store release.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= PROCESS SECTION END ================= -->

    <!-- ================= TECHNOLOGIES SECTION START ================= -->
    <section class="wd-tech-section">
        <div class="container">
            <h2 class="section-title">Technologies We Use</h2>
            <div class="tech-tags">
                <span class="tech-tag">Swift</span>
                <span class="tech-tag">Kotlin</span>
                <span class="tech-tag">Flutter</span>
                <span class="tech-tag">React Native</span>
                <span class="tech-tag">Firebase</span>
                <span class="tech-tag">Node.js</span>
                <span class="tech-tag">MongoDB</span>
            </div>
        </div>
    </section>
    <!-- ================= TECHNOLOGIES SECTION END ================= -->

    <!-- ================= WHY US SECTION START ================= -->
    <section class="wd-why-section" style="margin-bottom: 100px;">
        <div class="why-flex">
            <div class="why-image">
                <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=500" alt="App Team">
            </div>
            <div class="why-content">
                <h2 style="font-weight: 800; font-size: 32px; margin-bottom: 25px;">Why Choose Our App Services?</h2>
                <ul class="fancy-list">
                    <li><i class="fa-solid fa-circle-check"></i> High Performance & Low Latency</li>
                    <li><i class="fa-solid fa-circle-check"></i> Intuitive & Modern UI/UX</li>
                    <li><i class="fa-solid fa-circle-check"></i> 100% Secure Data Architecture</li>
                    <li><i class="fa-solid fa-circle-check"></i> Post-Launch Maintenance</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- ================= WHY US SECTION END ================= -->
</div>
<!-- ================= MOBILE APPS DEVELOPMENT PAGE END ================= -->

<?php include 'includes/footer.php'; ?>