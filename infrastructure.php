<?php include 'includes/header.php'; ?>

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    :root {
        --accent-color: #38bdf8;
        --glass-bg: rgba(255, 255, 255, 0.03);
        --border-color: rgba(255, 255, 255, 0.1);
    }

    .infra-wrapper {
        display: flex;
        flex-direction: column;
        gap: 80px; 
    }

    /* 1. HERO SECTION */
    .hero-infra {
        padding: 180px 0 150px;
        text-align: center;
        background: radial-gradient(circle at top, #1e293b, #020617);
        overflow: hidden;
        position: relative;
        z-index: 1;
    }

    .hero-infra .container {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        z-index: 2; 
    }
    .hero-infra h1 {
        font-size: clamp(40px, 6vw, 70px);
        font-weight: 900;
        letter-spacing: -2px;
        margin-bottom: 20px;
    }
    .status-pill {
        display: inline-flex; align-items: center; gap: 10px;
        background: rgba(34, 197, 94, 0.1); color: #22c55e;
        padding: 10px 20px; border-radius: 50px; font-size: 14px; font-weight: 600;
        margin-bottom: 30px; border: 1px solid rgba(34, 197, 94, 0.2);
    }
    .status-dot { height: 10px; width: 10px; background: #22c55e; border-radius: 50%; box-shadow: 0 0 10px #22c55e; }

    /* 2. CORE ARCHITECTURE (3-Column Grid) */
    .section-title { text-align: center; margin-bottom: 60px; }
    .section-title h2 { font-size: 42px; margin-bottom: 10px; }
    
    .grid-infra { display: grid; 
    /* Force 3 columns on desktop and large screens */
    grid-template-columns: repeat(3, 1fr); 
    gap: 30px }
    .glass-card {
        background: var(--glass-bg); border: 1px solid var(--border-color);
        padding: 40px; border-radius: 24px; transition: 0.4s; text-align: center;
    }
    .glass-card:hover { background: rgba(56, 189, 248, 0.05); border-color: var(--accent-color); transform: translateY(-10px); }
    .icon-circle { 
        width: 60px; 
        height: 60px; 
        background: rgba(56, 189, 248, 0.1); 
        border-radius: 15px; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        margin-bottom: 25px; 
        color: var(--accent-color); 
        font-size: 24px;
        margin-left: auto;
        margin-right: auto;
    }

  /* 3. PERFORMANCE STATS (Visual Numbers) */
    .highlight-num {
        color: #38bdf8; 
        font-weight: 800;
        text-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
    }

  /* Prothom box - Deep Sky Blue */
    .stats-grid .stat-box:nth-child(1) .highlight-num {
        color: #00b4ff !important; 
        text-shadow: 0 0 10px rgba(0, 180, 255, 0.3);
        font-weight: 900;
    }

  /* Dwitiyo box - Deep Vivid Purple */
    .stats-grid .stat-box:nth-child(2) .highlight-num {
        color: #d000ff !important; 
        text-shadow: 0 0 10px rgba(208, 0, 255, 0.3);
        font-weight: 900;
    }

  /* Tritiyo box - Deep Emerald Green */
    .stats-grid .stat-box:nth-child(3) .highlight-num {
        color: #00ff88 !important; 
        text-shadow: 0 0 10px rgba(0, 255, 136, 0.3);
        font-weight: 900;
    }
  /* Choturtho box - Deep Golden Orange */
    .stats-grid .stat-box:nth-child(4) .highlight-num {
        color: #ffaa00 !important; 
        text-shadow: 0 0 10px rgba(255, 170, 0, 0.3);
        font-weight: 900;
    }
    .stat-box h3 {
        color: rgba(255, 255, 255, 0.9);
        font-size: 52px;
        font-weight: 900;
        margin: 0;
    }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 30px;
        text-align: center;
    }

    /* 4. DATA SECURITY (Two-Column Layout) */
    .security-layout { display: grid; grid-template-columns: 1fr 1.2fr; gap: 80px; align-items: center; padding: 100px 0; }
    .check-item { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; color: #94a3b8; }
    .check-item i { color: var(--accent-color); }

    /* 5. GLOBAL NODES & CTA */
    .cta-infra {
        padding: 100px 0; text-align: center;
        background: linear-gradient(rgba(2, 6, 23, 0.8), rgba(2, 6, 23, 0.8)), url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=2072');
        background-size: cover; border-radius: 40px; margin: 50px 20px;
    }
    .btn-infra {
        background: var(--accent-color); color: #020617; padding: 18px 45px;
        border-radius: 12px; font-weight: 800; text-decoration: none; display: inline-block;
        transition: 0.3s; box-shadow: 0 10px 30px rgba(56, 189, 248, 0.3);
    }
    .btn-infra:hover { transform: scale(1.05); box-shadow: 0 15px 40px rgba(56, 189, 248, 0.5); }

   /* --- RESPONSIVE FIXES --- */

  /* Mobile & Tablet Devices (Max 992px) */
 /* --- GLOBAL MOBILE FIX --- */
@media (max-width: 992px) {
    .container {
        padding-left: 20px !important;
        padding-right: 20px !important;
        max-width: 100% !important;
    }

    /* Hero Section */
    .hero-infra h1 {
        font-size: 38px !important; 
        padding: 0 10px !important;
    }

    /* Stats Section (2 column kora) */
    .stats-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 30px !important;
    }
}

@media (max-width: 768px) {
    /* 3-Card Grid (Core Infra) */
    .grid-infra {
        grid-template-columns: 1fr !important; 
    }

    /* Security Section */
    .security-layout {
        display: flex !important;
        flex-direction: column !important;
        gap: 30px !important;
    }

    .security-layout div {
        width: 100% !important;
    }

    /* Active Monitoring Section */
    .security-layout[style*="flex"] {
        flex-direction: column !important;
    }

    /* Video Section Height Fix */
    div[style*="height: 500px"], 
    div[style*="height: 550px"] {
        height: 350px !important;
    }

    /* Partner Logos */
    .partner-logos {
        justify-content: center !important;
        gap: 40px !important;
    }
    
    .partner-logos i {
        font-size: 2.5rem !important;
    }
}

/* Mobile Devices (Max 480px) */
@media (max-width: 480px) {
    .hero-infra h1 {
        font-size: 28px !important;
    }
    
    .stats-grid {
        grid-template-columns: 1fr !important;
    }
}
</style>

<!-- Infrastructure Page Start -->
<div class="infra-wrapper"> 

    <!-- 1. HERO SECTION START -->
    <section class="hero-infra">
        <div class="container">
            <div class="status-pill"><span class="status-dot"></span> Systems Operational (99.99%)</div>
            <h1>The Backbone of <span style="color: var(--accent-color);">Innovation.</span></h1>
            <p style="color: #94a3b8; font-size: 20px; max-width: 700px; margin: 0 auto;">We build bulletproof ecosystems designed for scale, speed, and absolute security.</p>
        </div>
    </section>
    <!-- 1. HERO SECTION END -->

    <!-- 2. STATS SECTION START -->
    <section class="container" style="padding-bottom: 100px;">
        <div class="section-title">
            <h2>Core Infrastructure</h2>
            <p style="color: #64748b;">Enterprise-grade layers powering your business.</p>
        </div>
        <div class="grid-infra">
            <div class="glass-card">
                <div class="icon-circle"><i class="fas fa-microchip"></i></div>
                <h3>High-Compute Nodes</h3>
                <p style="color: #94a3b8;">Latest NVMe SSD arrays with 10Gbps uplink ensuring your apps never lag.</p>
            </div>
            <div class="glass-card">
                <div class="icon-circle"><i class="fas fa-cloud-bolt"></i></div>
                <h3>Auto-Scaling Cloud</h3>
                <p style="color: #94a3b8;">Dynamic resource allocation that grows with your traffic spikes instantly.</p>
            </div>
            <div class="glass-card">
                <div class="icon-circle"><i class="fas fa-network-wired"></i></div>
                <h3>Global CDN</h3>
                <p style="color: #94a3b8;">Edge computing nodes in 50+ countries for ultra-low latency delivery.</p>
            </div>
        </div>
    </section>
    <!-- 2. STATS SECTION END -->

    <!-- 3. VIDEO SECTION START -->
    <section style="padding: 100px 0; background: #020617;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
            <div style="position: relative; width: 100%; height: 500px; border-radius: 40px; overflow: hidden; border: 1px solid rgba(56, 189, 248, 0.2); box-shadow: 0 40px 100px rgba(0,0,0,0.7);">
            
                <video id="infraVideo" autoplay muted loop playsinline style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.4);">
                   <source src="./assets/videos/infra-video.mp4" type="video/mp4">
                   Your browser does not support the video tag.
                </video>

                <div style="position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; padding: 40px; background: radial-gradient(circle, rgba(2,6,23,0.2) 0%, rgba(2,6,23,0.8) 100%);">
                    <div style="background: rgba(56, 189, 248, 0.1); border: 1px solid var(--accent-color); padding: 6px 20px; border-radius: 50px; color: var(--accent-color); font-size: 13px; font-weight: bold; margin-bottom: 25px; text-transform: uppercase; letter-spacing: 2px;">
                        <i class="fas fa-play-circle" style="margin-right: 8px;"></i> System Architecture in Action
                    </div>

                    <h2 style="color: #fff; font-size: clamp(32px, 5vw, 48px); font-weight: 900; line-height: 1.1; margin-bottom: 20px;">
                      Experience Unmatched <br> <span style="color: var(--accent-color);">Technical Excellence.</span>
                    </h2>

                    <p style="color: #cbd5e1; max-width: 700px; font-size: 18px; line-height: 1.6; margin-bottom: 0;">
                      We deploy cutting-edge server technology to ensure your applications run at peak performance. Our global infrastructure is built for reliability, security, and extreme scalability.
                    </p>

                    <div style="position: absolute; bottom: 30px; right: 30px; background: rgba(0,0,0,0.6); padding: 10px 20px; border-radius: 12px; backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1);">
                        <span style="color: #22c55e; font-size: 13px; font-weight: 600;">
                             <i class="fas fa-circle" style="font-size: 8px; vertical-align: middle; margin-right: 8px; animation: pulse 1.5s infinite;"></i> 
                            Infrastructure: Optimized
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- 3. VIDEO SECTION END -->

    <!-- 4. STATS SECTION START -->
    <section style="padding: 100px 0; background: #010409;">
        <div class="container">
            <div class="section-title">
                <h2 style="text-align: center; margin-bottom: 50px;">Global <span style="color: var(--accent-color);">Traffic Flow</span></h2>
            </div>
            <div class="grid-infra" style="grid-template-columns: repeat(4, 1fr);">
                <div class="glass-card" style="padding: 30px; border-style: dashed;">
                    <span style="color: var(--accent-color); font-weight: bold; font-size: 14px;">STEP 01</span>
                    <h4 style="margin: 15px 0;">DNS Routing</h4>
                    <p style="font-size: 14px; color: #64748b;">Smart routing via edge nodes to find the fastest path.</p>
                </div>
                <div class="glass-card" style="padding: 30px; border-style: dashed;">
                    <span style="color: #a855f7; font-weight: bold; font-size: 14px;">STEP 02</span>
                    <h4 style="margin: 15px 0;">WAF Filtering</h4>
                    <p style="font-size: 14px; color: #64748b;">Blocking malicious traffic and SQL injections instantly.</p>
                </div>
                <div class="glass-card" style="padding: 30px; border-style: dashed;">
                    <span style="color: #22c55e; font-weight: bold; font-size: 14px;">STEP 03</span>
                    <h4 style="margin: 15px 0;">Load Balancing</h4>
                    <p style="font-size: 14px; color: #64748b;">Evenly distributing load across high-compute clusters.</p>
                </div>
                <div class="glass-card" style="padding: 30px; border-style: dashed;">
                    <span style="color: #f59e0b; font-weight: bold; font-size: 14px;">STEP 04</span>
                    <h4 style="margin: 15px 0;">Data Delivery</h4>
                    <p style="font-size: 14px; color: #64748b;">Content delivered in milliseconds to the end user.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- 4. STATS SECTION END -->

    <!-- 5. STATS SECTION START -->
    <section class="stats-section">
        <div class="container stats-grid">
            <div class="stat-box">
                <h3><span class="counter highlight-num" data-target="20">&lt;0</span>ms</h3>
                <p>Server Latency</p>
            </div>
            <div class="stat-box">
                <h3><span class="counter highlight-num" data-target="256">0</span>-Bit</h3>
                <p>End-to-End Encryption</p>
            </div>
            <div class="stat-box">
                <h3><span class="counter highlight-num" data-target="100">0</span>%</h3>
                <p>SSD Storage</p>
            </div>
            <div class="stat-box">
                <h3 class="highlight-num">Tier IV</h3>
                <p>Compliance Level</p>
            </div>
        </div>
    </section>
    <!-- 5. STATS SECTION END -->

    <!-- 6. SECURITY SECTION START -->
    <section class="container">
        <div class="security-layout">
            <div>
                <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?q=80&w=2070" style="width: 100%; border-radius: 30px; border: 1px solid var(--border-color);">
            </div>
            <div>
                <h2 style="font-size: 38px; margin-bottom: 25px;">Fort Knox Level <span style="color: var(--accent-color);">Security.</span></h2>
                <p style="color: #94a3b8; font-size: 18px; margin-bottom: 30px;">Security is never an afterthought; it is embedded in our DNA. We meticulously filter and monitor every data packet in real-time.</p>
                <div class="check-item"><i class="fas fa-check-double"></i> AI-Powered Threat Detection</div>
                <div class="check-item"><i class="fas fa-check-double"></i> Hourly Automated Backups</div>
                <div class="check-item"><i class="fas fa-check-double"></i> DDoS Protection (Level 7 Mitigation)</div>
                <div class="check-item"><i class="fas fa-check-double"></i> Physical Data Center Biometrics</div>
            </div>
        </div>
    </section>
    <!-- 6. SECURITY SECTION END -->

    <!-- 7. MONITORING SECTION START -->
    <section style="padding: 100px 0; background: #020617;">
        <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 50px;">
            
                <div style="flex: 1; min-width: 300px;">
                    <h2 style="font-size: clamp(30px, 4vw, 38px); margin-bottom: 25px; line-height: 1.2; color: #fff;">
                       24/7/365 <span style="color: var(--accent-color);">Active Monitoring</span>
                    </h2>
                    <p style="color: #94a3b8; font-size: 18px; line-height: 1.8; margin-bottom: 25px;">
                       We use advanced observability tools to keep a pulse on your infrastructure. Our AI-driven alerting system notifies our engineers before a problem even occurs.
                    </p>
                
                    <div style="display: flex; flex-direction: column; gap: 15px;">
                        <div class="check-item" style="display: flex; align-items: center; gap: 12px; color: #cbd5e1;">
                            <i class="fas fa-microscope" style="color: #22c55e; width: 20px;"></i> Real-time Error Tracking
                        </div>
                        <div class="check-item" style="display: flex; align-items: center; gap: 12px; color: #cbd5e1;">
                            <i class="fas fa-server" style="color: #22c55e; width: 20px;"></i> Hardware Health Diagnostics
                        </div>
                        <div class="check-item" style="display: flex; align-items: center; gap: 12px; color: #cbd5e1;">
                            <i class="fas fa-tachometer-alt" style="color: #22c55e; width: 20px;"></i> Bandwidth & Port Speed Optimization
                        </div>
                    </div>
                </div>

                <div style="flex: 0.8; min-width: 300px; text-align: center;">
                    <div style="position: relative; display: inline-block;">
                        <img src="./assets/images/Server Monitoring.avif" 
                           alt="Server Monitoring" 
                           style="width: 100%; max-width: 500px; border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 20px 40px rgba(0,0,0,0.4); display: block;">      
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: var(--accent-color); opacity: 0.1; filter: blur(40px); z-index: -1;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- 7. MONITORING SECTION END -->

    <!-- 8. PARTNERSHIP SECTION START -->
    <section style="padding: 60px 0; border-top: 1px solid var(--border-color); background: rgba(255,255,255,0.01);">
        <div class="container">
            <p style="text-align: center; color: #64748b; text-transform: uppercase; letter-spacing: 2px; font-size: 12px; margin-bottom: 40px;">Powering your digital assets with industry leaders</p>
            <div style="display: flex; justify-content: space-around; align-items: center; flex-wrap: wrap; gap: 30px; opacity: 0.4; filter: grayscale(100%);">
                <i class="fab fa-aws fa-3x"></i>
                <i class="fab fa-google fa-3x"></i>
                <i class="fab fa-digital-ocean fa-3x"></i>
                <i class="fab fa-cloudflare fa-3x"></i>
                <i class="fab fa-linux fa-3x"></i>
            </div>
        </div>
    </section>
    <!-- 8. PARTNERSHIP SECTION END -->

    <!-- 9. CTA SECTION START -->
    <section class="container">
        <div class="cta-infra">
            <h2 style="font-size: 40px; margin-bottom: 20px;">Ready to Experience the Future?</h2>
            <p style="color: #cbd5e1; margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto;">Don't settle for average hosting. Build on the backbone of Aeronix and lead the market with speed.
            </p>
            <a href="contact.php" class="btn-infra">Launch Your Project</a>
        </div>
    </section>
    <!-- 9. CTA SECTION END -->
</div>
<!-- Infrastructure Page End -->

<!-- Counter Script Start -->
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const counters = document.querySelectorAll('.counter');
        const speed = 100; // Speed of counting (lower is faster)

        const animate = (counter) => {
            const value = +counter.getAttribute('data-target');
            const data = +counter.innerText.replace(/[^\d]/g, ''); 
            const time = value / speed;

            if (data < value) {
                // If target is 20, show "< 20" instead of counting up to 20
                const isLess = counter.getAttribute('data-target') === "20" ? "< " : "";
                counter.innerText = isLess + Math.ceil(data + time);
                setTimeout(() => animate(counter), 20);
            } else {
                const isLess = counter.getAttribute('data-target') === "20" ? "< " : "";
                counter.innerText = isLess + value;
            }
        }

        // Intersection Observer: Animate when the counter is fully visible in the viewport
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animate(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 1.0 });

        counters.forEach(c => observer.observe(c));
    });
</script>
<!-- Counter Script End -->

<?php include 'includes/footer.php'; ?>