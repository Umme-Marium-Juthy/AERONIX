<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* ================= BASE & LAYOUT ================= */
.software-service-page {
    font-family: 'Inter', sans-serif;
    background: #f7f9fc;
    color: #1f2937;
    overflow-x: hidden;
}

/* HERO Section Start*/
.software-service-page .service-hero {
    background: linear-gradient(120deg, rgba(15,23,42,.9), rgba(22,163,74,.85)),
                url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');
    background-size: cover; background-position: center;
    padding: 110px 20px; text-align: center; color: #fff;
}
.software-service-page .service-hero h1 { font-size: 46px; font-weight: 800; margin-bottom: 10px; }

    .breadcrumb {
      background: transparent;
      display: flex;
      justify-content: center;
      list-style: none;
    }

/* WRAPPER */
.software-service-page .service-wrapper {
    max-width: 1200px; margin: 80px auto; padding: 0 20px;
    display: grid; grid-template-columns: 320px 1fr; gap: 40px;
}

/* SIDEBAR CARD */
.software-service-page .sidebar-card {
    background: #fff; padding: 28px; border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0,0,0,.06); margin-bottom: 30px;
}
.software-service-page .service-links a {
    display: flex; justify-content: space-between; padding: 14px 16px;
    border-radius: 8px; text-decoration: none; color: #111827;
    font-weight: 600; margin-bottom: 10px; background: #f1f5f9; transition: .25s;
}
.software-service-page .service-links {
    padding: 0;
}
.software-service-page .service-links li {
    list-style: none !important;
}
.software-service-page .service-links a.active, .software-service-page .service-links a:hover {
    background: #16a34a; color: #fff;
}

/* HELP BOX */
.software-service-page .help-box {
    background: linear-gradient(135deg,#16a34a,#22c55e);
    color: #fff; padding: 40px 30px; border-radius: 16px; text-align: center;
}
.software-service-page .help-box .svg-inline--fa {
   font-size: 40px;
}
/* Help Box Text */
.help-box p {
    color: #ffffff !important; 
    opacity: 0.9 !important;   
    font-size: 15px !important;
    margin-bottom: 10px !important;
    font-weight: 400 !important;
}

/* Help Box Phone Number */
.help-box h2 {
    color: #ffffff !important;
    font-weight: 700 !important;
    margin-top: 5px !important;
}

/* MAIN CONTENT */
.software-service-page .service-main img {
     width: 100%;
     border-radius: 16px;
     margin-bottom: 25px;
     }
.software-service-page .service-main h2 {
     font-size: 30px; 
    }

.service-main h2 {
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

.service-main p {
    color: #4b5563 !important;
    opacity: 1 !important;
    line-height: 1.6 !important; 
    font-size: 16px !important;
}

.software-service-page .benefits, .software-service-page .image-grid {
    display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin: 40px 0;
}

/* FAQ */
.software-service-page .faq-item { 
    background: #fff; 
    border-radius: 10px; 
    margin-bottom: 12px; 
    box-shadow: 0 8px 20px rgba(0,0,0,.05); 
}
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

/* ================= ATOM SCOPED SECTION ================= */
.atom-software-scoped {
    font-family: 'Poppins', sans-serif !important;
    background-color: #ffffff !important;
    width: 100% !important;
    clear: both !important;
    position: relative;
    padding-top: 50px;
}

.as-client-section { padding: 60px 0; text-align: center; }
.as-client-grid { display: flex; justify-content: center; gap: 60px; flex-wrap: wrap; margin-top: 40px; opacity: 0.6; }
.as-client-grid img { width: 120px; filter: grayscale(1); transition: 0.3s; }
.as-client-grid img:hover { filter: grayscale(0); opacity: 1; }

/* TIMELINE SECTION */
.as-exp-section { padding: 100px 0; background: #ffffff !important; }
.as-timeline { position: relative; max-width: 1100px; margin: 80px auto; }
.as-timeline::before {
    content: ''; position: absolute; left: 50%; transform: translateX(-50%);
    top: 0; width: 2px; height: 100%; background: #e2e8f0 !important;
}

.as-row { display: flex; align-items: center; margin-bottom: 90px; position: relative; z-index: 2; }
.as-brand { flex: 1; display: flex; justify-content: flex-end; padding-right: 80px; position: relative; }
.as-brand img { width: 140px; filter: grayscale(1); opacity: .75; }
.as-brand::after { content: ''; position: absolute; right: 0; top: 50%; width: 60px; height: 2px; background: #e2e8f0 !important; }

.as-dot { width: 18px; height: 18px; background: #fff !important; border: 2px solid #cbd5e1 !important; border-radius: 50%; z-index: 10; flex-shrink: 0; }

.as-info { flex: 1; padding-left: 50px; text-align: left !important; position: relative; }
.as-info::before { content: '▶'; position: absolute; left: 20px; top: 6px; color: #5a49f8; font-size: 14px; }

.as-info h3 { font-size: 22px !important; color: #5a49f8 !important; font-weight: 700 !important; margin: 0 0 10px 0 !important; }
.as-info p { color: #334155 !important; font-size: 16px !important; margin: 0 !important; line-height: 1.7 !important; }

/* STATS SECTION */
.as-stats-wrap { position: relative; padding: 60px 0 140px; background: #fff !important; }
.as-stats-wrap::after {
    content: ""; position: absolute; bottom: 0; left: 0; width: 100%; height: 280px;
    background: #5a49f8 !important; clip-path: polygon(0 35%, 100% 0, 100% 100%, 0% 100%);
}
.as-card {
    position: relative; z-index: 5; background: #fff !important; max-width: 1140px;
    margin: 0 auto; padding: 60px 40px; border-radius: 12px;
    box-shadow: 0 25px 60px rgba(0,0,0,0.1); display: flex; justify-content: space-around; flex-wrap: wrap; gap: 30px;
}
.as-stat-item h2 { font-size: 48px !important; color: #5a49f8 !important; font-weight: 700 !important; margin: 0 !important; }
.as-stat-item p { margin: 0 !important; font-weight: 600; color: #475569 !important; }

/* --- Scoped Wrapper --- */
    .atom-software-scoped {
        font-family: 'Poppins', sans-serif !important;
        background-color: #ffffff !important;
        color: #333 !important;
        line-height: 1.6 !important;
        width: 100% !important;
        overflow-x: hidden !important;
    }

    .atom-software-scoped h2, 
    .atom-software-scoped h3, 
    .atom-software-scoped p {
        text-align: left !important;
        text-transform: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .atom-software-scoped .text-center {
        text-align: center !important;
    }

/*Our Web Development Process*/
.wd-process-section .section-title, 
.wd-tech-section .section-title {
    text-align: center !important; 
    width: 100%;
    margin-left: auto;
    margin-right: auto;
    display: block;
    background: none !important;
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important;
    opacity: 1 !important;
}


.section-subtitle {
    text-align: center !important;
    display: block;
    margin: 10px auto 50px;
}
/* --- Process Roadmap --- */
.process-roadmap {
  display: flex;
  justify-content: space-between;
  position: relative;
  margin-top: 50px;
}
.process-roadmap::before {
  content: '';
  position: absolute;
  top: 25px;
  left: 0;
  width: 100%;
  height: 2px;
  background: #e2e8f0;
  z-index: 1;
}
.roadmap-item {
  position: relative;
  z-index: 2;
  text-align: center;
  flex: 1;
}
.roadmap-number {
  width: 50px;
  height: 50px;
  background: #5a49f8;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-weight: bold;
  box-shadow: 0 0 0 8px #fff;
}

/* --- Tech Tags --- */
.tech-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  justify-content: center;
  margin-top: 30px;
}
.tech-tag {
  padding: 10px 25px;
  background: #f1f5f9;
  border-radius: 50px;
  font-weight: 600;
  color: #475569;
  transition: 0.3s;
  border: 1px solid transparent;
}
.tech-tag:hover {
  background: #fff;
  border-color: #5a49f8;
  color: #5a49f8;
  transform: translateY(-3px);
}

/* --- Why Choose Us Flex --- */
.why-flex {
  display: flex;
  align-items: center;
  gap: 50px;
  padding: 80px 0;
}

.wd-why-section .container.why-flex {
    padding-left: 80px;
    justify-content: center; 
}
.why-image img {
  width: 100%;
  border-radius: 20px;
  box-shadow: 20px 20px 60px rgba(0,0,0,0.05);
}
.why-content { flex: 1; padding-left: 40px; }
.left-align { text-align: left !important; margin-bottom: 25px; margin-left: 0 !important; }
.fancy-list { list-style: none; padding: 0; }
.fancy-list li {
  margin-bottom: 15px;
  font-size: 18px;
  display: flex;
  align-items: center;
  gap: 15px;
}
.fancy-list li i, 
.fancy-list li svg { 
    color: #16a34a !important; 
    font-size: 20px;
    width: 24px; 
    display: inline-flex;
    justify-content: center;
    align-items: center;
}

/* ================= COMPLETE RESPONSIVE ================= */

@media (max-width: 1024px) {
    .software-service-page .service-wrapper {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .as-timeline {
        padding: 0 20px;
    }
}

@media (max-width: 768px) {
    /* HERO Section */
    .software-service-page .service-hero {
        padding: 70px 20px;
    }
    .software-service-page .service-hero h1 {
        font-size: 32px;
    }

    /* Roadmap (Step by Step) */
    .process-roadmap {
        flex-direction: column;
        align-items: center;
        gap: 40px;
    }
    .process-roadmap::before {
        display: none; 
    }
    .roadmap-item {
        width: 100%;
    }

    /* Benefits & Image Grid */
    .software-service-page .benefits, 
    .software-service-page .image-grid {
        grid-template-columns: 1fr; 
    }

    /* Why Choose Us Section */
    .wd-why-section .container.why-flex {
        padding-left: 15px !important; 
        padding-right: 15px !important;
        flex-direction: column !important; 
        text-align: center !important;
        width: 100% !important;
    }
    .why-content {
        padding-left: 0 !important;
        margin: 0 auto !important;
        width: 100% !important;
    }
    .software-service-page .wd-why-section .why-content h2,
    .left-align {
        text-align: center !important;
        margin-left: auto !important;
        margin-right: auto !important;
    }
    .fancy-list {
        display: inline-block; 
        text-align: left !important;
        margin: 0 auto !important;
    }

    .fancy-list li {
        justify-content: flex-start; 
        font-size: 16px;
    }
    .why-image {
        width: 100% !important;
        margin-top: 30px;
    }

    .why-image img {
        max-width: 100%;
        height: auto;
    }

    /* Stats Card (The Floating Card) */
    .as-card {
        padding: 30px 20px;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    .as-stat-item h2 {
        font-size: 36px !important;
    }

    /* Timeline (Experience) Section  */
    .as-row {
        flex-direction: column;
        align-items: flex-start;
        margin-bottom: 50px;
    }
    .as-timeline::before {
        left: 20px;
    }
    .as-brand {
        padding-left: 50px;
        justify-content: flex-start;
        margin-bottom: 10px;
    }
    .as-info {
        padding-left: 50px;
    }
    .as-dot {
        position: absolute;
        left: 11px;
        top: 10px;
    }
}

@media (max-width: 480px) {
    .software-service-page .service-hero h1 {
        font-size: 26px;
    }
    .as-client-grid {
        gap: 30px;
    }
    .as-client-grid img {
        width: 90px;
    }
    .tech-tag {
        padding: 8px 15px;
        font-size: 13px;
    }
}
</style>

<!-- Web Development Page Start -->
<div class="software-service-page">

    <!-- HERO Section Start-->
    <section class="service-hero">
        <h1>Web Development</h1>
        <div class="breadcrumb">Home &nbsp;›&nbsp; Services &nbsp;›&nbsp; Web Development</div>
    </section>
    <!-- HERO Section End-->

    <!-- SERVICE WRAPPER START -->
    <div class="service-wrapper">
        <aside>
            <div class="sidebar-card">
                <div class="sidebar-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; border-left: 4px solid #16a34a; padding-left: 15px;">All Services</div>
                <ul class="service-links">
                    <li><a href="software-development.php">Software Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cloud-solutions.php">Cloud Solutions ...</a></li>
                    <li><a class="active" href="web-development.php">Web Development ...</a></li>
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

            <div class="help-box" style="margin-bottom: 30px !important;">
                <i class="fa-solid fa-headset"></i>
                <h3>Need Help?</h3>
                <p>Our tech support team is available 24/7</p>
                <h2>+208-555-0112</h2>
            </div>
            
            <div class="side-info" style="background: #fff; padding: 25px;margin-top: 30px !important; border-radius: 14px; border-top: 4px solid #16a34a; box-shadow: 0 12px 30px rgba(0,0,0,.06); margin-bottom: 30px;">
                <h4 style="color: #111827; margin-bottom: 15px; font-weight: 700; font-size: 18px;">Why Choose Aeronix?</h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #4b5563;">
                        <i class="fa-solid fa-shield-halved" style="color: #16a34a; margin-top: 3px;"></i>
                        <span><strong>Data Privacy:</strong> 100% encrypted and secure storage.</span>
                    </li>
                    <li style="margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #4b5563;">
                        <i class="fa-solid fa-gauge-high" style="color: #16a34a; margin-top: 3px;"></i>
                        <span><strong>High Speed:</strong> Optimized for low latency.</span>
                    </li>
                    <li style="margin-bottom: 0; display: flex; align-items: flex-start; gap: 10px; font-size: 14px; color: #4b5563;">
                        <i class="fa-solid fa-clock" style="color: #16a34a; margin-top: 3px;"></i>
                        <span><strong>24/7 Support:</strong> Always available.</span>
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
        <main class="service-main">
            <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085" alt="Web Development">
              <h2>Custom Web Applications & E-commerce</h2>
              <p>We specialize in building high-performance, scalable web solutions that drive business growth. From complex enterprise systems to intuitive e-commerce platforms, our team uses the latest frameworks like React, Node.js, and PHP to deliver seamless digital experiences.</p>

            <div class="main-details">
                <div class="benefits" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 50px;">
                    <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">
                       <h4 style="margin-top:0;">Web Development Benefits</h4>
                        <ul style="padding-left: 20px;">
                          <li style="margin-bottom: 8px;">Responsive & Mobile-First Design</li>
                          <li style="margin-bottom: 8px;">SEO Optimized Architecture</li>
                          <li style="margin-bottom: 0;">Secure API & Database Integration</li>
                        </ul>
                    </div>
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f" alt="coding" style="margin-bottom:0; height: 100%; object-fit: cover; border-radius: 12px;">
                </div>

                <div class="faq-section"style="margin-top: 100px !important;">
                    <h3 style="margin-top: 0; font-size: 26px;">Web Development FAQ</h3>
                    <div class="faq-item" style="border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; background: #fff;">
                        <div class="faq-header" style="padding: 18px 20px; font-weight: 700; cursor: pointer; display: flex; justify-content: space-between; align-items: center;" onclick="let body = this.nextElementSibling; body.style.display = (body.style.display === 'block' ? 'none' : 'block');">
                         How long does it take to build a website? <i class="fa-solid fa-plus"></i>
                        </div>
                        <div class="faq-body" style="padding: 0 20px 20px; display: none; color: #475569; font-size: 15px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                         A basic website takes 2-4 weeks, while complex e-commerce or custom web apps can take 8-12 weeks depending on features.
                        </div>
                    </div>

                    <div class="faq-item" style="border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; background: #fff;">
                        <div class="faq-header" style="padding: 18px 20px; font-weight: 700; cursor: pointer; display: flex; justify-content: space-between; align-items: center;" onclick="let body = this.nextElementSibling; body.style.display = (body.style.display === 'block' ? 'none' : 'block');">
                          Do you provide maintenance after launch? <i class="fa-solid fa-plus"></i>
                        </div>
                        <div class="faq-body" style="padding: 0 20px 20px; display: none; color: #475569; font-size: 15px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                          Yes, we provide ongoing support, security updates, and performance monitoring to ensure your site runs smoothly.
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Service Wrapper End-->

    <!-- Our Web Development Process Start-->
    <section class="wd-process-section">
        <div class="container">
          <h2 class="section-title">Our Development Journey</h2>
            <div class="process-roadmap">
                <div class="roadmap-item">
                  <div class="roadmap-number">01</div>
                    <div class="roadmap-content">
                      <h4>Planning</h4>
                      <p>Discovery & strategy planning.</p>
                    </div>
                </div>
                <div class="roadmap-item">
                  <div class="roadmap-number">02</div>
                    <div class="roadmap-content">
                      <h4>Design</h4>
                      <p>UI/UX Prototyping & Figma.</p>
                    </div>
                </div>
                <div class="roadmap-item">
                   <div class="roadmap-number">03</div>
                    <div class="roadmap-content">
                      <h4>Coding</h4>
                      <p>Clean & scalable development.</p>
                    </div>
                </div>
                <div class="roadmap-item">
                  <div class="roadmap-number">04</div>
                    <div class="roadmap-content">
                      <h4>Launch</h4>
                      <p>Testing & final deployment.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Our Web Development Process End-->

    <!-- Our Tech Stack Start-->
    <section class="wd-tech-section">
        <div class="container">
            <h2 class="section-title">Stack We Use</h2>
            <div class="tech-tags">
              <span class="tech-tag">HTML5</span>
              <span class="tech-tag">CSS3</span>
              <span class="tech-tag">JavaScript</span>
              <span class="tech-tag">React</span>
              <span class="tech-tag">PHP</span>
              <span class="tech-tag">MySQL</span>
              <span class="tech-tag">Git</span>
            </div>
        </div>
    </section>
    <!-- Our Tech Stack End-->

    <!-- Why Partner With Us Section Start-->
    <section class="wd-why-section">
        <div class="container why-flex">
            <div class="why-image">
              <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=500" alt="Team Work">
            </div>
            <div class="why-content">
              <h2 class="section-title left-align">Why Partner With Us?</h2>
                <ul class="fancy-list">
                 <li><i class="fa-solid fa-circle-check"></i> SEO-Friendly Architecture</li>
                 <li><i class="fa-solid fa-circle-check"></i> Ultra-Fast Loading Speed</li>
                 <li><i class="fa-solid fa-circle-check"></i> 24/7 Premium Support</li>
                 <li><i class="fa-solid fa-circle-check"></i> Secure & Scalable Infrastructure</li>
                </ul>
            </div>
        </div>
    </section>
    <!-- Why Partner With Us Section End-->
</div>
<!-- Web Development Page End -->

<?php include 'includes/footer.php'; ?>
