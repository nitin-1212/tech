<?php
// footer.php
?>
<link rel="stylesheet" href="./assets/css/footer.css">
<footer class="main-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="footer-logo">
                        <img src="./assets/images/tc new.png" alt="">
                       
                    </div>
                </div>
                <!-- div class="col-md-6 text-end position-relative">

                </div -->
            </div>
        </div>
    </div>

    <div class="footer-content">
        <div class="container">
            <div class="footer-grid">
                <!-- Col 1: About & Info -->
                <div class="footer-col">
                     <p>Building future-ready digital experiences with creativity, precision, and innovation</p>
                    <p style="margin-bottom: 20px; line-height: 1.6;">Best Training Institute in Jalandhar, Punjab. With 11 years in IT, TechCADD offers practical training, live projects, workshops, and certifications</p>
                    
                    <div class="info-block">
                        <p><strong>Add:</strong> Chadha business Part GT Road Phagwara near Bus Stand 2nd Floor</p>
                    </div>
                    
                    <div class="info-block">
                        <p><strong>Call:</strong> <a href="tel:+919781297802">+91-97812-97802</a></p>
                    </div>

                    <div class="info-block">
                        <p><strong>Email:</strong> <a href="mailto:info@techcadd.com">info@techcadd.com</a></p>
                    </div>
                </div>

                <!-- Col 2: Courses -->
                <div class="footer-col">
                    <h4>COURSES</h4>
                    <ul class="footer-links">
                        <li><a href="#">web designing course in Jalandhar</a></li>
                        <li><a href="#">AI course in Jalandhar</a></li>
                        <li><a href="#">cyber security course in Jalandhar</a></li>
                        <li><a href="#">digital marketing course in Jalandhar</a></li>
                        <li><a href="#">45 days training</a></li>
                        <li><a href="#">python course in Jalandhar</a></li>
                    </ul>
                </div>

                <!-- Col 3: Branches -->
                <div class="footer-col">
                    <h4>Branches</h4>
                    <ul class="footer-links">
                        <li><a href="#">JALANDHAR-1</a></li>
                        <li><a href="#">JALANDHAR-2</a></li>
                        <li><a href="#">PHAGWARA</a></li>
                        <li><a href="#">CHANDIGARH</a></li>
                        <li><a href="#">MAQSUDAN</a></li>
                        <li><a href="#">HOSHIARPUR</a></li>
                        <li><a href="#">LUDHIANA</a></li>
                    </ul>
                </div>

                <!-- Col 4: Location & Policies -->
                <div class="footer-col">
                    <h4>Our Location</h4>
                    <!-- Google Map -->
                    <div class="footer-map" style="margin-bottom: 15px; width: 100%; height: 150px; border-radius: 4px; overflow: hidden; border: 1px solid rgba(0,0,0,0.1);">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3412.068274367763!2d75.76951389999999!3d31.2188378!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391af55f3be8171f%3A0xad9cb9345374795f!2sPhagwara%20TechCADD%20Basic%20Computer%20Course%20%7C%20Digital%20Marketing%20Course%20%7C%20Computer%20Training%20center%20in%20Phagwara!5e0!3m2!1sen!2sin!4v1769084636075!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    
                    <!-- Policy Links underneath -->
                    <ul class="footer-links policies-list">
                        <li><a href="#">Term & Condition</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Refund Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom" style="background: rgba(0,0,0,0.2); padding: 15px 0; margin-top: 30px; text-align: center; border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="container">
            <p style="margin: 0; font-size: 14px; opacity: 0.7;">&copy; <?php echo date('Y'); ?> TechCADD Computer Education. All Rights Reserved.</p>
        </div>
    </div>
    
    <!-- Floating Action Buttons -->
    <div class="floating-actions">
        <a href="https://wa.me/919781297802" target="_blank"  class="float-btn whatsapp" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        <a href="tel:+919781297802" class="float-btn phone" title="Call Us"><i class="fas fa-phone"></i></a>
        <a href="mailto:info@techcadd.com" class="float-btn mail" title="Email Us"><i class="fas fa-envelope"></i></a>
        <a href="https://maps.google.com/?q=TechCADD+Phagwara" target="_blank" class="float-btn location" title="Location"><i class="fas fa-map-marker-alt"></i></a>
        <a href="mailto:hr@techcadd.com" class="float-btn jobs" title="Careers"><i class="fas fa-briefcase"></i></a>
    </div>

    <!-- Scroll Progress Button -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"/>
        </svg>
        <!-- <i class="fas fa-arrow-up"></i> -->
    </div>
</footer>


<?php
// Ensure course data is available
if (!isset($courses)) {
    include_once 'course-data.php';
}
?>

<?php include 'popup.php'; ?>

<script src="./assets/js/main.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-inject AOS attributes to common elements with diverse animations
        const animations = [
            // Headings
            { selector: 'h1', anim: 'fade-right' },
            { selector: 'h2', anim: 'fade-right' },
            { selector: 'h3', anim: 'fade-right' },
            { selector: 'h4', anim: 'fade-right' },
            
            // Text Content
            { selector: 'p', anim: 'fade-right' },
            { selector: 'ul.check-list li', anim: 'fade-right' },
            { selector: '.career-item', anim: 'fade-right' },
            { selector: '.highlight-item', anim: 'fade-right' },
            { selector: '.accordion-item', anim: 'fade-right' }, // Home FAQ
            { selector: '.acc-item', anim: 'fade-right' }, // Course Syllabus
            
            // Layout Elements
            { selector: '.hero-text', anim: 'fade-right' },
            { selector: '.hero-img', anim: 'fade-right' },
            { selector: '.course-card', anim: 'fade-right' },
            { selector: '.feature-card', anim: 'fade-right' },
            { selector: '.info-block', anim: 'fade-right' },
            { selector: '.footer-col', anim: 'fade-right' },
            { selector: '.contact-card', anim: 'fade-right' },
            { selector: '.tool-card', anim: 'fade-right' },
            { selector: '.floating-card', anim: 'fade-right' },
            { selector: '.decorative-svg', anim: 'fade-right' },
            { selector: '.about-img', anim: 'fade-right' },
            { selector: '.form-image', anim: 'fade-right' },
            { selector: '.form-content', anim: 'fade-right' },
            
            // Interactive
            { selector: '.btn', anim: 'fade-right' },
            { selector: '.enroll-btn', anim: 'fade-right' },
            { selector: '.final-cta', anim: 'fade-right' }
        ];

        animations.forEach(config => {
            const elements = document.querySelectorAll(config.selector);
            elements.forEach((el, index) => {
                // Skip if already has aos (manual override)
                if (el.hasAttribute('data-aos')) return;

                // Determine delay based on index for grid items
                let delay = (index % 6) * 100; // Stagger effect to 600ms
                
                el.setAttribute('data-aos', config.anim);
                el.setAttribute('data-aos-duration', '800');
                el.setAttribute('data-aos-easing', 'ease-out-cubic');
                
                if(!el.hasAttribute('data-aos-delay')) {
                    el.setAttribute('data-aos-delay', delay);
                }
            });
        });

        AOS.init({
            once: true, // Animate only once per scroll
            offset: 50, // Trigger offset
            duration: 800,
            mirror: false
        });
    });
</script>
