<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
/* ===============================
   CYBER SECURITY PAGE (SAFE SCOPE)
=================================*/

.software-service-page {
    width: 100%;
    background: #f8fafc;
    font-family: 'Inter', sans-serif;
}

/* Prevent global interference */
.software-service-page h1,
.software-service-page h2,
.software-service-page h3,
.software-service-page h4,
.software-service-page p,
.software-service-page ul,
.software-service-page li,
.software-service-page a {
    margin: 0;
    padding: 0;
}

  .software-service-page p,
  .software-service-page h1,
  .software-service-page h2,
  .software-service-page h3,
  .software-service-page h4,
  .software-service-page li,
  .software-service-page span {
    color: #1f2937;
  }

  /* ================= HERO ================= */
    .software-service-page .service-hero {
      background: linear-gradient(120deg, rgba(15,23,42,0.95), rgba(185,28,28,0.7)),
                url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070');
      background-size: cover;
      background-position: center;
      padding: 110px 20px;
      text-align: center;
   }

    .software-service-page .service-hero h1 {
      font-size: 46px;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 10px;
    }
    .breadcrumb {
      background: transparent;
      display: flex;
      justify-content: center;
      list-style: none;
    }

  /* ================= LAYOUT ================= */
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
      background: #ffffff;
      padding: 28px;
      border-radius: 14px;
      box-shadow: 0 12px 30px rgba(0,0,0,.06);
      margin-bottom: 30px;
    }

    .software-service-page .service-links {
      list-style: none;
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
    transition: 0.3s ease;
}

    .software-service-page .service-links a:hover,
    .software-service-page .service-links a.active {
      background: #b91c1c;
      color: #ffffff;
    }

/* ================= HELP BOX ================= */

.software-service-page .help-box {
    background: linear-gradient(135deg, #b91c1c, #7f1d1d);
    padding: 40px 30px;
    border-radius: 16px;
    text-align: center;
    color: #ffffff;
}

    .software-service-page .help-box p {
      color: #f5eeee;
      font-size: 15px;
      margin-bottom: 10px;
    }

    .software-service-page .help-box h2{
      color: #ede8e8 !important;
    }
    .software-service-page .help-box h3{
      color: #ede9e9 !important;
    }

    .help-box svg, 
    .help-box .fa-user-shield {
      fill: #fdfcfc; 
      color: #fffcfc !important;
      transition: transform 0.3s ease;
      margin: auto;
    }

    .help-box:hover svg {
      transform: scale(1.1);
      fill: #41a4f1;
      color: #2faef7;
    }
   /* Contact Card */
    .software-service-page .service-wrapper .contact-card a:hover{
      background: linear-gradient(135deg, #b91c1c, #7f1d1d) !important;;
    }

    /* ================= MAIN CONTENT ================= */
    .software-service-page .service-main img {
      width: 100%;
      border-radius: 16px;
      margin-bottom: 30px;
      box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

.service-main h2 {
    color: #30446e !important; 
    font-size: 34px !important;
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
    line-height: 1.8;
    color: #4b5563;
    margin-bottom: 15px;
}

/* ================= BENEFITS GRID ================= */

.software-service-page .benefits {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin: 40px 0;
}

.software-service-page .benefits img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 16px;
}

/* ================= FAQ ================= */

.software-service-page .faq-item {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    margin-bottom: 15px;
    overflow: hidden;
}

.software-service-page .faq-header {
    padding: 15px 20px;
    font-weight: 600;
    cursor: pointer;
    background: #ffffff;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.software-service-page .faq-body {
    display: none;
    padding: 15px 20px;
    background: #f9fafb;
    font-size: 15px;
    line-height: 1.6;
}

.faq-section h3 {
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #30446e !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
    margin-bottom: 15px;
}

/* ================= JOURNEY ================= */

.software-service-page .journey-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 50px;
    max-width: 1100px;
    margin: 70px auto 0;
}

.software-service-page .journey-box {
    position: relative;
    padding: 50px 40px;
    border-radius: 24px;
    background:
    linear-gradient(#ffffff, #ffffff) padding-box,
    linear-gradient(135deg, #3b82f6, #b91c1c) border-box;
    border: 1px solid transparent;
    transition: all 0.4s ease;
    overflow: hidden;
    text-align:center;
}
    .software-service-page .journey-box::before {
      content: "";
      position: absolute;
      inset: 0;
      opacity: 0;
      transition: 0.4s ease;
      z-index: 0;
    }
    .software-service-page .journey-box > * {
      position: relative;
      z-index: 2;
    }

    .software-service-page .journey-box:hover { transform: translateY(-12px);}

/* 1st box */
.software-service-page .journey-box:nth-child(1):hover {
    background: #fd660a;
    color: #fff;
}

/* 2nd box */
.software-service-page .journey-box:nth-child(2):hover {
    background: #f5be18;
    color: #fff;
}

/* 3rd box */
.software-service-page .journey-box:nth-child(3):hover {
    background: #14d2f5; 
    color: #fff;
}

/* 4th box */
.software-service-page .journey-box:nth-child(4):hover {
    background:  #2c44e4;
    color: #fff;
}

    .software-service-page .journey-box:hover::before {
      opacity: 1;
    }

.software-service-page .journey-box:hover h4,
.software-service-page .journey-box:hover p {
    color: #ffffff;
}
.software-service-page .icon-circle {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    background: #af1c1c;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    font-size: 26px;
    transition: 0.4s ease;
}

.software-service-page .journey-box:hover .icon-circle {
    background: rgba(252, 252, 252, 0.92);
    color: #f30a0a;
}

.software-service-page .development-journey h3{
    background: none !important; 
    -webkit-background-clip: initial !important;
    background-clip: initial !important; 
    -webkit-text-fill-color: initial !important; 
    color: #30446e !important;  
    opacity: 1 !important;
    font-weight: 700 !important;
}
/* ================= Responsive For Tablet (992px) ================= */
@media (max-width: 992px) {

    .software-service-page .journey-container {
        gap: 30px;
        margin-top: 50px;
    }

    .software-service-page .journey-box {
        padding: 40px 25px;
    }

    .software-service-page .icon-circle {
        width: 65px;
        height: 65px;
        font-size: 22px;
    }
}
/* ================= Responsive For Mobile (768px) ================= */
@media (max-width: 768px) {

    .software-service-page .journey-container {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 0 20px;
    }

    .software-service-page .journey-box {
        padding: 30px 20px;
        border-radius: 18px;
    }

    .software-service-page .development-journey h3 {
        font-size: 28px;
        margin-bottom: 30px;
        text-align: center;
    }
}

/* ================= Responsive For Small Mobile (480px) ================= */
@media (max-width: 480px) {

    .software-service-page .journey-box h4 {
        font-size: 18px;
    }

    .software-service-page .journey-box p {
        font-size: 14px;
        line-height: 1.6;
    }

    .software-service-page .icon-circle {
        width: 55px;
        height: 55px;
        font-size: 18px;
        margin-bottom: 18px;
    }
}

/* ================= DEFENSE ARSENAL SECTION ================= */

.software-service-page .tech-arsenal-section {
    background: linear-gradient(135deg, #f8fafc, #f8fafc);
    padding: 100px 0;
}

.software-service-page .tech-arsenal-card {
    max-width: 1200px;
    margin: auto;
    padding: 48px 31px;
    border-radius: 15px
}

.software-service-page .tech-arsenal-card h3 {
    text-align: center;
    font-size: 40px;
    font-weight: 800;
    color: #ffffff;
    margin-bottom: 60px;
    letter-spacing: 1px;
}

/* GRID */
.software-service-page .tech-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 30px;
}

/* CARD STYLE */
.software-service-page .tech-item {
   background: rgba(255,255,255,0.04);
    backdrop-filter: blur(10px);
    padding: 35px 20px;
    border-radius: 18px;
    text-align: center;
    transition: 0.4s ease;
    border: 1px solid rgba(255,255,255,0.06);
    position: relative;
    overflow: hidden;
}

   /* ICON */
    .software-service-page .tech-item i {
      font-size: 34px;
      margin-bottom: 15px;
      transition: 0.3s ease;
      color: #fdfdfd;
    }

    .software-service-page .tech-item span {
      display: block;
      font-weight: 600;
      color: #e2e8f0;
      font-size: 16px;
      transition: 0.4s ease;
    }

  /* HOVER EFFECT - Glow */
    .software-service-page .tech-item:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 40px rgba(0,0,0,0.5);
      border-color: #ef4444;
    }

   /* Different hover color per card */
   .software-service-page .tech-item:nth-child(1):hover { border-color: #f97316; }
   .software-service-page .tech-item:nth-child(2):hover { border-color: #22c55e; }
   .software-service-page .tech-item:nth-child(3):hover { border-color: #3b82f6; }
   .software-service-page .tech-item:nth-child(4):hover { border-color: #eab308; }
   .software-service-page .tech-item:nth-child(5):hover { border-color: #06b6d4; }
   .software-service-page .tech-item:nth-child(6):hover { border-color: #a855f7; }
   .software-service-page .tech-item:nth-child(7):hover { border-color: #ef4444; }
   .software-service-page .tech-item:nth-child(8):hover { border-color: #14b8a6; }

   /* Icon color change on hover */
    .software-service-page .tech-item:hover i {
     color: inherit;
    }

/* ================= Responsive For Tablet (992px) ================= */
@media (max-width: 992px) {

    .software-service-page .tech-arsenal-section {
        padding: 70px 20px;
    }

    .software-service-page .tech-arsenal-card h3 {
        font-size: 32px;
        margin-bottom: 40px;
    }

    .software-service-page .tech-grid {
        gap: 25px;
    }
}
/* ================= Responsive For Mobile ================= */
@media (max-width: 600px) {

    .software-service-page .tech-arsenal-card {
        padding: 30px 20px;
    }

    .software-service-page .tech-item {
        padding: 25px 15px;
    }

    .software-service-page .tech-item i {
        font-size: 26px;
    }

    .software-service-page .tech-item span {
        font-size: 14px;
    }

    .software-service-page .tech-arsenal-card h3 {
        font-size: 26px;
    }
}

/* ================= RESPONSIVE ================= */

@media (max-width: 991px) {
    .software-service-page .service-wrapper {
        grid-template-columns: 1fr;
    }

    .software-service-page .benefits {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="software-service-page">

    <section class="service-hero">
        <h1>Cyber Security Solutions</h1>
        <div class="breadcrumb" style="color: #cbd5e1; font-size: 15px;">Home &nbsp;›&nbsp; Services &nbsp;›&nbsp; Cyber Security</div>
    </section>

    <div class="service-wrapper">
        <aside>
            <div class="sidebar-card">
                <div class="sidebar-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; border-left: 4px solid #b91c1c; padding-left: 15px; color: #1f2937;">Defense Services</div>
                <ul class="service-links">
                    <li><a href="software-development.php">Software Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cloud-solutions.php">Cloud Solutions <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="web-development.php">Web Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="mobile-apps.php">Mobile Apps <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="ai-integration.php">AI Integration <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a class="active" href="cyber-security.php">Cyber Security <i class="fa-solid fa-arrow-right"></i></a></li>
                </ul>
            </div>

            <div class="help-box">
                <i class="fa-solid fa-user-shield" style="font-size: 40px; margin-bottom: 15px; display: block;"></i>
                <h3>Under Attack?</h3>
                <p>Emergency incident response team is ready to assist.</p>
                <h2>+208-555-0112</h2>
            </div>
            
            <div class="side-info" style="background: #fff; padding: 25px; margin-top: 30px; border-radius: 14px; border-top: 4px solid #b91c1c; box-shadow: 0 12px 30px rgba(0,0,0,.06);">
                <h4 style="color: #111827; margin-bottom: 15px; font-weight: 700;">Zero-Trust Policy</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 10px; font-size: 14px; display: flex; gap: 10px;">
                        <i class="fa-solid fa-lock" style="color: #b91c1c;"></i> Data Encryption
                    </li>
                    <li style="margin-bottom: 10px; font-size: 14px; display: flex; gap: 10px;">
                        <i class="fa-solid fa-mask" style="color: #b91c1c;"></i> Penetration Testing
                    </li>
                    <li style="margin-bottom: 0; font-size: 14px; display: flex; gap: 10px;">
                        <i class="fa-solid fa-eye" style="color: #b91c1c;"></i> 24/7 Monitoring
                    </li>
                </ul>
            </div>

            <div class="contact-card" style="background: linear-gradient(135deg, #354c7e, #354f73); color: #fff; padding: 25px; border-radius: 14px; text-align: center; box-shadow: 0 12px 30px rgba(0,0,0,.1); margin-top:30px;">
                <i class="fa-solid fa-circle-question" style="font-size: 30px; margin-bottom: 10px; color: #16a34a;"></i>
                <h4 style="margin-bottom: 10px; color: #fff !important; font-size: 18px;">Still have questions?</h4>
                <p style="font-size: 13px; opacity: 0.8; margin-bottom: 15px; color: #fff !important;">We're ready to help you build your dream project.</p>
                <a href="contact.php" style="background: #16a34a; color: #fff; padding: 8px 18px; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-block; font-size: 13px;">Contact Us</a>
            </div>
        </aside>

        <main class="service-main">
            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=2070" alt="Cyber Security">
            
            <h2>Proactive Threat Defense & Compliance</h2>
            <p>In an era of increasing digital threats, Aeronix provides enterprise-grade cyber security solutions. We don't just react to breaches; we build proactive shields using advanced AI monitoring, penetration testing, and zero-trust architecture to keep your data impregnable.</p>       

            <div class="benefits" style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin: 40px 0;">
                <div style="background: #fff; padding: 25px; border-radius: 14px; border: 1px solid #e5e7eb;">
                    <h4 style="margin-top: 0; color: #b91c1c;">Security Benefits</h4>
                    <ul style="padding-left: 20px; color: #4b5563; font-size: 15px; line-height: 1.8;">
                        <li>Real-time Malware Detection</li>
                        <li>DDoS Mitigation & Firewalling</li>
                        <li>Secure Data Sovereignty</li>
                        <li>Employee Security Awareness</li>
                    </ul>
                </div>
                <img src="https://media.istockphoto.com/id/2242066104/photo/online-scam-alert-and-cybersecurity-threat-concept-person-using-laptop-and-smart-phone-with.webp?a=1&b=1&s=612x612&w=0&k=20&c=0DUFCgA7el-3sOHiCddJhl65OM9BdKkoYqazsbyB2TM=" alt="Security Code" style="height: 100%; object-fit: cover; border-radius:16px;">
            </div>

            <div class="faq-section" style="margin-top: 50px;">
                <h3>Cyber Security FAQ</h3>
                <div class="faq-item">
                    <div class="faq-header" onclick="let b = this.nextElementSibling; b.style.display = (b.style.display === 'block' ? 'none' : 'block');" style="color: #1f2937;">
                        How often should we perform security audits? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body" style="color: #1f2937;">
                        We recommend a comprehensive security audit every quarter or whenever a major system update is deployed to identify new vulnerabilities.
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-header" onclick="let b = this.nextElementSibling; b.style.display = (b.style.display === 'block' ? 'none' : 'block');" style="color: #1f2937;">
                        Do you offer 24/7 incident response? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body" style="color: #1f2937;">
                        Yes, our Security Operations Center (SOC) operates 24/7 to detect, analyze, and respond to cyber incidents in real-time.
                    </div>
                </div>
            </div>
        </main>
    </div>

    <section class="development-journey">
        <div class="service-inner">
            <h3 class="section-title" data-aos="fade-up">Defense Implementation Strategy</h3>
            <div class="journey-container">
                <div class="journey-box" data-aos="zoom-in" data-aos-delay="100">
                    <div class="icon-circle"><i class="fa-solid fa-bug"></i></div>
                    <h4>Vulnerability Scan</h4>
                    <p>Deep scanning your system to find weak entry points.</p>
                </div>
                <div class="journey-box" data-aos="zoom-in" data-aos-delay="200">
                    <div class="icon-circle"><i class="fa-solid fa-shield-virus"></i></div>
                    <h4>Hardening</h4>
                    <p>Applying patches and securing server configurations.</p>
                </div>
                <div class="journey-box" data-aos="zoom-in" data-aos-delay="300">
                    <div class="icon-circle"><i class="fa-solid fa-key"></i></div>
                    <h4>Access Control</h4>
                    <p>Implementing MFA and Zero-Trust identity management.</p>
                </div>
                <div class="journey-box" data-aos="zoom-in" data-aos-delay="400">
                    <div class="icon-circle"><i class="fa-solid fa-radar"></i></div>
                    <h4>Live Monitoring</h4>
                    <p>Continuous surveillance for any anomalous behavior.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="tech-arsenal-section">
        <div class="service-inner">
            <div class="tech-arsenal-card" data-aos="fade-up" style="background: #020617;">
                <h3 style="text-align: center; margin-bottom: 40px;">Our Defense Arsenal</h3>
                <div class="tech-grid">
                    <div class="tech-item"><i class="fa-solid fa-user-ninja"></i><span>Kali Linux</span></div>
                    <div class="tech-item"><i class="fa-solid fa-vault"></i><span>HashiCorp Vault</span></div>
                    <div class="tech-item"><i class="fa-solid fa-user-check"></i><span>Okta SSO</span></div>
                    <div class="tech-item"><i class="fa-solid fa-network-wired"></i><span>Cisco Security</span></div>
                    <div class="tech-item"><i class="fa-solid fa-cloud-shield"></i><span>Cloudflare</span></div>
                    <div class="tech-item"><i class="fa-solid fa-terminal"></i><span>Wireshark</span></div>
                    <div class="tech-item"><i class="fa-solid fa-satellite-dish"></i><span>Splunk</span></div>
                    <div class="tech-item"><i class="fa-solid fa-fingerprint"></i><span>Biometrics</span></div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    AOS.init({ duration: 1000, once: true });
  });
</script>
<?php include 'includes/footer.php'; ?>