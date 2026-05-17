<?php include 'includes/header.php'; ?>

<style>

    html {
      scroll-behavior: smooth;
    }
    /* ================= ABOUT HERO PRO Section START ================= */
    .about-hero-pro {
      background: #0f172a; 
      padding: 100px 0 100px;
      position: relative;
      overflow: hidden;
      color: #ffffff;
    }
 
    .hero-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
      display: grid;
      grid-template-columns: 1.2fr 0.8fr;
      align-items: center;
      gap: 50px;
      position: relative;
      z-index: 2;
    }

    /* Badge Style */
    .badge-tag {
      background: #16a34a;
      color: white;
      padding: 6px 18px;
      border-radius: 50px;
      font-size: 14px;
      font-weight: 600;
      display: inline-block;
      margin-bottom: 20px;
    }

    .hero-content h1 {
      font-size: 48px;
      font-weight: 800;
      line-height: 1.2;
      margin-bottom: 20px;
    }

    .green-text {
      color: #16a34a;
    }

    .hero-content p {
      font-size: 17px;
      color: #cbd5e1;
      margin-bottom: 35px;
      max-width: 550px;
      line-height: 1.7;
    }

    /* Buttons */
    .hero-btns {
      display: flex;
      gap: 15px;
    }

    .btn-solid {
      background: #16a34a;
      color: white;
      padding: 14px 30px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-glass {
      background: rgba(255, 255, 255, 0.1);
      color: white;
      padding: 14px 30px;
      border-radius: 12px;
      text-decoration: none;
      font-weight: 600;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: 0.3s;
    }

    .btn-solid:hover { background: #15803d; }
    .btn-glass:hover { background: #16a34a; border-color: #16a34a; }

    /* Image Side with Rounded Corners */
    .hero-image-wrapper {
      position: relative;
    }

    .main-img-card {
      border-radius: 30px;
      overflow: hidden;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
      border: 8px solid rgba(255, 255, 255, 0.05);
    }

    .main-img-card img {
      width: 100%;
      display: block;
      transition: 0.5s;
    }

    .main-img-card:hover img {
      transform: scale(1.05);
    }

   /* Responsive */
    @media (max-width: 992px) {
        .hero-container {
          grid-template-columns: 1fr;
          text-align: center;
        }
        .hero-content h1 { font-size: 36px; }
        .hero-content p { margin: 0 auto 30px; }
        .hero-btns { justify-content: center; }
        .hero-image-wrapper { margin-top: 40px; }
    }

    @media (max-width: 480px) {
        .hero-btns { flex-direction: column; }
        .hero-content h1 { font-size: 30px; }
    }   
</style>

<!-- ================= ABOUT HERO PRO Section START ================= -->
<section class="about-hero-pro">
    <div class="hero-bg-overlay"></div>
    <div class="hero-container">
        <div class="hero-content">
            <span class="badge-tag">Who We Are</span>
            <h1>Empowering Businesses Through <span class="green-text">Innovation</span></h1>
            <p>We are a team of dedicated professionals committed to delivering high-quality solutions that drive growth and success for clients worldwide. Our passion is transforming ideas into reality.</p>
            
            <div class="hero-btns">
                <a href="#our-vision" class="btn-solid">Our Values</a>
                <a href="contact.php" class="btn-glass">Join Our Journey</a>
            </div>
        </div>
        
        <div class="hero-image-wrapper">
            <div class="main-img-card">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=2070" alt="Team Work">
            </div>
            <div class="floating-shape"></div>
        </div>
    </div>
</section>
<!-- ================= ABOUT HERO PRO Section END ================= -->

<!-- ================= ABOUT CONTENT SECTIONS START ================= -->
<section style="padding: 150px 0 100px; background: #050505; position: relative;">
    <div class="container" style="display: flex; flex-wrap: wrap; gap: 40px; align-items: center;">
        <div style="flex: 1; min-width: 350px;">
            <span style="color: #38bdf8; font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Behind The Brand</span>
            <h1 style="font-size: 56px; color: white; line-height: 1.1; margin-top: 15px;">Driving the Future of <span style="border-bottom: 4px solid #38bdf8;">Digital Economy.</span></h1>
            <p style="color: #94a3b8; font-size: 19px; line-height: 1.8; margin: 25px 0;">
                At AERONIX, we don’t just build software—we optimize business operations. From automation to complex system architecture, we provide the backbone for modern enterprises.
            </p>
            <div style="display: flex; gap: 40px; margin-top: 40px;">
                <div><h3 class="counter" data-target="98" data-suffix="%" style="color: white; font-size: 32px;">98%</h3><p style="color: #38bdf8; font-size: 14px;">Success Rate</p></div>
                <div><h3 class="counter" data-target="24" data-suffix="h" style="color: white; font-size: 32px;">24h</h3><p style="color: #38bdf8; font-size: 14px;">Response Time</p></div>
                <div><h3 class="counter" data-target="50" data-suffix="+" style="color: white; font-size: 32px;">50+</h3><p style="color: #38bdf8; font-size: 14px;">Active Clients</p></div>
            </div>
        </div>
        <div style="flex: 1; min-width: 350px;">
            <img src="https://images.unsplash.com/photo-1553877522-43269d4ea984?auto=format&fit=crop&w=1000" style="width: 100%; border-radius: 2px; filter: grayscale(20%);">
        </div>
    </div>
</section>
<!-- ================= ABOUT CONTENT SECTIONS END ================= -->

<!-- ================= ABOUT CONTENT SECTIONS 2 START ================= -->
<section style="padding: 100px 0; background: #0a0a0a; border-top: 1px solid #1a1a1a;">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 100px; align-items: center; margin-bottom: 80px;">
            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=800" style="width: 100%; border-left: 5px solid #38bdf8; padding-left: 20px;">
            <div>
                <h2 style="color: white; font-size: 36px; margin-bottom: 20px;">Tailored Engineering</h2>
                <p style="color: #a0aec0; font-size: 17px; line-height: 1.8;">
                    Every business is unique. We skip the "one-size-fits-all" templates and build custom-coded solutions that integrate perfectly with your current workflow. Our focus is long-term stability and unmatched performance.
                </p>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 100px; align-items: center;">
            <div style="order: 2;">
                <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=800" style="width: 100%; border-right: 5px solid #38bdf8; padding-right: 20px;">
            </div>
            <div style="order: 1;">
                <h2 style="color: white; font-size: 36px; margin-bottom: 20px;">Seamless Integration</h2>
                <p style="color: #a0aec0; font-size: 17px; line-height: 1.8;">
                    We specialize in connecting complex systems. Whether it's API development or migrating legacy data to the cloud, our technical team ensures your transition is smooth, secure, and data-consistent.
                </p>
            </div>
        </div>
    </div>
</section>
<!-- ================= ABOUT CONTENT SECTIONS 2 END ================= -->

<!-- ================= ABOUT VISION SECTION START ================= -->
<section id="our-vision" style="padding: 100px 0; background: #050505;">
    <div class="container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 80px; align-items: center;">
        <div style="position: relative; text-align: center;">
             <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800" style="width: 100%; border-radius: 0 100px 0 100px; border: 1px solid #333;">
        </div>
        <div>
            <h2 style="color: white; font-size: 42px; margin-bottom: 30px;">Our Vision</h2>
            <p style="color: #94a3b8; font-size: 18px; line-height: 1.9; margin-bottom: 20px;">
                We aim to be the backbone of digital transformation for our clients. Our focus is on building "Business-Ready" solutions that actually work in the real world.
            </p>
            <ul style="list-style: none; padding: 0; color: white;">
                <li style="margin-bottom: 15px; display: flex; align-items: center;"><span style="color: #38bdf8; margin-right: 10px;">▹</span> Data-Driven Approaches</li>
                <li style="margin-bottom: 15px; display: flex; align-items: center;"><span style="color: #38bdf8; margin-right: 10px;">▹</span> User-Centric Designs</li>
            </ul>
        </div>
    </div>
</section>
<!-- ================= ABOUT VISION SECTION END ================= -->

<!-- ================= ABOUT CTA START ================= -->
<section style="padding: 120px 0; background: linear-gradient(rgba(0,0,0,0.9), rgba(0,0,0,0.9)), url('https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1500'); background-size: cover; text-align: center; border-top: 1px solid #333;">
    <div class="container">
        <h2 style="color: white; font-size: 42px; font-weight: 700; margin-bottom: 25px;">Let’s Architect Your Next <span style="color: #38bdf8;">Digital Milestone.</span></h2>
        <p style="color: #a0aec0; font-size: 19px; max-width: 700px; margin: 0 auto 40px; line-height: 1.6;">
            We don't just take orders; we provide solutions. Partner with AERONIX to transform your technical challenges into competitive advantages.
        </p>
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="contact.php" style="background: #38bdf8; color: black; padding: 18px 45px; text-decoration: none; border-radius: 4px; font-weight: 700; font-size: 16px;">Discuss Your Project</a>
            <a href="services.php" style="border: 1px solid #38bdf8; color: #38bdf8; padding: 18px 45px; text-decoration: none; border-radius: 4px; font-weight: 700; font-size: 16px;">View Our Services</a>
        </div>
    </div>
</section>
<!-- ================= ABOUT CTA END ================= -->

<script>
const counters = document.querySelectorAll('.counter');

const startCounter = (counter) => {
    const target = +counter.getAttribute('data-target');
    const suffix = counter.getAttribute('data-suffix') || "";
    let count = 0;
    
    // Total time 2 seconds (2000ms), update interval 20ms
    const duration = 2000; 
    const increment = target / (duration / 20);

    const updateCount = () => {
        count += increment;
        if (count < target) {
            counter.innerText = Math.ceil(count) + suffix;
            setTimeout(updateCount, 20);
        } else {
            counter.innerText = target + suffix;
        }
    };
    updateCount();
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            startCounter(entry.target);
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

counters.forEach(counter => observer.observe(counter));
</script>

<?php include 'includes/footer.php'; ?>