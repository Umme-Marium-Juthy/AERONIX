<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
/* ===========================
   SOFTWARE SERVICE PAGE
============================== */

/* ROOT WRAPPER */
.software-service-page {
    width: 100%;
    background: #f8fafc;
    font-family: 'Inter', sans-serif;
    color: #1f2937;
    line-height: 1.6;
}

/* ================= HERO ================= */
.software-service-page .service-hero {
    background: linear-gradient(120deg, rgba(15,23,42,.9), rgba(22,163,74,.85)),
    url('https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=2070');
    background-size: cover;
    background-position: center;
    padding: 110px 20px;
    text-align: center;
}

.software-service-page .service-hero h1 {
    font-size: 46px;
    font-weight: 800;
    color: #fff;
    margin-bottom: 10px;
}


.breadcrumb {
    background: transparent;
    display: flex;
    justify-content: center;
    list-style: none;
}

/* ================= MAIN WRAPPER ================= */
.software-service-page .service-wrapper {
    max-width: 1200px;
    margin: 80px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 40px;
}

/* ================= SIDEBAR ================= */
.software-service-page .sidebar-card {
    background: #fff;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0,0,0,.06);
    margin-bottom: 30px;
}

.software-service-page .service-links {
    list-style: none;
    padding: 0;
}

.software-service-page .service-links a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    color: #111827;
    background: #f1f5f9;
    margin-bottom: 10px;
    transition: .3s;
}

.software-service-page .service-links a:hover,
.software-service-page .service-links a.active {
    background: #16a34a;
    color: #fff;
}

/* ================= HELP BOX ================= */
.software-service-page .help-box {
    background: linear-gradient(135deg, #16a34a, #22c55e);
    padding: 40px 30px;
    border-radius: 16px;
    text-align: center;
    color: #fff;
}
.help-box p{
    color: #ffffff !important; 
    opacity: 0.9 !important;   
    font-size: 15px !important;
    margin-bottom: 10px !important;
    font-weight: 400 !important;
}
.software-service-page .help-box h3 {
    color: #fff;
    font-weight: 700;
}

.software-service-page .help-box h2 {
    font-weight: 800;
}
  .software-service-page .help-box .svg-inline--fa {
   margin: auto;
}
/* ================= MAIN CONTENT ================= */
.software-service-page .service-main img {
    width: 100%;
    border-radius: 16px;
    margin-bottom: 30px;
}

.software-service-page .service-main h2 {
    color: #111827 !important; 
    opacity: 1 !important; 
    font-weight: 800 !important;
    margin-bottom: 20px !important;
    display: block !important;
    background: none !important;
    -webkit-background-clip: initial !important;
    background-clip: initial !important; 
    -webkit-text-fill-color: initial !important;
}

.software-service-page .service-main p {
    font-size: 17px;
    color: #4b5563;
    margin-bottom: 30px;
}

/* ================= BENEFITS ================= */
.software-service-page .benefits {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin: 40px 0;
}

/* ================= FAQ ================= */
.software-service-page .faq-section h3 {
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #1f2937 !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
    font-size:24px;
}

.software-service-page .faq-item {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    margin-bottom: 12px;
}

.software-service-page .faq-header {
    padding: 20px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
}

.software-service-page .faq-body {
    display: none;
    padding: 0 20px 20px;
    font-size: 15px;
    color: #4b5563;
}


/* ================= DEVELOPMENT JOURNEY ================= */

.software-service-page {
    width: 100%;
    font-family: 'Inter', sans-serif;
    color: #1e293b;
    line-height: 1.6;
   /* background: transparent;*/
}

/* =========================================================
   COMMON INNER CONTAINER 
========================================================= */
.software-service-page .service-inner {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* =========================================================
   SECTION TITLE
========================================================= */
.software-service-page .section-title {
    text-align: center;
    font-size: 36px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 50px;
}

.software-service-page .section-title::after {
    content: '';
    width: 60px;
    height: 4px;
    background: #16a34a;
    display: block;
    margin: 15px auto 0;
    border-radius: 10px;
}

/* =========================================================
   DEVELOPMENT JOURNEY
========================================================= */
.software-service-page .development-journey {
    padding: 80px 0;
    /*background: #ffffff;*/
    background: transparent;
}

.software-service-page .journey-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}
.software-service-page .development-journey h3{
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #1f2937 !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
}
.software-service-page .journey-box p{
    color: #5b5c5e;
}
.software-service-page .journey-box {
    background: #ffffff;
    padding: 40px 30px;
    border-radius: 24px;
    text-align: center;
    border: 2px solid #f1f5f9;
    box-shadow: 0 10px 30px rgba(0,0,0,.03);
    transition: .3s ease;
}

.software-service-page .journey-box:hover {
    transform: translateY(-10px);
    border-color: #16a34a;
    box-shadow: 0 20px 40px rgba(22,163,74,.12);
}

.software-service-page .icon-circle {
    width: 70px;
    height: 70px;
    margin: 0 auto 25px;
    border-radius: 20px;
    background: #f0fdf4;
    color: #16a34a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    transition: .3s;
}

.software-service-page .journey-box:hover .icon-circle {
    background: #16a34a;
    color: #fff;
    transform: rotateY(360deg);
}

/* =========================================================
   TECH ARSENAL
========================================================= */
.software-service-page .tech-arsenal-card {
    background: #0f172a;
    padding: 80px 40px;
    border-radius: 30px;
    margin: 100px auto;
    color: #fff;
}

.software-service-page .tech-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 30px;
}

.software-service-page .tech-item {
    text-align: center;
    transition: .3s;
}

.software-service-page .tech-item i {
    font-size: 42px;
    color: #94a3b8;
}

.software-service-page .tech-item span {
    font-size: 14px;
    color: #94a3b8;
}

.software-service-page .tech-item:hover {
    transform: scale(1.15);
}

.software-service-page .tech-item:hover i,
.software-service-page .tech-item:hover span {
    color: #16a34a;
}

/* =========================================================
   RESPONSIVE
========================================================= */

/* For Tablets (IPads & Small Laptops) */
@media (max-width: 1024px) {
    .software-service-page .service-wrapper {
        grid-template-columns: 1fr; 
        gap: 50px;
    }

    .software-service-page .sidebar-card {
        margin-bottom: 20px;
    }

    .software-service-page .service-hero h1 {
        font-size: 36px;
    }
}

/* For Mobile Devices */
@media (max-width: 768px) {
    .software-service-page .service-hero {
        padding: 80px 15px;
    }

    .software-service-page .service-hero h1 {
        font-size: 28px;
    }

    .software-service-page .section-title {
        font-size: 26px;
        margin-bottom: 30px;
    }

    .software-service-page .benefits {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .software-service-page .tech-arsenal-card {
        padding: 40px 20px;
        margin: 50px 10px;
        border-radius: 20px;
    }

    .software-service-page .tech-grid {
        grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
        gap: 20px;
    }

    .software-service-page .tech-item i {
        font-size: 32px;
    }

    /* Journey items*/
    .software-service-page .journey-box {
        padding: 30px 20px;
    }
    
    .software-service-page .service-main h2 {
        font-size: 22px !important;
    }

    .software-service-page .service-main p {
        font-size: 15px;
    }
}

/* For Very Small Screens */
@media (max-width: 480px) {
    .software-service-page .service-links a {
        font-size: 14px;
        padding: 12px;
    }
    
    .software-service-page .help-box {
        padding: 30px 20px;
    }
}

</style>

<!-- Software Development Page Start -->
<div class="software-service-page">

    <!-- Hero Section Start -->
    <section class="service-hero">
        <h1>Software Development</h1>
        <div class="breadcrumb" style="color: #cbd5e1; font-size: 15px;">Home &nbsp;›&nbsp; Services &nbsp;›&nbsp; Software Development</div>
    </section>
    <!-- Hero Section End -->

    <div class="service-wrapper">
        <!-- Sidebar Start -->
        <aside>
            <div class="sidebar-card">
                <div class="sidebar-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; border-left: 4px solid #16a34a; padding-left: 15px;">All Services</div>
                <ul class="service-links" style="padding: 0;">
                    <li><a class="active" href="software-development.php">Software Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cloud-solutions.php">Cloud Solutions <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="web-development.php">Web Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="mobile-apps.php">Mobile Apps <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="ai-integration.php">AI Integration <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cyber-security.php">Cyber Security <i class="fa-solid fa-arrow-right"></i></a></li>
                </ul>
            </div>

            <div class="sidebar-card hours" style="font-size: 14px; color: #4b5563;">
                <div class="sidebar-title" style="font-size: 18px; font-weight: 700; margin-bottom: 15px;">Opening Hours</div>
                <p style="display: flex; justify-content: space-between; margin-bottom: 8px;"><span>Mon - Sat</span><span>10:00 AM - 4:00 PM</span></p>
                <p style="display: flex; justify-content: space-between; margin-bottom: 8px;"><span>Sunday</span><span>09:00 AM - 4:00 PM</span></p>
                <p style="display: flex; justify-content: space-between;"><span style="color:red;">Friday</span><span style="color:red;">Closed</span></p>
            </div>

            <div class="help-box">
                <i class="fa-solid fa-headset" style="font-size: 40px; margin-bottom: 15px; display: block;"></i>
                <h3>Need Help?</h3>
                <p>Our tech support team is available 24/7</p>
                <h2>+208-555-0112</h2>
            </div>
            
            <div class="side-info" style="background: #fff; padding: 25px; margin-top: 30px; border-radius: 14px; border-top: 4px solid #16a34a; box-shadow: 0 12px 30px rgba(0,0,0,.06);">
                <h4 style="color: #111827; margin-bottom: 15px; font-weight: 700;">Why Aeronix?</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px; font-size: 14px; display: flex; gap: 10px;">
                        <i class="fa-solid fa-shield-halved" style="color: #16a34a;"></i> Secure Logic
                    </li>
                    <li style="margin-bottom: 10px; font-size: 14px; display: flex; gap: 10px;">
                        <i class="fa-solid fa-gauge-high" style="color: #16a34a;"></i> Scalable Code
                    </li>
                    <li style="margin-bottom: 10; display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #111827;">
                        <i class="fa-solid fa-clock" style="color: #16a34a; margin-top: 3px;"></i>
                        <span><strong>24/7 Support:</strong> Always available.</span>
                    </li>
                </ul>
            </div>
        </aside>
        <!-- Sidebar End -->

        <!-- Main Content Start -->
        <main class="service-main">
            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=2070" alt="Software Development">
            
            <h2>Enterprise Software Development Solutions</h2>
            <p>At Aeronix, we specialize in building robust, scalable, and custom software solutions designed to streamline your business operations. Our process involves deep consultation, modern architectural design, and agile development to ensure your software is future-ready.</p>

            <div class="benefits">
                <div style="background: #fff; padding: 25px; border-radius: 14px; border: 1px solid #e5e7eb;">
                    <h4 style="margin-top: 0; color: #16a34a;">Development Benefits</h4>
                    <ul style="padding-left: 20px; color: #4b5563; font-size: 15px; line-height: 1.8;">
                        <li>Custom Business Logic Integration</li>
                        <li>High-Performance Database Design</li>
                        <li>Seamless API Connectivity</li>
                        <li>Post-Launch Technical Support</li>
                    </ul>
                </div>
                <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=2070" alt="Coding" style="height: 100%; object-fit: cover; margin-bottom: 0;">
            </div>

            <div class="faq-section" style="margin-top: 50px;">
                <h3>Software Development FAQ</h3>
                
                <div class="faq-item">
                    <div class="faq-header" onclick="let b = this.nextElementSibling; b.style.display = (b.style.display === 'block' ? 'none' : 'block');">
                        What is your development process? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body">
                        Our process includes Analysis, Planning, UI/UX Design, Development, Testing, and Deployment. We follow Agile methodology for better transparency.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-header" onclick="let b = this.nextElementSibling; b.style.display = (b.style.display === 'block' ? 'none' : 'block');">
                        Do you provide software maintenance? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body">
                        Yes, we offer monthly and yearly maintenance packages to keep your software secure, updated, and running at peak performance.
                    </div>
                </div>
                
            </div>
        </main>
        <!-- Main Content End -->
    </div>

    <!-- Development Journey Section Start -->
    <section class="development-journey" style="margin-top: 80px;">
        <div class="service-inner">

            <h3 class="section-title" data-aos="fade-up">
                Our Development Journey
            </h3>

            <div class="journey-container">

                <div class="journey-box" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-circle">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h4>Analysis & Discovery</h4>
                    <p>In-depth research to align with your vision and project scope.</p>
                </div>

                <div class="journey-box" data-aos="zoom-in" data-aos-delay="200">
                    <div class="icon-circle">
                        <i class="fa-solid fa-pen-nib"></i>
                    </div>
                    <h4>Design & Architecture</h4>
                    <p>Crafting intuitive UI/UX and robust system blueprints.</p>
                </div>

                <div class="journey-box" data-aos="zoom-in" data-aos-delay="300">
                    <div class="icon-circle">
                        <i class="fa-solid fa-code"></i>
                    </div>
                    <h4>Agile Development</h4>
                    <p>Building with clean code in iterative, high-speed sprints.</p>
                </div>

                <div class="journey-box" data-aos="zoom-in" data-aos-delay="400">
                    <div class="icon-circle">
                        <i class="fa-solid fa-vial-circle-check"></i>
                    </div>
                    <h4>Testing & Deployment</h4>
                    <p>Rigorous quality checks followed by a seamless market launch.</p>
                </div>

            </div>
        </div>
    </section>
    <!-- Development Journey Section End -->

    <!-- Technology Arsenal Section Start -->
    <section class="tech-arsenal-section">
        <div class="service-inner">

            <div class="tech-arsenal-card" data-aos="fade-up">
                <h3>Our Technology Arsenal</h3>
                <div class="tech-grid">
                    <div class="tech-item"><i class="fa-brands fa-js"></i><span>JavaScript</span></div>
                    <div class="tech-item"><i class="fa-brands fa-php"></i><span>PHP Core</span></div>
                    <div class="tech-item"><i class="fa-brands fa-react"></i><span>React.js</span></div>
                    <div class="tech-item"><i class="fa-brands fa-node-js"></i><span>Node.js</span></div>
                    <div class="tech-item"><i class="fa-brands fa-laravel"></i><span>Laravel</span></div>
                    <div class="tech-item"><i class="fa-brands fa-python"></i><span>Python</span></div>
                    <div class="tech-item"><i class="fa-brands fa-aws"></i><span>AWS Cloud</span></div>
                    <div class="tech-item"><i class="fa-brands fa-docker"></i><span>Docker</span></div>
                </div>
            </div>

        </div>
    </section>
    <!-- Technology Arsenal Section End -->
</div>
<!-- Software Service Page End -->

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
      duration: 1000,
      once: true,
    });
  });
</script>

<?php include 'includes/footer.php'; ?>