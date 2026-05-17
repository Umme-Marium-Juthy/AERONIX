<?php include 'includes/header.php'; ?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@700;800&display=swap" rel="stylesheet">

<style>
    /* Root Variables */
    :root {
        --primary: #0062ff;
        --dark: #0f172a;
        --secondary: #64748b;
        --bg-light: #f8fafc;
    }

    body { margin: 0; font-family: 'Inter', sans-serif; color: var(--dark); line-height: 1.6; }

    /* Header Styling */
    .success-stories-section .success-title {
        color: #120954 !important;
        -webkit-text-fill-color: #120954 !important;
        font-family: 'Outfit', sans-serif !important;
        font-weight: 800 !important;
        text-align: center !important;
        margin-bottom: 15px !important;
        font-size: 52px !important;
    }
    /* Success Subtitle */
    .success-stories-section .success-subtitle {
        color: #4b5563 !important;
        font-size: 18px !important;
        text-align: center !important;
        max-width: 700px;
        margin: 0 auto 60px !important;
        display: block !important;
    }

    /* Expertise Section Styles */
    .expertise-section { padding: 120px 0; background-color: #ffffff; }
    .expertise-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
    .exp-header { margin-bottom: 60px; }
    .exp-header span { color: var(--primary); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 14px; }
    .exp-header h2 { font-family: 'Outfit', sans-serif; font-size: 48px; color: #e0e4ef; margin-top: 10px; }

    .expertise-item {
        display: flex; align-items: center; justify-content: space-between;
        padding: 40px 0; border-bottom: 1px solid #e2e8f0; text-decoration: none; transition: all 0.4s ease;
    }
    .expertise-item:first-child { border-top: 1px solid #e2e8f0; }
    .expertise-item:hover { padding-left: 20px; background-color: #f8faff; }
    .exp-left { display: flex; align-items: center; gap: 40px; flex: 1; }
    .exp-number { font-family: 'Outfit', sans-serif; font-size: 18px; color: #94a3b8; font-weight: 600; }
    .software-page .expertise-section .exp-title { 
        font-family: 'Outfit',sans-serif; 
        font-size: 32px; 
        color: #e0e4ef; 
        font-weight: 700; 
        transition: 0.3s; 
    }
    .expertise-item:hover .exp-title { color: var(--primary); transform: translateX(10px); }
    .exp-desc { 
        flex: 1; 
        max-width: 400px; 
        font-size: 16px; opacity: 0.8; 
    }
    .expertise-item:hover .exp-desc{ color: #0d2952; }
    .exp-arrow { font-size: 24px; color: #cbd5e1; transition: 0.3s; transform: rotate(-45deg); }
    .expertise-item:hover .exp-arrow { color: var(--primary); transform: rotate(0deg) translateX(5px); }

    /* Portfolio Section Styles */
    .portfolio-wrapper { background-color: #f8fafc; padding: 100px 0; }
    .portfolio-wrapper.success-stories-section {
        background-color: #ffffff !important;
        padding: 100px 0;
    }
    .portfolio-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
    .portfolio-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px; }
    
    .project-card {
        position: relative; border-radius: 24px; overflow: hidden;
        background-color: #000; height: 450px; transition: transform 0.3s ease;
    }
    .project-card:hover { transform: translateY(-10px); }
    .project-card img { width: 100%; height: 100%; object-fit: cover; opacity: 0.6; transition: 0.5s; }
    .project-card:hover img { opacity: 0.4; transform: scale(1.05); }

    .project-info {
        position: absolute;
        bottom: 0;
        padding: 30px;
        color: white;
        width: 100%;
        box-sizing: border-box;
        text-align: left !important; 
        background: linear-gradient(to top, rgba(0,0,0,0.9) 20%, transparent);
    }
    .project-tag {
        display: block;
        text-align: left !important;
        color: var(--primary);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 1px;
    }
    .project-info h3 {
        margin: 10px 0 5px 0 !important;
        font-size: 26px !important;
        font-weight: 700 !important;
        font-family: 'Outfit', sans-serif !important;
        color: #ffffff !important;
        text-align: left !important;
        display: block !important;
        text-transform: none !important;
        letter-spacing: normal !important;
    }

    .project-info p {
        margin: 0 !important;
        text-align: left !important;
        opacity: 0.8;
        font-size: 14px;
        color: #ffffff !important;
    }

    /* CTA Section Styles */
    .cta-footer { background: var(--dark); padding: 80px 40px; border-radius: 40px; text-align: center; margin: 60px auto; }
    .cta-title { font-family: 'Outfit', sans-serif; font-size: clamp(32px, 5vw, 48px); color: #ffffff; margin-bottom: 15px; font-weight: 700; }
    .cta-text { font-size: 18px; color: #94a3b8; max-width: 600px; margin: 0 auto 40px; }
    .btn-contact-premium {
        display: inline-block; padding: 18px 40px; background: #ffffff; color: var(--dark) !important;
        text-decoration: none; font-weight: 700; border-radius: 14px; transition: 0.4s;
    }
    .btn-contact-premium:hover { background: var(--primary); color: #fff !important; transform: translateY(-5px); }

    @media (max-width: 768px) {
        .expertise-item { flex-direction: column; align-items: flex-start; gap: 20px; }
        .exp-left { gap: 20px; }
        .exp-title { font-size: 24px; }
        .exp-arrow { display: none; }
    }
</style>

<!-- ================= PORTFOLIO PAGE START ================= -->
<div class="software-page">
    <!-- Hero Section Start -->
    <section style="position: relative; height: 70vh; min-height: 500px; background: url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1500') center/cover no-repeat; display: flex; align-items: center; justify-content: center; border-radius: 0 0 50px 50px; margin: 0 20px; overflow: hidden;">
        <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.5);"></div>
        <div class="container" style="position: relative; z-index: 2; text-align: center; color: white;">
            <h1 style="font-size: clamp(40px, 8vw, 75px); font-weight: 900; line-height: 1.1; margin-bottom: 20px; font-family: 'Outfit';">Crafted Works, <br>Bold Results.</h1>
            <p style="font-size: 20px; max-width: 700px; margin: 0 auto; opacity: 0.9;">Showcasing creative projects that deliver impact and inspire growth.</p>
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Expertise Section Start -->
    <section class="expertise-section">
        <div class="expertise-container">
            <div class="exp-header">
                <span>Core Expertise</span>
                <h2>Solutions we provide.</h2>
            </div>
            <div class="expertise-list">
                <div class="expertise-item">
                    <div class="exp-left"><div class="exp-number">01</div><div class="exp-title">Web Applications</div></div>
                    <p class="exp-desc">Engineering robust and scalable web platforms using React, Node.js, and advanced cloud technologies.</p>
                    <div class="exp-arrow"><i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="expertise-item">
                    <div class="exp-left"><div class="exp-number">02</div><div class="exp-title">Mobile Solutions</div></div>
                    <p class="exp-desc">Creating seamless native and cross-platform mobile experiences for global iOS and Android audiences.</p>
                    <div class="exp-arrow"><i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="expertise-item">
                    <div class="exp-left"><div class="exp-number">03</div><div class="exp-title">Cloud Infrastructure</div></div>
                    <p class="exp-desc">Deploying secure AWS & Azure cloud architectures designed for 99.9% uptime and high performance.</p>
                    <div class="exp-arrow"><i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="expertise-item">
                    <div class="exp-left"><div class="exp-number">04</div><div class="exp-title">AI Integration</div></div>
                    <p class="exp-desc">Implementing intelligent automation and machine learning models to optimize business workflows.</p>
                    <div class="exp-arrow"><i class="fas fa-arrow-right"></i></div>
                </div>
            </div>
        </div>
    </section>
    <!-- Expertise Section End -->

    <!-- Portfolio Section Start -->
    <section class="portfolio-wrapper success-stories-section">
        <div class="portfolio-container">
            <h2 class="success-title">Success Stories</h2>
            <p class="success-subtitle">Transforming industries through custom-built software solutions.</p>

            <div class="portfolio-grid">
                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=800" alt="ERP System">
                    <div class="project-info">
                        <span class="project-tag">Enterprise</span>
                        <h3>Advanced ERP System</h3>
                        <p style="opacity: 0.8; font-size: 14px;">A complete supply chain management solution for large-scale operations.</p>
                    </div>
                </div>

                <div class="project-card">
                    <img src="./assets/images/portfolio/Payment Getway(portfolio).webp" alt="Fintech Gateway">
                    <div class="project-info">
                        <span class="project-tag">Fintech</span>
                        <h3>Secure Payment Gateway</h3>
                        <p style="opacity: 0.8; font-size: 14px;">Modern banking application built for secure and lightning-fast transactions.</p>
                    </div>
                </div>

                <div class="project-card">
                    <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800" alt="Healthcare Platform">
                    <div class="project-info">
                        <span class="project-tag">Healthcare</span>
                        <h3>Telemedicine Platform</h3>
                        <p style="opacity: 0.8; font-size: 14px;">Connecting doctors and patients through a seamless virtual care experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Portfolio Section End -->
    
    <!-- CTA Section Start -->
    <section class="portfolio-container">
        <div class="cta-footer">
            <h2 class="cta-title">Ready to launch your next project?</h2>
            <p class="cta-text">Our team is prepared to turn your vision into a powerful digital reality.</p>
            <div class="cta-action">
                <a href="mailto:info@company.com" class="btn-contact-premium">
                    Contact Our Team <i class="fas fa-paper-plane" style="margin-left: 8px;"></i>
                </a>
            </div>
        </div>
    </section>
    <!-- CTA Section End -->
</div>
<!-- ================= PORTFOLIO PAGE END ================= -->

<?php include 'includes/footer.php'; ?>