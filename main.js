// Consolidated Main JS
document.addEventListener("DOMContentLoaded", () => {

  // =========================================
  // ROBUST DROPDOWN LOGIC (Desktop Hover + Mobile Click)
  // =========================================
  const dropdowns = document.querySelectorAll(".dropdown");

  dropdowns.forEach(dropdown => {
    const btn = dropdown.querySelector(".dropbtn");
    const menu = dropdown.querySelector(".dropdown-content");
    let closeTimer;

    if (!dropdown || !btn || !menu) return;

    // Desktop: Hover Effects
    dropdown.addEventListener("mouseenter", () => {
      if (window.innerWidth >= 1024) {
        clearTimeout(closeTimer);
        closeAllDesktop();
        menu.classList.add("show");
      }
    });

    dropdown.addEventListener("mouseleave", () => {
      if (window.innerWidth >= 1024) {
        closeTimer = setTimeout(() => {
          menu.classList.remove("show");
        }, 200);
      }
    });

    // Mobile: Click Toggle
    btn.addEventListener("click", (e) => {
      // Prevent default behavior for link
      if (window.innerWidth < 1024) {
        e.preventDefault();
        e.stopPropagation(); // Stop bubbling

        // Close other open dropdowns on mobile if needed, or just toggle this one
        dropdown.classList.toggle("open");
      }
    });
  });

  function closeAllDesktop() {
    document.querySelectorAll(".dropdown-content").forEach(m =>
      m.classList.remove("show")
    );
  }

  // =========================================
  // GLASSMORPHISM MOUSE TRACKING
  // =========================================
  const cards = document.querySelectorAll(".course-card");
  cards.forEach(card => {
    card.addEventListener("mousemove", (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;

      card.style.setProperty("--mouse-x", `${x}px`);
      card.style.setProperty("--mouse-y", `${y}px`);
    });
  });

  // =========================================
  // GALLERY FILTERING
  // =========================================
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');

  if (filterBtns.length > 0) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filterValue = btn.getAttribute('data-filter');

        galleryItems.forEach(item => {
          if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
            item.classList.remove('hide');
            item.classList.add('show');
          } else {
            item.classList.remove('show');
            item.classList.add('hide');
          }
        });
      });
    });
  }

  // =========================================
  // FAQ ACCORDION LOGIC
  // =========================================
  const faqQuestions = document.querySelectorAll('.faq-question');

  if (faqQuestions.length > 0) {
    faqQuestions.forEach(question => {
      question.addEventListener('click', () => {
        const currentItem = question.parentElement;
        const isActive = currentItem.classList.contains('active');

        // Close all other FAQs
        document.querySelectorAll('.faq-item').forEach(item => {
          item.classList.remove('active');
        });

        // Toggle current FAQ
        if (!isActive) {
          currentItem.classList.add('active');
        }
      });
    });
  }

  // =========================================
  // MOBILE MENU TOGGLE LOGIC
  // =========================================
  const mobileBtn = document.getElementById('mobile-menu-btn');
  const nav = document.querySelector('.navbar nav');

  if (mobileBtn && nav) {
    mobileBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      nav.classList.toggle('active');
      const icon = mobileBtn.querySelector('i');
      if (nav.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
      } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
      }
    });

    document.addEventListener('click', (e) => {
      if (nav.classList.contains('active') && !nav.contains(e.target) && !mobileBtn.contains(e.target)) {
        nav.classList.remove('active');
        const icon = mobileBtn.querySelector('i');
        if (icon) {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      }
    });
  }

  // =========================================
  // SCROLL PROGRESS BUTTON
  // =========================================
  const progressPath = document.querySelector('.progress-wrap path');
  const progressWrap = document.querySelector('.progress-wrap');

  if (progressPath && progressWrap) {
    const pathLength = progressPath.getTotalLength();
    progressPath.style.transition = 'none';
    progressPath.style.strokeDasharray = pathLength + ' ' + pathLength;
    progressPath.style.strokeDashoffset = pathLength;
    progressPath.getBoundingClientRect();
    progressPath.style.transition = 'stroke-dashoffset 10ms linear';

    const updateProgress = () => {
      const scroll = window.scrollY;
      const height = document.documentElement.scrollHeight - window.innerHeight;
      const progress = pathLength - (scroll * pathLength / height);
      progressPath.style.strokeDashoffset = progress;
    }

    updateProgress();
    window.addEventListener('scroll', updateProgress);

    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) {
        progressWrap.classList.add('active-progress');
      } else {
        progressWrap.classList.remove('active-progress');
      }
    });

    progressWrap.addEventListener('click', (event) => {
      event.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

});
