<?php
// Expected data
// $course, $modules, $reviews, $faqs, $careers
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $course['name']; ?> | TechCadd</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/course-details.css">
    <link rel="stylesheet" href="assets/css/common.css">
    <link rel="stylesheet" href="assets/css/popup.css">
 
    <link rel="stylesheet" href="assets/css/course-redesign.css">
    <script src="assets/js/main.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

</head>
<body>

<?php include 'navbar.php'; ?>

<!-- ================= HERO SECTION ================= -->
<section class="course-page-hero">
    <div class="container">
        <div class="hero-content">
            <div class="course-badges" data-aos="fade-up" data-aos-delay="100">
                <span class="badge-pill bg-white-glass">Development</span>
                <span class="badge-pill bg-white-glass">Design</span>
            </div>
            
            <h1 class="hero-title" data-aos="fade-up" data-aos-delay="200"><?php echo $course['name']; ?></h1>
            



        </div>
        

        <!-- Decorative Hero Icon -->
        <i class="fa-solid fa-code hero-svg-icon"></i>
    </div>
</section>

<!-- ================= MAIN LAYOUT ================= -->
<div class="course-page-wrapper">
    <div class="container">
        <!-- TABS -->
        <nav class="course-tabs" id="sticky-tabs">
            <a href="#overview-section" class="active"><i class="fa-regular fa-file-alt"></i> Overview</a>
             <a href="#curriculum-section"><i class="fa-regular fa-bookmark"></i> Curriculum</a>    
            <?php if(isset($why_choose) && !empty($why_choose)): ?>
                <a href="#why-techcadd-section"><i class="fa-solid fa-circle-check"></i> Why TechCADD</a>
            <?php endif; ?>
           
            <a href="#careers-section"><i class="fa-solid fa-briefcase"></i> Careers</a>

            <?php if(isset($faqs)): ?>
                <a href="#faqs-section"><i class="fa-regular fa-circle-question"></i> FAQs</a>
            <?php endif; ?>
        </nav>
    </div>

    <div class="container course-layout">
        
        <!-- LEFT COLUMN: Content -->
        <div class="main-column">



            <!-- SECTIONS WRAPPERS -->
            
            <!-- 1. OVERVIEW SECTION -->
            <div id="overview-section" class="tab-content-block">
                <!-- Course Description -->
                <div class="content-section">
                    <h3>Course Description</h3>
                    <p><?php echo $course['description']; ?></p>
                    <?php if(isset($course['overview_extra'])) echo $course['overview_extra']; ?>

                    <div class="learning-outcomes">
                        <h3>What you'll learn</h3>
                        <ul class="check-list">
                            <li><i class="fa-solid fa-check"></i> Learn the complete pipeline of this technology.</li>
                            <li><i class="fa-solid fa-check"></i> Build real-world projects and portfolio.</li>
                            <li><i class="fa-solid fa-check"></i> Master industry-standard tools and techniques.</li>
                            <li><i class="fa-solid fa-check"></i> Get certified and job-ready.</li>
                        </ul>
                    </div>
                </div>




                
                <!-- Mid Content CTA -->
                <?php if(isset($mid_content)) echo $mid_content; ?>

                <!-- Author More Courses Section (Dynamic) -->
                <?php
                // 1. Ensure course data is loaded
                if(!isset($courses)) {
                    // Try to include course-data.php assuming it's in the same dir
                    if(file_exists('course-data.php')){
                        include 'course-data.php';
                    }
                }

                // 2. Select 2 random courses (excluding 'default' and current if possible)
                if(isset($courses) && !empty($courses)):
                    $current_title = $course['name'] ?? '';
                    $details_courses = [];
                    
                    foreach($courses as $slug => $c_data) {
                        if($slug === 'default') continue;
                        // Simple check to avoid showing current course
                        if(strpos(strtolower($current_title), strtolower($c_data['title'])) !== false) continue;
                        
                        $details_courses[] = $c_data; // store data
                    }

                    // Shuffle and pick 2
                    shuffle($details_courses);
                    $display_author_courses = array_slice($details_courses, 0, 2);
                ?>
                <div class="author-courses-section">
                    <div class="author-courses-header">
                        <h3>Author More Courses</h3>
                        <!-- Link to services page -->
                        <a href="courses.php" class="more-link">More Courses...</a>
                    </div>
                    
                    <div class="author-courses-grid">
                        <?php foreach($display_author_courses as $ac): 
                            // Link
                            $ac_link = isset($ac['link']) ? $ac['link'] : '#';
                            // Description (if not available, generic text)
                            $ac_desc = isset($ac['description']) ? $ac['description'] : "Learn " . $ac['title'] . " with expert guidance.";
                        ?>
                        <div class="course-card vertical" data-title="<?php echo strtolower($ac['title']); ?>">
                            <div class="card-icon"><i class="fas fa-graduation-cap"></i></div>
                            <h3><?php echo $ac['title']; ?></h3>
                            <p><?php echo $ac_desc; ?></p>
                            <a href="<?php echo $ac_link; ?>" class="btn-small">View Course</a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>


            </div>

            <!-- 2. WHY TECHCADD SECTION -->
            <div id="why-techcadd-section" class="tab-content-block" style="display:none;">
                <?php if(isset($why_choose) && !empty($why_choose)): ?>
                <div class="content-section">
                    <h3><?php echo $section_titles['why_choose'] ?? 'Why Choose Us?'; ?></h3>
                    <?php if(isset($why_choose_intro)) echo "<p>$why_choose_intro</p>"; ?>
                    <div class="why-choose-grid">
                        <?php foreach($why_choose as $title => $desc): ?>
                        <div class="why-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <div>
                                <h4><?php echo $title; ?></h4>
                                <p><?php echo $desc; ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- 3. CURRICULUM SECTION -->
            <div id="curriculum-section" class="tab-content-block" style="display:none;">
                <div class="content-section">
                    <h3>Curriculum</h3>
                    <div class="accordion">
                        <?php foreach($modules as $i => $module): ?>
                        <div class="accordion-item <?php echo ($i === 0) ? 'open' : ''; ?>">
                            <button class="accordion-header">
                                <span class="module-title">
                                    <span style="color: var(--primary); font-weight: 800; margin-right: 10px;">0<?php echo $i+1; ?>.</span> 
                                    <?php echo strip_tags($module['title']); ?>
                                </span>
                                <i class="fa-solid fa-chevron-down"></i>
                            </button>
                            <div class="accordion-body">
                                <p><?php echo strip_tags($module['desc']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 3. CAREERS SECTION -->
            <div id="careers-section" class="tab-content-block" style="display:none;">
                <?php if(isset($careers) && !empty($careers)): ?>
                <div class="content-section">
                    <h3><?php echo $section_titles['careers'] ?? 'Career Opportunities'; ?></h3>
                    <?php if(isset($careers_intro)) echo "<p>$careers_intro</p>"; ?>
                    <div class="career-list">
                        <?php foreach($careers as $career): ?>
                        <div class="career-item">
                            <div class="career-icon">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <div class="career-text">
                                <h4><?php echo $career['title']; ?></h4>
                                <p><?php echo $career['desc']; ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>



            <!-- 5. FAQS SECTION -->
            <?php if(isset($faqs) && !empty($faqs)): ?>
            <div id="faqs-section" class="tab-content-block" style="display:none;">
                <div class="content-section">
                    <h3>Frequently Asked Questions</h3>
                    <div class="accordion">
                        <?php foreach($faqs as $i => $faq): ?>
                        <div class="accordion-item <?php echo ($i === 0) ? 'open' : ''; ?>">
                            <button class="accordion-header">
                                <span class="module-title"><?php echo $faq['q']; ?></span>
                                <i class="fa-solid fa-chevron-down"></i>
                            </button>
                            <div class="accordion-body">
                                <p><?php echo $faq['a']; ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            <!-- REVIEWS SECTION (Moved) -->
            <div id="reviews-section">
                <div class="content-section">
                    <h3>Student Reviews (<?php echo count($reviews); ?>)</h3>
                    <div class="review-list">
                        <?php foreach($reviews as $review): ?>
                        <div class="review-item">
                            <div class="review-avatar">
                               <?php echo strtoupper(substr($review['name'], 0, 1)); ?>
                            </div>
                            <div class="review-content">
                                 <div class="review-head">
                                     <h4><?php echo $review['name']; ?></h4>
                                     <div class="stars">
                                         <i class="fa-solid fa-star"></i>
                                         <i class="fa-solid fa-star"></i>
                                         <i class="fa-solid fa-star"></i>
                                         <i class="fa-solid fa-star"></i>
                                         <i class="fa-solid fa-star"></i>
                                     </div>
                                 </div>
                                 <p>“<?php echo $review['text']; ?>”</p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            

            </div>
            </div>
            <?php endif; ?>

        </div>



        <!-- RIGHT COLUMN: Sidebar -->
        <aside class="course-sidebar" data-aos="fade-left" data-aos-delay="500">

            <!-- Video/Price Card -->
            <div class="sidebar-widget video-widget">
                <div class="video-thumbnail">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=600&auto=format&fit=crop" alt="Course Preview">
                    <button class="play-btn"><i class="fa-solid fa-play"></i></button>
                    <div class="overlay"></div>
                </div>
                
                <div class="price-area">
                    <!-- Pricing removed -->
                    
                    <div class="course-meta-list">
                        <div class="meta-item">
                            <span class="meta-label">Instructor:</span>
                            <span class="meta-value">TechCADD</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Duration:</span>
                            <span class="meta-value"><?php echo $course['duration']; ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Lectures:</span>
                            <span class="meta-value">22 Sections</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Enrolled:</span>
                            <span class="meta-value">1200+</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Skill Level:</span>
                            <span class="meta-value"><?php echo $course['level'] ?? 'Beginner'; ?></span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Language:</span>
                            <span class="meta-value">English</span>
                        </div>
                         <div class="meta-item">
                            <span class="meta-label">Quiz:</span>
                            <span class="meta-value">Yes</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Certificate:</span>
                            <span class="meta-value">Yes</span>
                        </div>
                    </div>
                    
                    <div class="sidebar-contact-box">
                        <p class="inquiry-text">More inquiry about course.</p>
                        <a href="tel:+919781297802" class="contact-btn-lg">
                            <i class="fa-solid fa-phone"></i> +91 97812-97802
                        </a>
                    </div>
                </div>
            </div>



            <!-- Follow Us Widget -->
            <div class="sidebar-widget follow-us-widget">
                <h4>Follow Us</h4>
                <div class="social-links-grid">
                    <a href="#" class="social-btn facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-btn youtube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" class="social-btn instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-btn twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="social-btn linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Enquiry Form (Get in Touch) -->
            <div id="enquiry" class="sidebar-widget contact-widget">
                <form method="post" action="process_form.php" class="styled-form">
                    <h3 class="form-title">Enquire Now</h3>
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="+91 98765 43210" required>
                    </div>

                    <div class="form-group">
                        <label>Course or Service</label>
                        <input type="text" name="course" value="<?php echo $course['name']; ?>" placeholder="e.g. AI/ML, Programming, Web..." readonly>
                    </div>

                    <div class="form-group">
                        <label>Your Message</label>
                        <textarea name="message" placeholder="Type your message here..." rows="4"></textarea>
                    </div>

                    <button type="submit" class="btn-primary btn-block">SEND MESSAGE</button>
                </form>
            </div>
            


        </aside>

    </div>
</div>


<?php include 'footer.php'; ?>

<script>
    AOS.init({
        duration: 1000,
        once: true
    });
    
    // Accordion Logic
    document.querySelectorAll('.accordion-header').forEach(btn => {
        btn.addEventListener('click', () => {
            const currentItem = btn.parentElement;
            const parent = currentItem.parentElement;
            
            // Close all other items in the same container
            parent.querySelectorAll('.accordion-item').forEach(item => {
                if (item !== currentItem) {
                    item.classList.remove('open');
                }
            });

            // Toggle current item
            currentItem.classList.toggle('open');
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        const tabs = document.querySelectorAll('.course-tabs a');
        const sections = document.querySelectorAll('.main-column .tab-content-block');

        function activateTab(id) {
            sections.forEach(sec => sec.style.display = 'none');
            tabs.forEach(tab => tab.classList.remove('active'));

            const target = document.getElementById(id);
            const activeTab = document.querySelector(`.course-tabs a[href="#${id}"]`);

            if (target && activeTab) {
                target.style.display = 'block';
                activeTab.classList.add('active');
            }
        }

        tabs.forEach(tab => {
            tab.addEventListener('click', e => {
                e.preventDefault();
                const id = tab.getAttribute('href').replace('#', '');
                activateTab(id);
                history.pushState(null, '', `#${id}`);
            });
        });

        // Load correct tab on refresh
        const hash = window.location.hash.replace('#', '');
        activateTab(hash || 'overview-section');
    });
</script>

</body>
</html>
