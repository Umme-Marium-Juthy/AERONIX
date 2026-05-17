<?php 
$path_prefix = "../"; 
include('includes/header.php'); 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
 /* ================= VARIABLES ================= */
 :root {
    --axp-primary: #2563eb;
    --axp-dark: #0f172a;
    --axp-text: #1e293b;
    --axp-muted: #64748b;
    --axp-light-bg: #f8fafc;
}

/* ================= BASE ================= */

.axp-page-wrapper {
    background: var(--axp-light-bg);
    font-family: 'Inter', sans-serif;
}

.axp-page-wrapper * {
    box-sizing: border-box;
}

/* ================= CAREERS HERO SECTION START ================= */

.axp-header {
    padding: 120px 20px 80px;
    text-align: center;
    background: linear-gradient(135deg, #1e293b, #2563eb);
    color: #ffffff;
    position: relative;
    overflow: hidden;
}

.axp-header h1 {
    font-size: clamp(2.4rem, 5vw, 3.8rem);
    font-weight: 800;
    margin-bottom: 20px;
    line-height: 1.2;
}

.axp-header p {
    max-width: 650px;
    margin: 0 auto;
    font-size: 1.1rem;
    opacity: 0.9;
    color: white !important;
}

.axp-accent {
    color: #38bdf8;
}
/* ================= CAREERS HERO SECTION END ================= */

/* ================= PERKS SECTION START ================= */

.axp-perks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 60px;
}

.axp-perk-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 40px;
    text-align: left;
    transition: 0.35s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
}

.axp-perk-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(37,99,235,0.15);
    border-color: var(--axp-primary);
}

.axp-perk-card h4{
    color: #0369a1;
}

.axp-icon-box {
    width: 60px;
    height: 60px;
    background: var(--axp-primary);
    color: white;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 25px;
}
/* ================= PERKS SECTION END ================= */

/* ================= JOB SECTION START ================= */

.axp-job-section {
    padding: 100px 0;
    background: #ffffff;
}

.axp-job-header-flex {
    display: flex;
    flex-direction: column !important; 
    align-items: center !important;   
    text-align: center !important;  
    margin-bottom: 3rem !important;
    gap: 15px !important;
}

.axp-job-header-flex h2 {
    font-size: 2rem;
    font-weight: 700;
    color: var(--axp-dark);
}

.axp-job-header-flex p {
    color: var(--axp-muted);
    margin-top: 5px;
}

.text-primary{
    display: inline-flex;
    align-items: center;
    padding: 8px 20px;
    background-color: #f0f9ff;
    color: #0ea5e9 !important;
    border: 1px solid #0ea5e9;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    margin-top: 15px;
}

.text-primary:hover{
    background-color: #0ea5e9;
    color: #ffffff !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(14, 165, 233, 0.2);
}
.axp-job-card {
    background: linear-gradient(145deg, #ffffff, #f1f5f9);
    border-radius: 18px;
    padding: 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    transition: 0.3s ease;
    border: 1px solid #e2e8f0;
}

.axp-job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    border-color: var(--axp-primary);
}

.axp-job-badge {
    background: #e0f2fe;
    color: #0369a1;
    font-size: 11px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 50px;
    margin-bottom: 10px;
    display: inline-block;
}
.axp-job-card h4{
    color: #2b4b7e;
}
/* ================= JOB SECTION END ================= */

/* ================= PROCESS SECTION START ================= */
.axp-steps-container {
    max-width: 700px;
    margin: 60px auto;
}

.axp-step-box {
    padding: 30px 40px;
    border-radius: 16px;
    background: #ffffff;
    margin-bottom: 25px;
    position: relative;
    border-left: 5px solid var(--axp-primary);
    box-shadow: 0 8px 20px rgba(0,0,0,0.04);
    transition: 0.3s ease;
}

.axp-step-box:hover {
    transform: translateX(8px);
}

.axp-step-num {
    position: absolute;
    top: 25px;
    left: -18px;
    width: 36px;
    height: 36px;
    background: var(--axp-primary);
    color: #ffffff;
    border-radius: 50%;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}
/* ================= PROCESS SECTION END ================= */

/* ================= CTA SECTION START ================= */
.btn-light,
.axp-btn-primary {
    background: var(--axp-primary);
    color: #ffffff;
    padding: 14px 30px;
    border-radius: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s ease;
    display: inline-block;
}
.btn-light:hover,
.axp-btn-primary:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
}
/* ================= CTA SECTION END ================= */

/* ================= MOBILE ================= */

@media (max-width: 768px) {
    .axp-job-card {
        flex-direction: column;
        align-items: flex-start;
        gap: 20px;
    }

    .axp-header {
        padding: 90px 20px 60px;
    }

    .axp-step-box:hover {
        transform: none;
    }
}
</style>

<!-- ================= CAREERS PAGE START ================= -->
<div class="axp-page-wrapper">

    <!-- ================= HERO SECTION START ================= -->
    <header class="axp-header">
        <div class="container">
            <div style="display: flex; justify-content: center; width: 100%;">
                <span class="badge rounded-pill bg-white text-primary px-3 py-2 mb-4 shadow-sm border">Career @ AERONIX</span>
            </div>
                <h1>Build Your Legacy <br>with <span class="axp-accent">Innovation</span></h1>
                <p class="text-muted mx-auto" style="max-width: 650px;">
                 We're not just offering jobs; we're offering a chance to be part of a global tech revolution. Join us to work on cutting-edge projects, collaborate with brilliant minds, and grow your career in an environment that values creativity and impact. Your next big opportunity is here at AERONIX.
                </p>
        </div>
    </header>
    <!-- ================= HERO SECTION END ================= -->

    <!-- ================= PERKS SECTION START ================= -->
    <section class="container py-5">
        <div class="axp-perks-grid">
            <div class="axp-perk-card">
                <div class="axp-icon-box"><i class="fa-solid fa-bolt-lightning"></i></div>
                <h4 class="fw-bold">Exponential Growth</h4>
                <p class="text-muted small mb-0">Work with the latest tech stack in the software industry and take your skills to the next level.</p>
            </div>
            <div class="axp-perk-card">
                <div class="axp-icon-box" style="background: #10b981;"><i class="fa-solid fa-users-gear"></i></div>
                <h4 class="fw-bold">Collaborative Culture</h4>
                <p class="text-muted small mb-0">A no-hierarchy culture where every idea is valued and mentorship is guaranteed.</p>
            </div>
            <div class="axp-perk-card" style="background: #f0f9ff; border: 1px solid #e0f2fe;">
                <div class="axp-icon-box" style="background: #0ea5e9;">
                    <i class="fa-solid fa-house-laptop"></i>
                </div>
                <h4 class="fw-bold">Freedom & Balance</h4>
                <p class="text-muted small mb-0">Hybrid work model and flexible timing, allowing you to balance   work and life effectively.</p>
            </div>
        </div>
    </section>
    <!-- ================= PERKS SECTION END ================= -->

    <!-- ================= JOB SECTION START ================= -->
    <section class="axp-job-section">
        <div class="container">
            <div class="axp-job-header-flex">
                <div>
                    <h2 class="fw-bold mb-0" style="color: #0ea5e9;">Open Positions</h2>
                    <p class="text-muted mb-0">Find the position that matches your skills and experience.</p>
                </div>
                 <a href="mailto:careers@aeronix.com" class="text-primary fw-bold" style="text-decoration:none;">
                   General Application <i class="fa-solid fa-arrow-right-long ms-1"></i>
                 </a>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="axp-job-card"> <!-- Example Job Card -->
                        <div>
                            <span class="axp-job-badge">Remote</span>
                            <h4 class="fw-bold mb-1">Lead PHP Developer (Laravel)</h4>
                            <p class="text-muted small mb-0">
                                <i class="fa-regular fa-clock me-1"></i> Full-time &nbsp;•&nbsp; 
                                <i class="fa-solid fa-location-dot me-1"></i> Global &nbsp;•&nbsp; 
                                <i class="fa-solid fa-briefcase me-1"></i> 3+ Years Exp
                            </p>
                        </div>
                         <a href="apply.php?id=laravel-lead" class="axp-btn-primary">View & Apply</a>
                    </div>

                    <div class="axp-job-card"> <!-- Example Job Card -->
                        <div>
                            <span class="axp-job-badge" style="background: #fef2f2; color: #dc2626;">Hot Job</span>
                            <h4 class="fw-bold mb-1">Senior UI/UX Designer</h4>
                            <p class="text-muted small mb-0">
                                <i class="fa-regular fa-clock me-1"></i> Full-time &nbsp;•&nbsp; 
                                <i class="fa-solid fa-location-dot me-1"></i> Dhaka (Hybrid) &nbsp;•&nbsp; 
                                <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Figma Master
                            </p>
                        </div>
                            <a href="apply.php?id=ux-senior" class="axp-btn-primary">View & Apply</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= JOB SECTION END ================= -->

    <!-- ================= PROCESS SECTION START ================= -->
    <section class="container py-5 border-top">
        <h2 class="text-center mb-5 fw-bold" style="color: #0ea5e9; text-align:center;">Recruitment Process</h2>
        
        <div class="axp-steps-container">
            <div class="axp-step-box">
                <div class="axp-step-num">1</div>
                <h6 class="fw-bold mb-1" style="color: #0477ac;">Application Review</h6>
                <p class="text-muted small mb-0">Our team will carefully review your resume and portfolio.</p>
            </div>
            <div class="axp-step-box">
                <div class="axp-step-num">2</div>
                <h6 class="fw-bold mb-1"style="color: #0477ac;">Initial Screening</h6>
                <p class="text-muted small mb-0">We'll contact you via a brief call or video chat to learn more about your goals.</p>
            </div>
            <div class="axp-step-box">
                <div class="axp-step-num">3</div>
                <h6 class="fw-bold mb-1" style="color: #0477ac">Technical Round</h6>
                <p class="text-muted small mb-0">You will be asked to demonstrate your technical skills and problem-solving abilities.</p>
            </div>
            <div class="axp-step-box" style="border-left-color: transparent;">
                <div class="axp-step-num">4</div>
                <h6 class="fw-bold mb-1"style="color: #0477ac;">Welcome to AERONIX</h6>
                <p class="text-muted small mb-0">You're officially part of our global team!</p>
            </div>
        </div>
    </section>
    <!-- ================= PROCESS SECTION END ================= -->
    
    <!-- ================= CTA SECTION START ================= -->
    <div style="background-color: #ffffff; padding: 60px 0;">
        <div class="container pb-5 mb-5">
            <section class="py-5 text-center shadow-sm" style="background: #0f172a; border-radius: 32px; color: white;">
                <h3 class="fw-bold mb-2">No Suitable Position Found?</h3>
                <p class="opacity-75 mb-4" style="text-align: center;">Send us your CV and we'll get back to you as soon as a suitable position becomes available.</p>

                <div style="width: 100%; display: flex; justify-content: center; margin-top:20px;">
                   <a href="mailto:careers@aeronix.com" class="btn btn-light px-4 py-2 fw-bold" style="border-radius: 12px;">Drop Your CV</a>
                </div>
            </section>
        </div>
    </div>
    <!-- ================= CTA SECTION END ================= -->
</div>
<!-- ================= CAREERS PAGE END ================= -->

<?php include 'includes/footer.php'; ?>