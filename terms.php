<?php include 'includes/header.php'; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* --- Hero Section --- */
.terms-hero-premium {
    position: relative;
    padding: 120px 0;
    background: #0f172a;
    overflow: hidden;
    text-align: center;
}

/* Background Shapes */
.hero-bg-shapes .shape {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 1;
}
.shape-1 {
    width: 300px;
    height: 300px;
    background: rgba(90, 73, 248, 0.2);
    top: -100px;
    left: -50px;
}
.shape-2 {
    width: 250px;
    height: 250px;
    background: rgba(16, 185, 129, 0.1);
    bottom: -50px;
    right: -20px;
}

/* Glass Card Effect */
.hero-glass-card {
    position: relative;
    z-index: 5;
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    padding: 50px 30px;
    border-radius: 30px;
    max-width: 800px;
    margin: 0 auto;
}

/* Title Style */
.hero-glass-card h1 {
    font-size: 56px;
    font-weight: 800;
    color: #ffffff !important;
    margin: 20px 0;
    letter-spacing: -1px;
    background: none !important;
    -webkit-text-fill-color: initial !important;
}
.hero-glass-card h1 span {
    color: #5a49f8;
}

.hero-glass-card p {
    color: #94a3b8;
    font-size: 18px;
    max-width: 600px;
    margin: 0 auto 25px;
}

/* Breadcrumb */
.hero-glass-card .breadcrumb {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #acb8ca;
    display: flex;
    justify-content: center;
}
.hero-glass-card .breadcrumb a {
    color: #6f65e3;
    text-decoration: none;
    font-weight: 600;
}
.hero-glass-card .sep { margin: 0 10px; }

/* Small Badge */
.hero-badge {
    display: inline-block;
    padding: 6px 15px;
    background: rgba(90, 73, 248, 0.1);
    border: 1px solid rgba(90, 73, 248, 0.2);
    color: #818cf8;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
}

/* Layout Flex */
.terms-flex {
    display: flex;
    gap: 50px;
    padding: 60px 0;
    align-items: flex-start;
}

  /* Sticky Sidebar */
    .terms-sidebar {
      flex: 0 0 250px;
    }
    .sticky-nav {
      position: sticky;
      top: 100px;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    .sticky-nav h4 { margin-bottom: 15px; color: #1e293b; font-size: 16px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
    .sticky-nav ul { list-style: none; padding: 0; }
    .sticky-nav ul li { margin-bottom: 12px; }
    .sticky-nav ul li a { text-decoration: none; color: #64748b; font-weight: 500; transition: 0.3s; font-size: 14px; }
    .sticky-nav ul li a:hover { color: #5a49f8; padding-left: 5px; }

/* Main Content */
.terms-main-content { flex: 1; }
.terms-block {
    background: #fff;
    padding: 35px;
    border-radius: 15px;
    margin-bottom: 30px;
    border: 1px solid #f1f5f9;
}
.terms-block h3 {
    display: flex;
    align-items: center;
    gap: 15px;
    color: #1e293b !important;
    margin-bottom: 15px;
    font-size: 22px;
    background: none !important;
    -webkit-text-fill-color: initial !important;
}
.block-num {
    background: #f1f0ff;
    color: #5a49f8;
    padding: 5px 12px;
    border-radius: 8px;
    font-size: 16px;
}
.terms-block p { color: #475569; line-height: 1.7; }

/* Custom List */
.custom-list { padding-left: 20px; margin-top: 15px; }
.custom-list li { margin-bottom: 10px; color: #475569; position: relative; list-style: square; }

/* Responsive for Mobile */
@media (max-width: 992px) {
    .terms-flex { flex-direction: column; }
    .terms-sidebar { display: none; }
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .hero-glass-card h1 { font-size: 36px; }
    .terms-hero-premium { padding: 80px 0; }
}

</style>

<!-- Terms Page Start -->
<div class="terms-page-v2">
    <!-- Hero Section Start -->
    <section class="terms-hero-premium">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
        </div>
        <div class="container">
            <div class="hero-glass-card">
                <div class="breadcrumb">
                   <a href="index.php">Home</a> 
                   <span class="sep">/</span> 
                   <span class="active">Terms & Conditions</span>
                </div>
                <h1>Terms of <span>Service</span></h1>
                <p>Everything you need to know about our legal agreement and service protocols.</p>
                <div class="hero-badge">Updated: Feb 2026</div>
            </div>
        </div>
    </section>
    <!-- Hero Section End -->

    <!-- Terms Body Section Start -->
    <section class="terms-body-section">
        <div class="container terms-flex">
            <!-- Sticky Sidebar Start -->
            <aside class="terms-sidebar">
                <div class="sticky-nav">
                    <h4>Quick Navigation</h4>
                    <ul>
                        <li><a href="#section1">1. Agreement</a></li>
                        <li><a href="#section2">2. Usage Policy</a></li>
                        <li><a href="#section3">3. Payments</a></li>
                        <li><a href="#section4">4. Liability</a></li>
                        <li><a href="#section5">5. Governing Law</a></li>
                    </ul>
                </div>
            </aside>
            <!-- Sticky Sidebar End -->

            <!-- Main Content -->
            <main class="terms-main-content">
                <div id="section1" class="terms-block">
                    <h3><span class="block-num">01</span> Agreement to Terms</h3>
                    <p>By using the AERONIX platform, you agree to be legally bound by these Terms and Conditions. These terms govern your access to and use of our software solutions, website, and related services.</p>
                </div>

                <div id="section2" class="terms-block">
                    <h3><span class="block-num">02</span> Acceptable Usage Policy</h3>
                    <p>Users are prohibited from using our services for any unlawful activities, including but not limited to:</p>
                    <ul class="custom-list">
                        <li>Reverse engineering any of our software products.</li>
                        <li>Attempting to bypass security protocols.</li>
                        <li>Uploading malicious code or viruses.</li>
                    </ul>
                </div>

                <div id="section3" class="terms-block">
                    <h3><span class="block-num">03</span> Payment & Refund Policy</h3>
                    <p>All service fees are quoted in USD/BDT. Payments must be made in full before service activation unless otherwise agreed in writing. Refunds are subject to our specific Refund Policy guidelines.</p>
                </div>

                <div id="section4" class="terms-block">
                    <h3><span class="block-num">04</span> Limitation of Liability</h3>
                    <p>In no event shall AERONIX be liable for any indirect, incidental, special, or consequential damages arising out of or in connection with the use of our services.</p>
                </div>

                <div id="section5" class="terms-block">
                    <h3><span class="block-num">05</span> Governing Law</h3>
                    <p>These Terms shall be governed by and defined in accordance with the laws of Bangladesh. Any disputes shall be subject to the exclusive jurisdiction of the courts in Dhaka.</p>
                </div>
            </main>
        </div>
    </section>
    <!-- Terms Body Section End -->
</div>
<!-- Terms Page End -->

<?php include 'includes/footer.php'; ?>