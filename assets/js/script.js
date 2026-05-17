/* ==============================================================
   AERONIX - SIDEBAR & SEARCH ( Navbar & Mobile Menu ) START
   ============================================================== */
document.addEventListener('DOMContentLoaded', () => {
    // Element selectors
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    const closeMenu = document.getElementById('closeMenu');
    const mobileSearchBtn = document.getElementById('mobileSearchBtn');
    
    const searchField = document.getElementById('searchField');
    const searchToggleBtn = document.getElementById('searchToggle');
    const searchClose = document.getElementById('closeSearch');
    const searchInput = document.getElementById('searchInput');
    const suggestionBox = document.getElementById('searchSuggestions');

    /* ==========================================
       1. Menu Drawer Logic (Hamburger & Cross)
       ========================================== */
    const toggleMenu = (action) => {
        if (action === 'open') {
            navLinks.classList.add('active');
            hamburger.classList.add('open');
            document.body.style.overflow = 'hidden';
        } else {
            navLinks.classList.remove('active');
            hamburger.classList.remove('open');
            document.body.style.overflow = 'initial';
        }
    };

    if (hamburger) {
        hamburger.addEventListener('click', () => toggleMenu('open'));
    }

    // Inside dradwer cross button logic
    if (closeMenu) {
        closeMenu.addEventListener('click', () => toggleMenu('close'));
    }

    /* ==========================================
       3. Search Logic (Right to Left Slide)
       ========================================== */
    const openSearch = (e) => {
        if (e) e.preventDefault();
        
        // If search is opened from mobile menu, close the menu first
        toggleMenu('close');

        if (searchField) {
            searchField.classList.add('active');
  
            if (searchInput) {
                setTimeout(() => searchInput.focus(), 400);
            }
        }
    };

    // Desktop navbar search icon logic
    if (searchToggleBtn) {
        searchToggleBtn.addEventListener('click', openSearch);
    }

    // Mobile drawer inside search icon logic
    if (mobileSearchBtn) {
        mobileSearchBtn.addEventListener('click', openSearch);
    }

    // Search close logic
    if (searchClose) {
        searchClose.addEventListener('click', () => {
            searchField.classList.remove('active');
            document.body.style.overflow = 'initial';
        });
    }

    /* ==========================================
       3. Mobile Submenu (Accordion Style)
       ========================================== */
    document.querySelectorAll('.dropbtn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                e.preventDefault();
                const dropdown = btn.nextElementSibling; // .dropdown-content
                
                document.querySelectorAll('.dropdown-content').forEach(content => {
                    if (content !== dropdown) content.style.display = 'none';
                });

                // Dropdown toggle logic
                if (dropdown.style.display === 'block') {
                    dropdown.style.display = 'none';
                } else {
                    dropdown.style.display = 'block';
                }
            }
        });
    });

    /* ==========================================
      4. Suggestion Box Control (AERONIX Standard)
       ========================================== */
    if (searchInput && suggestionBox) {
      searchInput.addEventListener('input', function() {
        console.log("Input event triggered! Query: " + this.value);
        let query = this.value.trim();
        
        if (query.length > 1) { // 2 or more characters for better suggestions
            // fetch_suggestions.php file suggestion logic handle
            fetch('fetch_suggestions.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'query=' + encodeURIComponent(query)
            })
            .then(response => response.text())
            .then(data => {
                if (data.trim() !== "") {
                    suggestionBox.innerHTML = data;
                    suggestionBox.style.display = 'block'; 
                } else {
                    suggestionBox.style.display = 'none';
                }
            })
            .catch(error => console.error('Error:', error));
        } else {
            suggestionBox.style.display = 'none';
          }
      });
    }

  // clicking on suggestion item logic
    window.selectItem = function(val) {
      if (searchInput) {
        searchInput.value = val;
        suggestionBox.style.display = 'none';
        searchInput.closest('form').submit(); // Directly submit the form after selecting a suggestion
      }
    };
  

  // Search area click outside logic
  window.addEventListener('click', (e) => {
    const searchField = document.querySelector('.search-field');
    const suggestionBox = document.getElementById('searchSuggestions');

    if (searchField && e.target === searchField) {
        searchField.classList.remove('active');
        document.body.style.overflow = 'initial';
    }

    // Suggestion box outside click logic
    if (suggestionBox && !suggestionBox.contains(e.target) && e.target.id !== 'searchInput') {
        suggestionBox.style.display = 'none';
    }
  });
});
// ==============================================================
//  SIDEBAR & SEARCH ( Navbar & Mobile Menu ) END
// ==============================================================

// ==============================================================
//  ABOUT SECTION START
// ==============================================================

document.addEventListener("DOMContentLoaded", () => {
  const stats = document.querySelectorAll(".stat-item strong");
  const aboutSection = document.querySelector(".about");

  // 1. Optimized Counter Animation 
  const startCounter = (el) => {
    const text = el.innerText.trim();
    const target = parseInt(text.replace(/[^0-9]/g, '')); 
    const suffix = text.replace(/[0-9]/g, '');
    
    if (isNaN(target)) return; 

    let startTime = null;
    const duration = 2000; // 2 seconds

    const step = (timestamp) => {
      if (!startTime) startTime = timestamp;
      const progress = Math.min((timestamp - startTime) / duration, 1);
      
      // Easing function (optional) - easeOutQuad
      const easeProgress = progress * (2 - progress);
      
      const currentCount = Math.floor(easeProgress * target);
      el.innerText = currentCount + suffix;

      if (progress < 1) {
        window.requestAnimationFrame(step);
      } else {
        el.innerText = target + suffix;
      }
    };

    window.requestAnimationFrame(step);
  };

  // 2. Intersection Observer Logic
  const observerOptions = {
    threshold: 0.1, 
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        // Animation trigger
        entry.target.classList.add("reveal-active");
        
        stats.forEach((stat) => startCounter(stat));
         
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  if (aboutSection) {
    observer.observe(aboutSection);
  }
});
// ==============================================================
// ABOUT SECTION END
// ==============================================================

// ==============================================================
// LATEST PROJECTS SECTION TOGGLE LOGIC START
//==============================================================

document.addEventListener('DOMContentLoaded', function() {
    
    // --- 1. Toggle Button Logic ---
    const toggleBtns = document.querySelectorAll('.project-toggle-btn');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            toggleBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            console.log("Filter changed to: " + this.getAttribute('data-filter'));
        });
    });

    // --- 2. Video Play/Pause and Sound ---
    const video = document.getElementById('mainProjectVideo');
    const ctrlBtn = document.getElementById('videoControlBtn');

    if (video && ctrlBtn) {
        // Video control function
        function toggleVideo() {
            if (video.paused) {
                video.play();
                video.muted = false; // Sound on
                ctrlBtn.innerHTML = "||"; // Pause icon
            } else {
                video.pause();
                ctrlBtn.innerHTML = "▶"; // Play icon
            }
        }

        // Button click event
        ctrlBtn.addEventListener('click', function(e) {
            e.stopPropagation(); 
            toggleVideo();
        });

        // Video click event
        video.addEventListener('click', toggleVideo);
    }
});
// ==============================================================
//  LATEST PROJECTS SECTION TOGGLE LOGIC END
// ==============================================================

// ==============================================================
// WORKFLOW SECTION ANIMATION LOGIC START
// ==============================================================

document.addEventListener("DOMContentLoaded", () => {

  const workflowCards = document.querySelectorAll(".workflow-card");
  const workflowSection = document.querySelector(".workflow");

  // --- Workflow Animation Logic ---
  const workflowObserverOptions = {
    threshold: 0.15,
  };

  const workflowObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
       
        workflowCards.forEach((card, index) => {
          setTimeout(() => {
            card.classList.add("reveal-active");
          }, index * 200); 
        });
        
        workflowObserver.unobserve(entry.target);
      }
    });
  }, workflowObserverOptions);

  if (workflowSection) {
    workflowObserver.observe(workflowSection);
  }
});
// ==============================================================
// WORKFLOW SECTION ANIMATION LOGIC END
// ==============================================================

// ==============================================================
// TESTIMONIAL CARDS RATING LOGIC START
// ==============================================================

document.querySelectorAll(".testimonial-card").forEach(card => {

  const rating = parseInt(card.dataset.rating, 10);
  const ratingEl = card.querySelector(".rating");

  ratingEl.innerHTML = "★".repeat(rating) + "☆".repeat(5 - rating);
  });

  document.addEventListener("DOMContentLoaded", () => {
  const track = document.querySelector(".testimonial-track");
  const cards = Array.from(document.querySelectorAll(".testimonial-card"));

  const gap = 30;
  let index = 0;
  let cardWidth;
  let visibleCards;

  // ---------- helpers ----------
  function calcSizes() {
    visibleCards =
      window.innerWidth > 992 ? 3 :
      window.innerWidth > 768 ? 2 : 1;

    cardWidth = cards[0].offsetWidth + gap;
  }

  // ---------- clone ----------
  if (typeof track !== 'undefined' && track !== null && typeof cards !== 'undefined' && cards.length > 0) {
    
    const clones = cards.slice(0, visibleCards).map(card => {
        const clone = card.cloneNode(true);
        clone.classList.add("clone");
        return clone;
    });

    clones.forEach(c => track.appendChild(c));
    const allCards = track.children;
  
    if (typeof calcSizes === "function") {
        calcSizes();
    }

  } else {
    console.log("Carousel elements not found on this page. Skipping clone logic.");
  }

  // ---------- move ----------
  function move(withTransition = true) {
    track.style.transition = withTransition
      ? "transform 0.8s cubic-bezier(0.4,0,0.2,1)"
      : "none";

    track.style.transform = `translateX(${-index * cardWidth}px)`;
  }

  // ---------- autoplay ----------
  function next() {
    index++;
    move(true);

    // when clone reached
    if (index === cards.length) {
      setTimeout(() => {
        index = 0;
        move(false); // instant reset, no animation
      }, 820); // must be slightly more than transition
    }
  }

  let timer = setInterval(next, 4000);

  // ---------- pause ----------
  const slider = document.querySelector(".testimonial-slider");
  slider.addEventListener("mouseenter", () => clearInterval(timer));
  slider.addEventListener("mouseleave", () => {
    timer = setInterval(next, 4000);
  });

  // ---------- resize ----------
  window.addEventListener("resize", () => {
    calcSizes();
    move(false);
  });
});
// ==============================================================
// TESTIMONIAL CARDS RATING LOGIC END
// ==============================================================