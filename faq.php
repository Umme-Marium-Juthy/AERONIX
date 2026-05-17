<?php include 'includes/header.php'; ?>

<section class="faq-section" style="padding: 100px 0; background: var(--bg-deep); min-height: 100vh;">
    <div class="container" style="max-width: 800px; margin: 0 auto;">
        
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="color: #38bdf8; font-size: 36px; margin-bottom: 10px;">Frequently Asked Questions</h2>
            <p style="color: #a0aec0;">Everything you need to know about Aeronix and our services.</p>
        </div>

        <div class="faq-container">
            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                   What services does AERONIX provide?
                   <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                  We provide custom software development, web applications, mobile app development, and UI/UX design solutions.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                   How can I get a quote for my project?
                   <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                   You can go to our CONTACT page and fill out the form with your phone number and message. Our team will reach out within 24 hours.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                  What technologies do you use?
                  <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                  We work with modern stacks including PHP, MySQL for backend, and HTML/CSS/JavaScript for frontend development.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                  What is your "Sister Concern" program?
                  <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                  Our Sister Concerns are partner companies under AERONIX that collaborate on large-scale digital projects.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                   Do you provide 24/7 technical support?
                    <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                  Yes, we offer round-the-clock support for all our premium clients to ensure their digital platforms run smoothly.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                  How long does a typical project take?
                  <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                   Small projects take 2-4 weeks, while larger enterprise software can take 3-6 months depending on requirements.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                   Is my data safe with AERONIX?
                   <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                   We follow strict Privacy & Policy guidelines to ensure your data and project ideas are encrypted and secured.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                   What are your payment terms?
                   <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                  Typically, we take 40% upfront, 30% after the milestone, and the remaining 30% upon final delivery.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                   Can you redesign an existing website?
                   <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                  Yes! We can modernize your current website with a fresh look and better performance like our current AERONIX theme.
                </div>
            </div>

            <div class="faq-item" style="background: #1a1a1a; margin-bottom: 15px; border-radius: 8px; border: 1px solid #333; overflow: hidden;">
                <button class="faq-btn" onclick="toggleFAQ(this)" style="width: 100%; padding: 20px; background: none; border: none; display: flex; justify-content: space-between; align-items: center; cursor: pointer; color: white; font-size: 18px; font-weight: 600; text-align: left;">
                  Is AERONIX hiring new developers?
                  <span style="color: #38bdf8; transition: transform 0.3s;">+</span>
                </button>
                <div class="faq-content" style="display: none; padding: 0 20px 20px; color: #a0aec0; line-height: 1.6;">
                  We are always looking for talent. Check our BLOG or Careers section regularly for job openings.
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function toggleFAQ(button) {
      const content = button.nextElementSibling;
      const icon = button.querySelector('span');
    
      // Toggle content
        if (content.style.display === "block") {
          content.style.display = "none";
          icon.innerText = "+";
          icon.style.transform = "rotate(0deg)";
        } else {
          content.style.display = "block";
          icon.innerText = "-";
          icon.style.transform = "rotate(180deg)";
        }
    }
</script>

<?php include 'includes/footer.php'; ?>