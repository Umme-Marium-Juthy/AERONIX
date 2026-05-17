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

/* HERO */
.software-service-page .service-hero {
    background: linear-gradient(120deg, rgba(15,23,42,.9), rgba(22,163,74,.85)),
                url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');
    background-size: cover; background-position: center;
    padding: 110px 20px; text-align: center; color: #fff;
}
.software-service-page .service-hero h1 { font-size: 46px; font-weight: 800; margin-bottom: 10px; }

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
/* SIDEBAR CARD Styling */
.software-service-page .sidebar-card {
    background: #ffffff;
    padding: 28px;
    border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
    margin-bottom: 30px;
}

.software-service-page .service-links {
    list-style: none !important;
         padding: 0;
}

.software-service-page .service-links li a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 16px;
    border-radius: 8px;
    text-decoration: none;
    color: #111827;
    font-weight: 600;
    margin-bottom: 10px;
    background: #f1f5f9;
    transition: all 0.3s ease;
}

.software-service-page .service-links li a.active, 
.software-service-page .service-links li a:hover {
    background: #16a34a;
    color: #ffffff !important;
}
/* HELP BOX */
.software-service-page .help-box {
    background: linear-gradient(135deg,#16a34a,#22c55e);
    color: #fff; padding: 40px 30px; border-radius: 16px; text-align: center;

}
.software-service-page .help-box .svg-inline--fa {
   font-size: 40px;
}

/* Help Box text */
.help-box p {
    color: #ffffff !important; 
    opacity: 0.9 !important;   
    font-size: 15px !important;
    margin-bottom: 10px !important;
    font-weight: 400 !important;
}

/* Help Box phone number */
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
/* MAIN CONTENT TITLE AND TEXT */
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

/* --- Scoped Wrapper: For save global styles --- */
    .atom-software-scoped {
        font-family: 'Poppins', sans-serif !important;
        background-color: #ffffff !important;
        color: #333 !important;
        line-height: 1.6 !important;
        width: 100% !important;
        overflow-x: hidden !important;
    }

    /*If there are any global styles that need to be overridden */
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

    /* --- Client Section --- */
    .as-client-section { padding: 80px 0; background: #fff !important; }
    
.as-client-section h2 {
    background: none !important; 
    -webkit-background-clip: initial !important;
    background-clip: initial !important; 
    -webkit-text-fill-color: initial !important; 
    color: #5a49f8 !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
    display: block !important;
    text-align: center !important;
}
    .as-client-grid {
        display: flex; justify-content: center; align-items: center;
        flex-wrap: wrap; gap: 60px; opacity: 0.5; margin-top: 40px;
    }
    .as-client-grid img { width: 130px; filter: grayscale(1); transition: 0.3s; }
    .as-client-grid img:hover { filter: grayscale(0); opacity: 1; }

   /* ===============================
   EXPERIENCE SECTION – START
================================ */

.as-exp-section{
  padding:100px 0;
  background:#fff;
}

/* Timeline wrapper */
.as-timeline{
  position: relative;
  max-width: 1200px;
  margin: 80px auto;
  transform: translateX(-100px);
}

/* Center vertical line */
.as-timeline::before{
  content:'';
  position:absolute;
  left:50%;
  top:0;
  transform:translateX(-50%);
  width:2px;
  height:100%;
  background:#e2e8f0;
}

/* Row */
.as-row{
  display: flex;
  align-items: center;
  position: relative;
  margin-bottom: 80px;
}

/* BRAND (LEFT SIDE) */
.as-brand{
  width: 50%;
  display: flex;
  justify-content: flex-end;
  padding-right: 70px;
  position: relative;
}

.as-brand img{
  width: 140px;
  filter: brightness(0) invert(0.5);
  opacity: .35;
  transition: opacity .3s ease, transform .3s ease;
}

/* Horizontal line from logo to dot */
.as-brand::after{
  content: "";
  position: absolute;
  right: 0;
  width: 60px;
  height: 1.5px;
  background: #e2e8f0;
  top: 50%;
  transform: translateY(-50%);
}

/* DOT (CENTER) */
.as-dot{
  width:14px;
  height:14px;
  background:#fff;
  border:2px solid #e2e8f0;
  border-radius:50%;
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  z-index: 2;
}

/* INFO (RIGHT SIDE) */
    .as-info{
        width: 50%;
        padding-left: 70px;
        text-align: left;
    }

/* Hover effects */
    .as-row:hover .as-dot{
        background:#5a49f8;
         border-color:#5a49f8;
    }
    .as-row:hover .as-brand img{
        filter: none; 
        opacity: 1;
        transform: scale(1.05);
    }
    .as-row:hover .as-dot {
        border-color: #5a49f8;
        background: #5a49f8;
    }
/* Arrow icon */
    .as-info::before{
        content:'▶';
        position:absolute;
        left:15px;          
        top:6px;
        color:#5a49f8;
        font-size:14px;
    }

/* Date */
    .as-info .exp-date{
        color:#64748b !important;
        font-weight:600 !important;
        display:block;
        margin-bottom:6px;
        opacity:1 !important;
    }

/* Role */
    .as-info h3{
        font-size:22px !important;
        color:#5a49f8 !important;
        font-weight:700 !important;
        margin-bottom:10px !important;
        text-transform:uppercase;
        opacity:1 !important;
    }
/* Description */
    .as-info p{
        color:#0f172a !important; 
        font-size:16px !important;
        line-height:1.7 !important;
        opacity:1 !important;
    }
/* 🔥 Global opacity / bg override protection */
    .as-exp-section *{opacity:1 !important;}

/* Experience Section- Title */
    .as-exp-section h2, 
    .as-exp-section h3 {
        background: none !important;           
        -webkit-background-clip: initial !important; 
        background-clip: initial !important;
        -webkit-text-fill-color: initial !important; 
        opacity: 1 !important;                  
        display: block !important;
    }

/* (OUR WORK EXPERIENCE) */
    .as-exp-section h2 {color: #5a49f8 !important;}
    .as-exp-section h3 {font-size: 20px !important; margin-top: 5px !important;}

    /* --- Stats Floating Card --- */
    .as-stats-wrap { position: relative; padding: 60px 0 140px; background: #fff !important; }
    .as-stats-wrap::after {
        content: ""; position: absolute; bottom: 0; left: 0; width: 100%; height: 280px;
        background: #5a49f8 !important; clip-path: polygon(0 35%, 100% 0, 100% 100%, 0% 100%); z-index: 1;
    }
    .as-card {
        position: relative; z-index: 5; background: #fff !important; max-width: 1140px;
        margin: 0 auto; padding: 60px 40px; border-radius: 8px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.08) !important;
        display: flex; justify-content: space-around; flex-wrap: wrap; gap: 30px;
    }
    .as-stat-item { display: flex; align-items: center; gap: 20px; min-width: 230px; }
    .as-stat-item img { width: 100px; height: auto; }

    .as-stat-item h2 {
        background: none !important; 
        -webkit-background-clip: initial !important; 
        background-clip: initial !important;
        -webkit-text-fill-color: initial !important; 
        color: #5a49f8 !important;              
        opacity: 1 !important;
        font-size: 32px !important;
        font-weight: 700 !important;
        margin: 0 !important;
    }

/* Stat Item Description */
   .as-stat-item p {
        color: #4b5563 !important;
        font-size: 14px !important;
        margin: 0 !important;
    }

/* ================= COMPLETE RESPONSIVE MASTER ================= */

@media (max-width: 1024px) {
    .software-service-page .service-wrapper {
        grid-template-columns: 1fr; 
        gap: 30px;
        margin: 40px auto;
    }
    .as-timeline {transform: translateX(0); padding: 0 20px;}
}

@media (max-width: 768px) {
    /* HERO Section */
    .software-service-page .service-hero { padding: 60px 20px; }
    .software-service-page .service-hero h1 { font-size: 28px; }

    .software-service-page .service-wrapper,
    .wd-why-section .container.why-flex,
    .as-card {
        padding-left: 20px !important;
        padding-right: 20px !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box;
    }

    /* Why Choose Us */
    .why-flex {
        flex-direction: column !important;
        text-align: center !important;
        gap: 30px;
    }
    .why-content {
        padding-left: 0 !important;
        width: 100% !important;
    }
    .why-content h2, .left-align {text-align: center !important;}
    .fancy-list li {
        justify-content: center;
        font-size: 16px;
    }

    /* Benefits & Image Grid */
    .software-service-page .benefits, 
    .software-service-page .image-grid {
        grid-template-columns: 1fr; 
        gap: 15px;
    }

    /* Timeline (Experience) Section */
    .as-timeline::before { left: 20px; transform: none; }
    .as-row { flex-direction: column; align-items: flex-start; margin-bottom: 50px; }
    .as-brand { 
        width: 100%; 
        justify-content: flex-start; 
        padding-left: 50px; 
        padding-right: 0; 
        margin-bottom: 10px;
    }
    .as-brand::after { display: none; }
    .as-info { width: 100%; padding-left: 50px; }
    .as-dot { left: 13px; transform: none; }
    .as-info::before { left: 15px; } 

    /* Stats Card (Floating Card) */
    .as-stats-wrap {padding: 40px 0 100px; overflow: hidden;}
    .as-card {
        padding: 30px 15px !important;
        flex-direction: column !important;
        align-items: center !important;
        gap: 40px !important;
        margin: 0 auto !important;  
        max-width: calc(100% - 40px) !important;
        width: 90% !important;
        left: 0 !important;
        right: 0 !important;
    }
    .as-stat-item {
        flex-direction: column !important; 
        justify-content: center !important;
        min-width: unset !important; 
        width: 100%;
        gap: 10px !important;
        margin-bottom: 30px;
    }
    .as-stat-item:last-child {margin-bottom: 0;}
    .as-stat-item img {width: 80px !important;}

    /* Typography adjustment */
    .as-stat-item h2 {font-size: 28px !important;}
    .as-stat-item p {font-size: 13px !important;}

    /* Blue background shape */
    .as-stats-wrap::after {
        height: 200px;
        clip-path: polygon(0 20%, 100% 0, 100% 100%, 0% 100%);
    }
}

@media (max-width: 480px) {
    .software-service-page .service-hero h1 { font-size: 24px; }
    .as-client-grid { gap: 30px; }
    .as-client-grid img { width: 100px; }
    .as-stat-item h2 { font-size: 28px !important; }
}

</style>

<div class="software-service-page">

    <section class="service-hero">
        <h1>Cloud Solutions</h1>
        <div class="breadcrumb">Home &nbsp;›&nbsp; Services &nbsp;›&nbsp; Cloud Solutions</div>
    </section>

    <div class="service-wrapper">
        <aside>
            <div class="sidebar-card">
                <div class="sidebar-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; border-left: 4px solid #16a34a; padding-left: 15px;">All Services</div>
                <ul class="service-links">
                    <li><a href="software-development.php">Software Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a class="active" href="#">Cloud Solutions <i class="fa-solid fa-arrow-right"></i></a></li>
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
    <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276" alt="Cloud">
    <h2>Enterprise Cloud Infrastructure</h2>
    <p>We design and deploy secure, scalable cloud systems for modern software businesses. From architecture planning to deployment and monitoring, we handle everything.</p>

        <div class="main-details">
            <div class="benefits" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 50px;">
                <div style="background: #fff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <h4 style="margin-top:0;">Benefits With Our Service</h4>
                    <ul style="padding-left: 20px;">
                        <li style="margin-bottom: 8px;">High availability & auto scaling</li>
                        <li style="margin-bottom: 8px;">Enterprise-grade security</li>
                        <li style="margin-bottom: 0;">Cost optimized cloud usage</li>
                    </ul>
                </div>
                <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174" alt="Office" style="margin-bottom:0; height: 100%; object-fit: cover; border-radius: 12px;">
            </div>

            <div class="faq-section"style="margin-top: 100px !important;">
                <h3 style="margin-top: 0; font-size: 26px;">Most Common Questions</h3>
                <div class="faq-item" style="border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; background: #fff;">
                    <div class="faq-header" style="padding: 18px 20px; font-weight: 700; cursor: pointer; display: flex; justify-content: space-between; align-items: center;" onclick="let body = this.nextElementSibling; body.style.display = (body.style.display === 'block' ? 'none' : 'block');">
                        What is included in your cloud service? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body" style="padding: 0 20px 20px; display: none; color: #475569; font-size: 15px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                        Architecture design, deployment, monitoring, security hardening and ongoing support.
                    </div>
                </div>

                <div class="faq-item" style="border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 15px; background: #fff;">
                    <div class="faq-header" style="padding: 18px 20px; font-weight: 700; cursor: pointer; display: flex; justify-content: space-between; align-items: center;" onclick="let body = this.nextElementSibling; body.style.display = (body.style.display === 'block' ? 'none' : 'block');">
                        Is my business data secure? <i class="fa-solid fa-plus"></i>
                    </div>
                    <div class="faq-body" style="padding: 0 20px 20px; display: none; color: #475569; font-size: 15px; border-top: 1px solid #f1f5f9; padding-top: 15px;">
                        Yes. We use encrypted storage, firewalls, IAM policies and continuous monitoring.
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>


    </div> </div> <div class="atom-software-scoped">
    <section class="as-client-section">
        <div class="container">
            <h2 class="text-center" style="color:#5a49f8; font-size: 36px; font-weight: 700;">OUR LATEST CLIENTS</h2>
            <div class="as-client-grid">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2f/Google_2015_logo.svg/2560px-Google_2015_logo.svg.png" alt="Google">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a9/Amazon_logo.svg/2560px-Amazon_logo.svg.png" alt="Amazon">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Netflix_2015_logo.svg/2560px-Netflix_2015_logo.svg.png" alt="Netflix">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b9/Slack_Technologies_Logo.svg/2560px-Slack_Technologies_Logo.svg.png" alt="Slack">
                <img src="https://upload.wikimedia.org/wikipedia/commons/b/ba/Stripe_Logo%2C_revised_2016.svg" alt="Stripe">
            </div>
        </div>
    </section>

    <section class="as-exp-section">
        <div class="container">
            <h2 class="text-center" style="color:#5a49f8; font-size: 40px; font-weight: 700;">OUR WORK EXPERIENCE</h2>
            <p class="text-center" style="font-size: 18px; color: #475569; margin-top: 10px !important;">Here's what I did before freelancing</p>

            <div class="as-timeline">
                <div class="as-row">
                    <div class="as-brand"><img src="https://themewagon.github.io/atom/assets/img/logo-spotify.svg" alt="Spotify"></div>
                    <div class="as-dot"></div>
                    <div class="as-info">
                        <span class="exp-date">Apr 2015 - Mar 2018</span>
                        <h3>FRONTEND DEVELOPER</h3>
                        <p>Extensive experience in developing modern UI/UX designs and building highly interactive user interfaces.</p>
                    </div>
                </div>

                <div class="as-row">
                    <div class="as-brand"><img src="https://themewagon.github.io/atom/assets/img/logo-microsoft.svg" alt="Microsoft"></div>
                    <div class="as-dot"></div>
                    <div class="as-info">
                        <span class="exp-date">Mar 2018 - Sep 2019</span>
                        <h3>SOFTWARE ENGINEER</h3>
                        <p>Specialized in enterprise-level application development, focusing on backend efficiency and scalable system architecture.</p>
                    </div>
                </div>

                <div class="as-row">
                    <div class="as-brand"><img src="https://themewagon.github.io/atom/assets/img/logo-fedex.svg" alt="FedEx"></div>
                    <div class="as-dot"></div>
                    <div class="as-info">
                        <span class="exp-date">Oct 2019 - Feb 2021</span>
                        <h3>DEVOPS ENGINEER</h3>
                        <p>Expertise in managing cloud infrastructure, maintaining system reliability, and implementing CI/CD pipelines.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="as-stats-wrap">
        <div class="as-card">
            <div class="as-stat-item">
                <img src="https://themewagon.github.io/atom/assets/img/icon-project.svg" alt="">
                <div><h2>12</h2><p>Finished Projects</p></div>
            </div>
            <div class="as-stat-item">
                <img src="https://themewagon.github.io/atom/assets/img/icon-award.svg" alt="">
                <div><h2>3</h2><p>Awards Won</p></div>
            </div>
            <div class="as-stat-item">
                <img src="https://themewagon.github.io/atom/assets/img/icon-happy.svg" alt="">
                <div><h2>8</h2><p>Happy Clients</p></div>
            </div>
            <div class="as-stat-item">
                <img src="https://themewagon.github.io/atom/assets/img/icon-puzzle.svg" alt="">
                <div><h2>99</h2><p>Bugs Fixed</p></div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
