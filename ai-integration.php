<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* ================= AI INTEGRATION SPECIFIC STYLE ================= */
.software-service-page {
    font-family: 'Inter', sans-serif;
    background: #f8fafc;
    color: #1e293b;
    overflow-x: hidden;
}

/* HERO - AI Specific Theme */
.software-service-page .service-hero {
    background: linear-gradient(120deg, rgba(15,23,42,0.95), rgba(79, 70, 229, 0.8)),
                url('https://images.unsplash.com/photo-1677442136019-21780ecad995?q=80&w=2070');
    background-size: cover; background-position: center;
    padding: 120px 20px; text-align: center; color: #fff;
}
    .software-service-page .service-hero h1 { 
        font-size: 48px; 
        font-weight: 800; 
        margin-bottom: 15px; 
        letter-spacing: -1px; 
    }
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
    max-width: 1200px; margin: 80px auto; padding: 0 20px;
    display: grid; grid-template-columns: 320px 1fr; gap: 40px;
}

/* SIDEBAR CARD */
.software-service-page .sidebar-card {
    background: #fff; padding: 28px; border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,.04); margin-bottom: 30px;
}
.software-service-page .service-links {
    padding: 0;
}
.software-service-page .service-links li { list-style: none !important; }
.software-service-page .service-links a {
    display: flex; justify-content: space-between; padding: 14px 18px;
    border-radius: 10px; text-decoration: none; color: #334155;
    font-weight: 600; margin-bottom: 10px; background: #f1f5f9; transition: .3s;
}
.software-service-page .service-links a.active, .software-service-page .service-links a:hover {
    background: #4f46e5; color: #fff; transform: translateX(5px);
}

/* AI HELP BOX */
.software-service-page .help-box {
    background: linear-gradient(135deg,#4f46e5,#818cf8);
    color: #fff; padding: 40px 30px; border-radius: 20px; text-align: center;
    margin-bottom: 30px;
}
.help-box h3 { font-size: 22px; font-weight: 700; margin-bottom: 10px; }
.help-box p { color: #e0e7ff !important; font-size: 15px !important; margin-bottom: 20px !important; }
.help-box .call-btn { background: #fff; color: #4f46e5; padding: 10px 20px; border-radius: 50px; font-weight: 800; text-decoration: none; display: inline-block; }

/* MAIN CONTENT */
.software-service-page .service-main img { width: 100%; border-radius: 20px; margin-bottom: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); margin-bottom: 50px; }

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

.service-main p { color: #475569 !important; font-size: 17px !important; line-height: 1.8 !important; margin-bottom: 50px; }

/* PROCESS & ROADMAP */
.wd-process-section { padding: 80px 0; background: #fff; }

.software-service-page .wd-process-section .container h2{
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #30446e!important; 
    opacity: 1 !important;
    font-weight: 700 !important;
}

.section-title { text-align: center; font-size: 36px; font-weight: 800; color: #0f172a; margin-bottom: 50px; }
.process-roadmap { display: flex; justify-content: space-between; position: relative; }
.process-roadmap::before { content: ''; position: absolute; top: 25px; left: 0; width: 100%; height: 2px; background: #e2e8f0; }
.roadmap-number { width: 55px; height: 55px; background: #4f46e5; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-weight: 800; position: relative; z-index: 2; box-shadow: 0 0 0 8px #fff; }

/* ================= TECH TAGS ================= */
/* Tech Tags Wrapper */
.software-service-page .tech-tags {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 16px;
    margin-top: 30px;
}
.software-service-page .tech-tag {
    padding: 12px 26px;
    background: #ffffff;
    border-radius: 50px;
    font-weight: 600;
    color: #6366f1;
    border: 1px solid #e0e7ff;
    transition: 0.3s ease;
    font-size: 15px;
    white-space: nowrap;
}

/*.tech-tag { padding: 12px 28px; background: #fff; border-radius: 50px; font-weight: 600; color: #6366f1; border: 1px solid #e0e7ff; transition: 0.3s; }*/
.tech-tag:hover { background: #6366f1; color: #fff; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2); }

.software-service-page .wd-tech-section .container h2{
    background: none !important; 
    -webkit-background-clip: initial !important;
    background-clip: initial !important; 
    -webkit-text-fill-color: initial !important; 
    color: #30446e!important;
    opacity: 1 !important;
    font-weight: 700 !important;
}

/* FANCY LIST */
.software-service-page .wd-why-section .why-content h2{
    background: none !important; 
    -webkit-background-clip: initial !important; 
    background-clip: initial !important;
    -webkit-text-fill-color: initial !important; 
    color: #263e5f !important; 
    opacity: 1 !important;
    font-weight: 700 !important;
}

.fancy-list li { margin-bottom: 18px; font-size: 18px; display: flex; align-items: center; gap: 15px; color: #334155; font-weight: 500; }

.fancy-list li i, 
.fancy-list li svg { 
    color: #4f46e5 !important; 
    font-size: 22px;
    width: 24px; 
    display: inline-flex;
    justify-content: center;
    align-items: center;
}

/* ================= RESPONSIVE FOR Large Tablet (1200px) ================= */
@media (max-width: 1200px) {

    .software-service-page .service-wrapper {
        grid-template-columns: 280px 1fr;
        gap: 30px;
    }

    .software-service-page .service-hero h1 {
        font-size: 42px;
    }

    .section-title {
        font-size: 32px;
    }
}
/* ================= RESPONSIVE FOR Tablet (992px) ================= */
@media (max-width: 992px) {

    .software-service-page .service-wrapper {
        grid-template-columns: 1fr;
        margin: 60px auto;
    }

    .software-service-page .sidebar-card {
        margin-bottom: 20px;
    }

    .software-service-page .service-hero {
        padding: 100px 20px;
    }

    .software-service-page .service-hero h1 {
        font-size: 36px;
    }

    .service-main h2 {
        font-size: 28px !important;
    }

    .service-main p {
        font-size: 16px !important;
        margin-bottom: 35px;
    }

    .wd-process-section {
        padding: 60px 0;
    }

    .section-title {
        font-size: 28px;
        margin-bottom: 35px;
    }
    .software-service-page .tech-tag {
        padding: 10px 20px;
        font-size: 14px;
    }
}
/* ================= RESPONSIVE FOR Mobile (768px) ================= */
@media (max-width: 768px) {

    .software-service-page .service-hero {
        padding: 80px 20px;
    }

    .software-service-page .service-hero h1 {
        font-size: 28px;
        letter-spacing: 0;
    }

    .software-service-page .breadcrumb {
        font-size: 13px;
    }

    .software-service-page .help-box {
        padding: 30px 20px;
        border-radius: 16px;
    }

    .help-box h3 {
        font-size: 18px;
    }

    .help-box p {
        font-size: 14px !important;
    }

    .process-roadmap {
        flex-direction: column;
        gap: 40px;
        align-items: center;
    }

    .process-roadmap::before {
        display: none;
    }

    .roadmap-number {
        width: 45px;
        height: 45px;
        font-size: 14px;
        box-shadow: 0 0 0 6px #fff;
    }

      .software-service-page .tech-tags {
        justify-content: flex-start;
        gap: 10px;
    }

    .software-service-page .tech-tag {
        padding: 8px 26.74px;
        font-size: 13px;
    }

    .fancy-list li {
        font-size: 15px;
        gap: 10px;
    }

    .fancy-list li i,
    .fancy-list li svg {
        font-size: 18px;
    }
}
/* ================= RESPONSIVE FOR Small Mobile (480px)================= */
@media (max-width: 480px) {

    .software-service-page .service-hero h1 {
        font-size: 24px;
    }

    .service-main h2 {
        font-size: 22px !important;
    }

    .section-title {
        font-size: 22px;
    }

    .software-service-page .service-main img {
        border-radius: 14px;
    }

    .software-service-page .sidebar-card {
        padding: 20px;
    }

    .software-service-page .service-links a {
        padding: 12px 14px;
        font-size: 14px;
    }
}
</style>

<div class="software-service-page">

    <section class="service-hero">
        <h1>AI Integration Solutions</h1>
        <div class="breadcrumb">Home &nbsp;›&nbsp; Services &nbsp;›&nbsp; AI Integration</div>
    </section>

    <div class="service-wrapper">
        <aside>
            <div class="sidebar-card">
                <div class="sidebar-title" style="font-size: 20px; font-weight: 700; margin-bottom: 20px; border-left: 4px solid #4f46e5; padding-left: 15px;">Core Services</div>
                <ul class="service-links">
                    <li><a href="software-development.php">Software Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cloud-solutions.php">Cloud Solutions <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="web-development.php">Web Development <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="mobile-apps.php">Mobile Apps <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a class="active" href="ai-integration.php">AI Integration <i class="fa-solid fa-arrow-right"></i></a></li>
                    <li><a href="cyber-security.php">Cyber Security <i class="fa-solid fa-arrow-right"></i></a></li>
                </ul>
            </div>

            <div class="help-box">
                <i class="fa-solid fa-brain" style="font-size: 35px; margin-bottom: 15px;"></i>
                <h3>Need AI Power?</h3>
                <p>Automate your workflow with bespoke AI models.</p>
                <a href="tel:+2085550112" class="call-btn">+208-555-0112</a>
            </div>

             <div class="contact-card" style="background: linear-gradient(135deg, #111827, #1f2937); color: #fff; padding: 25px; border-radius: 14px; text-align: center; box-shadow: 0 12px 30px rgba(0,0,0,.1);">
                <i class="fa-solid fa-circle-question" style="font-size: 30px; margin-bottom: 10px; color: #16a34a;"></i>
                <h4 style="margin-bottom: 10px; color: #fff !important; font-size: 18px;">Still have questions?</h4>
                <p style="font-size: 13px; opacity: 0.8; margin-bottom: 15px; color: #fff !important;">We're ready to help you build your dream project.</p>
                <a href="contact.php" style="background: #16a34a; color: #fff; padding: 8px 18px; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-block; font-size: 13px;">Contact Us</a>
            </div>

        </aside>

        <main class="service-main">
            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=2070" alt="AI Technology">
            <h2>Harness the Power of Artificial Intelligence</h2>
            <p>We help businesses integrate cutting-edge AI technologies to automate processes, enhance decision-making, and create personalized user experiences. From Large Language Models (LLMs) to Computer Vision, we build intelligence into your existing software ecosystem.</p>

            <div class="benefits" style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 40px;">
                <div style="background: #fff; padding: 30px; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 10px 20px rgba(0,0,0,0.02);">
                    <h4 style="margin-top:0; color: #4f46e5; font-weight: 700;">AI Specialization</h4>
                    <ul style="padding-left: 0; list-style: none; color: #4b5563;">
                        <li style="margin-bottom: 12px;"><i class="fa-solid fa-check" style="color:#4f46e5; margin-right:8px;"></i> Custom GPT & LLM Training</li>
                        <li style="margin-bottom: 12px;"><i class="fa-solid fa-check" style="color:#4f46e5; margin-right:8px;"></i> Predictive Data Analytics</li>
                        <li style="margin-bottom: 0;"><i class="fa-solid fa-check" style="color:#4f46e5; margin-right:8px;"></i> AI Chatbot Integration</li>
                    </ul>
                </div>
                <img src="https://images.unsplash.com/photo-1591453089816-0fbb971b454c?q=80&w=2070" alt="Machine Learning" style="margin-bottom:0; height: 100%; object-fit: cover; border-radius: 16px;">
            </div>
        </main>
    </div>

    <section class="wd-process-section">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <h2 class="section-title">AI Implementation Journey</h2>
            <div class="process-roadmap">
                <div class="roadmap-item" style="text-align:center; flex:1;">
                    <div class="roadmap-number">01</div>
                    <h4 style="font-weight:700;">Data Audit</h4>
                    <p style="color:#64748b; font-size:14px;">Analyzing your data readiness.</p>
                </div>
                <div class="roadmap-item" style="text-align:center; flex:1;">
                    <div class="roadmap-number">02</div>
                    <h4 style="font-weight:700;">Model Selection</h4>
                    <p style="color:#64748b; font-size:14px;">Choosing the right AI framework.</p>
                </div>
                <div class="roadmap-item" style="text-align:center; flex:1;">
                    <div class="roadmap-number">03</div>
                    <h4 style="font-weight:700;">Integration</h4>
                    <p style="color:#64748b; font-size:14px;">Seamless API & System sync.</p>
                </div>
                <div class="roadmap-item" style="text-align:center; flex:1;">
                    <div class="roadmap-number">04</div>
                    <h4 style="font-weight:700;">Optimization</h4>
                    <p style="color:#64748b; font-size:14px;">Continuous model learning.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="wd-tech-section" style="padding: 80px 0; background: #f1f5f9;">
        <div class="container" style="text-align: center;">
            <h2 class="section-title">AI Tech Stack</h2>
            <div class="tech-tags">
                <span class="tech-tag">OpenAI / GPT-4</span>
                <span class="tech-tag">Python (PyTorch)</span>
                <span class="tech-tag">TensorFlow</span>
                <span class="tech-tag">LangChain</span>
                <span class="tech-tag">Pinecone DB</span>
                <span class="tech-tag">Hugging Face</span>
            </div>
        </div>
    </section>

    <section class="wd-why-section" style="padding: 100px 0;">
        <div class="why-flex" style="display: flex; align-items: center; gap: 60px; max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div class="why-image" style="flex:1;">
                <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?q=80&w=2070" alt="AI Why" style="width: 100%; border-radius: 24px;">
            </div>
            <div class="why-content" style="flex:1;">
                <h2 style="font-weight: 800; font-size: 36px; margin-bottom: 30px;">Why AI with AERONIX?</h2>
                <ul class="fancy-list">
                    <li><i class="fa-solid fa-bolt"></i> Real-time Predictive Insights</li>
                    <li><i class="fa-solid fa-microchip"></i> Scalable Neural Architecture</li>
                    <li><i class="fa-solid fa-shield-halved"></i> Ethical & Secure AI Handling</li>
                    <li><i class="fa-solid fa-rotate"></i> 24/7 Automated Efficiency</li>
                </ul>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>