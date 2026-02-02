<?php
// index.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">                                                                                          
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>techcadd Phagwara – IT Services & Courses</title>
<meta name="description" content="TechCADD Phagwara offers professional IT training in Web Development, Digital Marketing, CAD, and more. Best Computer Institute in Phagwara for job-oriented courses.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<link rel="stylesheet" href="./assets/css/gallery.css">


<link rel="stylesheet" href="./assets/css/common.css?v=1.1">
<link rel="stylesheet" href="./assets/css/home.css?v=1.1">

</head>

<body>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- HERO -->
 <section class="hero">

  <div class="hero-text">
    <h1>IT Services & <br><span class="circled-c">C</span>ourses</h1>
    <h2>techcadd Phagwara</h2>
    <p>TechCadd Phagwara is a leading IT training and technology solutions provider offering job-oriented courses and industry-ready services in Web Development, AI, Data Science, Cybersecurity, and Digital Marketing. With practical, project-based learning, expert mentorship, and placement assistance, we empower students, professionals, and businesses for digital success.</p><br>
    <a href="courses.php" class="btn">Get Started →</a>
  </div>

  <div class="hero-visual">

    
    <div class="img-wrapper">
      <img src="./assets/images/gourav_sir.png" class="hero-img" alt="techcadd Hero">
    </div>

    <!-- Decorative Floating SVGs -->
    <div class="hero-svg icon-web">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#4facfe" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="16 18 22 12 16 6"></polyline>
            <polyline points="8 6 2 12 8 18"></polyline>
        </svg>
    </div>

    <div class="hero-svg icon-ai" aria-hidden="true">
        <svg width="45" height="45" viewBox="0 0 24 24" fill="none" stroke="#00f260" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"></circle>
            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
        </svg>
    </div>

    <div class="hero-svg icon-sec">
        <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="#ff00e6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
        </svg>
    </div>

    <div class="hero-svg icon-rocket">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#FF9800" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
             <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
             <path d="M12 15l-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path>
             <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path>
             <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path>
        </svg>
    </div>

    <!-- Decorative Floating SVGs (Colorful 3D Style) -->
    <div class="hero-svg icon-bulb-3d">
        <svg width="60" height="60" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M32 2C20.9 2 12 10.9 12 22C12 30.2 16.9 37.1 23.8 40.2L24 45C24 47.2 25.8 49 28 49H36C38.2 49 40 47.2 40 45V40.2C47.1 37.1 52 30.2 52 22C52 10.9 43.1 2 32 2Z" fill="#FFD700"/>
            <path d="M24 45H40V49H24V45Z" fill="#E0E0E0"/>
            <path d="M24 51H40V55H24V51Z" fill="#E0E0E0"/>
            <path d="M27 57H37C37 59.2 35.2 61 33 61H31C28.8 61 27 59.2 27 57Z" fill="#444444"/>
            <path d="M32 10V16" stroke="#F57C00" stroke-width="3" stroke-linecap="round"/>
            <path d="M32 2L32 6" stroke="#FFA000" stroke-width="3" stroke-linecap="round"/>
            <path d="M48 22H52" stroke="#FFA000" stroke-width="3" stroke-linecap="round"/>
            <path d="M12 22H16" stroke="#FFA000" stroke-width="3" stroke-linecap="round"/>
            <circle cx="38" cy="18" r="4" fill="white" fill-opacity="0.5"/>
        </svg>
    </div>

    <div class="hero-svg icon-clock-3d">
        <svg width="55" height="55" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="32" cy="34" r="22" fill="#FF4081"/>
            <circle cx="32" cy="34" r="16" fill="white"/>
            <path d="M10 14L18 22" stroke="#FFD700" stroke-width="6" stroke-linecap="round"/>
            <path d="M54 14L46 22" stroke="#FFD700" stroke-width="6" stroke-linecap="round"/>
            <path d="M32 34V24" stroke="#333" stroke-width="3" stroke-linecap="round"/>
            <path d="M32 34L38 38" stroke="#333" stroke-width="3" stroke-linecap="round"/>
            <path d="M32 8V12" stroke="#FFD700" stroke-width="4" stroke-linecap="round"/>
        </svg>
    </div>

    <div class="hero-svg icon-thumb-3d">
        <svg width="55" height="55" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 32H20V54H12C9.8 54 8 52.2 8 50V36C8 33.8 9.8 32 12 32Z" fill="#7C4DFF"/>
            <path d="M20 32H44C46.8 32 49.3 33.5 50.6 35.9L55.1 44.9C55.7 46 56 47.2 56 48.5V50C56 52.2 54.2 54 52 54H20V32Z" fill="#B388FF"/>
            <path d="M20 32L24 16C24.8 12.8 28.5 11.2 31.4 13.1C32.8 14 33.5 15.7 33.1 17.3L30 32" stroke="#B388FF" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="16" cy="48" r="2" fill="#3D5AFE"/>
        </svg>
    </div>

    <!-- Floating Card 1: Top Right -->
    <div class="floating-card card-top">
        <span class="card-icon"><i class="fas fa-star"></i></span>
        <div class="card-text">
            <strong>5000+</strong>
            <span>Students Trained</span>
        </div>
    </div>

    <!-- Floating Card 2: Bottom Left -->
    <div class="floating-card card-bottom">
        <div class="card-text">
            <strong>techcadd</strong>
            <span>Your Technology Partner</span>
        </div>
    </div>
  </div>
    
</section>



<!-- FEATURES -->
<section class="features-section theme-bg">
  <div class="features-bg-anim">
    <svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" viewBox="0 0 1200 600" preserveAspectRatio="xMidYMid slice">
      <defs>
        <style>
            .dot { transform-box: fill-box; transform-origin: center; opacity: 0.7; }
            .color-1 { fill: #2e5cb8; } /* Dark Blue */
            .color-2 { fill: #1d4ac9; } /* Medium Blue */
            .color-3 { fill: #464e76; } /* Light Blue */
            .color-4 { fill: #1e3a8a; } /* Deep Navy */
            
            @keyframes heartbeat {
                0% { transform: scale(1); }
                15% { transform: scale(1.15); }
                30% { transform: scale(1); }
                45% { transform: scale(1.15); }
                60% { transform: scale(1); }
                100% { transform: scale(1); }
            }
            
            @keyframes shuffleFloat {
                0% { transform: translate(0, 0) scale(1); }
                33% { transform: translate(10px, -15px) scale(1.1); }
                66% { transform: translate(-10px, 10px) scale(0.9); }
                100% { transform: translate(0, 0) scale(1); }
            }

            .anim-heartbeat { animation: heartbeat 3s ease-in-out infinite; }
            .anim-shuffle { animation: shuffleFloat 6s ease-in-out infinite; }
        </style>
      </defs>
      <g>
        <?php
        // Generate random dots
        for ($i = 0; $i < 60; $i++) {
            $cx = rand(0, 100) . "%";
            $cy = rand(0, 100) . "%";
            $r = rand(4, 14); // Radius
            $colorClass = 'color-' . rand(1, 4);
            $animClass = rand(0, 1) ? 'anim-heartbeat' : 'anim-shuffle';
            $delay = rand(0, 50) / 10; // 0 to 5s delay
            $duration = rand(30, 80) / 10; // 3 to 8s duration
            
            echo "<circle cx='$cx' cy='$cy' r='$r' class='dot $colorClass $animClass' style='animation-delay: -{$delay}s; animation-duration: {$duration}s;' />";
        }
        ?>
      </g>
    </svg>
  </div>
  <div class="features-container">
    
    <!-- Card 1 -->
    <div class="feature-card">
      <div class="icon">
        <!-- Graduation Cap Icon -->
        <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 0 6-1 6-1"/></svg>
      </div>
      <h3>Collaborative Projects</h3>
      <p>Elevate Your Skills at techcadd The Premier Computer Training Center in Phagwara</p>
    </div>

    <!-- Card 2 -->
    <div class="feature-card">
      <div class="icon">
        <!-- Teacher/Presentation Icon -->
        <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h20"/><path d="M21 3v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V3"/><path d="M7 21h10"/><path d="M15 21v-6a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v6"/></svg>
      </div>
      <h3>Learn From Experts</h3>
      <p>Gain top-notch skills from experts at the best computer training institute in Phagwara</p>
    </div>

    <!-- Card 3 -->
    <div class="feature-card">
      <div class="icon">
        <!-- Open Book Icon -->
        <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
      </div>
      <h3>Diploma Courses</h3>
      <p>Join diploma courses at the best computer training institutes in Phagwara!</p>
    </div>

    <!-- Card 4 -->
    <div class="feature-card">
      <div class="icon">
        <!-- Certificate Icon -->
        <svg viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7" /><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88" /></svg>
      </div>
      <h3>Certificate Program</h3>
      <p>Enhance your skills with certificate programs at computer training institutes in Phagwara</p>
    </div>

  </div>
</section>

<!-- BIDIRECTIONAL MARQUEE -->
<section class="marquee-section">
  <!-- Background Decorative SVG -->
  <div class="marquee-bg-svg">
      <svg width="500" height="500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round">
          <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
          <line x1="8" y1="21" x2="16" y2="21"></line>
          <line x1="12" y1="17" x2="12" y2="21"></line>
          <path d="M10 9l-2 2 2 2"></path>
          <path d="M14 9l2 2-2 2"></path>
      </svg>
  </div>
  <div class="section-header center-text" style="padding-bottom: 40px;">
    <h2 class="section-title">Technologies We Master</h2>
    <p class="section-subtitle">From AI to Cloud, from Web Development to CAD/CAM – we train you on the latest and most in-demand technologies to build a successful career.</p>
  </div>
    <!-- Row 1: Left -->
    <div class="marquee-row">
        <div class="marquee-track scroll-left">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg" alt="Python">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/java/java-original.svg" alt="Java">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg" alt="React">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/angular/angular-original.svg" alt="Angular">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg" alt="Node">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg" alt="PHP">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg" alt="Laravel">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg" alt="MySQL">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mongodb/mongodb-original.svg" alt="Mongo">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/amazonwebservices/amazonwebservices-original-wordmark.svg" alt="AWS">
            <!-- Duplicate -->
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg" alt="Python">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/java/java-original.svg" alt="Java">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg" alt="React">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/angular/angular-original.svg" alt="Angular">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg" alt="Node">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg" alt="PHP">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg" alt="Laravel">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg" alt="MySQL">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mongodb/mongodb-original.svg" alt="Mongo">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/amazonwebservices/amazonwebservices-original-wordmark.svg" alt="AWS">
        </div>
    </div>
    
    <!-- Row 2: Right -->
    <div class="marquee-row">
        <div class="marquee-track scroll-right">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg" alt="HTML">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg" alt="CSS">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg" alt="JS">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg" alt="TS">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/docker/docker-original.svg" alt="Docker">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original.svg" alt="Git">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/linux/linux-original.svg" alt="Linux">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vscode/vscode-original.svg" alt="VSCode">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg" alt="Figma">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/photoshop/photoshop-original.svg" alt="PS">
             <!-- Duplicate -->
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg" alt="HTML">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg" alt="CSS">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg" alt="JS">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg" alt="TS">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/docker/docker-original.svg" alt="Docker">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original.svg" alt="Git">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/linux/linux-original.svg" alt="Linux">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/vscode/vscode-original.svg" alt="VSCode">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg" alt="Figma">
            <img src="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/photoshop/photoshop-original.svg" alt="PS">
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about-section" id="about-sec">
  <div class="container">
    <div class="col-img">
        <div class="about-img-wrapper">
          <img src="./assets/images/extracted/about_image.jpg" alt="About techcadd" class="about-img" loading="lazy">
          <div class="experience-badge">
            <span class="years">15+</span>
            <span class="text">Years of Experience</span>
          </div>
        </div>
      </div>
      <div class="col-text">
<span class="section-tag">About TechCadd</span><br>
<h2>Your trusted computer training center in Phagwara, where quality education meets modern technology.</h2>

<p>
TechCadd is a leading computer institute in Phagwara, offering industry-focused courses in digital marketing, web development, graphic designing, advanced Excel, and more. Our programs are designed to equip students with practical skills for today’s competitive job market.
</p>

<ul class="check-list">
  <li>Expert Industry Trainers</li>
  <li>Job-Oriented Courses</li>
  <li>Flexible Learning Plans</li>
  <li>Concept-Based Training</li>
  <li>Personal Attention</li>
</ul>

        <!-- <button class="btn">Read More →</button> -->
      </div>
    </div>
  </div>
</section>

<!-- WHY CHOOSE TECHCADD -->
<section class="why-modern">
  <div class="container">
    
    <!-- Header -->
    <div class="why-header text-center">
        <!-- <span class="tag-pill">WHY CHOOSE US</span> -->
        <h2>Know About <span class="highlight-text">TechCADD</span><br>Learning Platform</h2>
    </div>

    <div class="why-modern-grid-v2">
        
        <!-- Left Visual - Staggered Images -->
        <div class="why-visual-v2">
            <div class="img-box img-top">
                <img src="./assets/images/gourav_sirr2.jpg" alt="Student Success">
            </div>
            <div class="img-box img-bottom">
                <img src="./assets/images/extracted/about_image.jpg" alt="Mentorship">
            </div>
            <!-- Decorative colored box behind -->
            <div class="deco-box purple"></div> 
        </div>

        <!-- Right Content - List -->
        <div class="why-content-v2">
            <div class="why-list-item">
                <div class="icon-circle pink">
                    <i class="far fa-heart"></i>
                </div>
                <div>
                    <h4>Flexible Classes</h4>
                    <p>It is a long established fact that a reader will be distracted by this on readable content of when looking at its layout.</p>
                </div>
            </div>

            <div class="why-list-item">
                <div class="icon-circle blue">
                    <i class="far fa-file-alt"></i> <!-- Or book icon -->
                </div>
                <div>
                    <h4>Learn From Anywhere</h4>
                    <p>Sed distinctio repudiandae eos recusandae laborum eaque non eius lure suscipit laborum eaque non.</p>
                </div>
            </div>

            <div class="why-list-item">
                <div class="icon-circle purple">
                    <i class="fas fa-ribbon"></i>
                </div>
                <div>
                    <h4>Skill-Based Learning</h4>
                    <p>It is a long established fact that a reader will be distracted by this on readable content of when looking at its layout.</p>
                </div>
            </div>
        </div>

    </div>
  </div>
</section>


<!-- COURSES SECTION -->
<section class="courses-section">
  <div class="container column">
    <div class="section-header">
      <span class="section-tag">Our Courses</span>
      <h2>Explore Popular Courses</h2>
    </div>
    
    <div class="courses-grid">
      <!-- Course 1 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1526379095098-d400fd0bf935?auto=format&fit=crop&w=800&q=80" alt="Python Programming" class="course-img">
        </div>
        <h3>Python Programming</h3>
        <p>Master Python for Data Science and Web Dev.</p>
        <a href="course-python-programming.php" class="course-link">View Details →</a>
      </div>
      <!-- Course 2 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1547658719-da2b51169166?auto=format&fit=crop&w=800&q=80" alt="Web Designing" class="course-img">
        </div>
        <h3>Web Designing</h3>
        <p>Create stunning websites with HTML, CSS, JS.</p>
        <a href="course-web-designing.php" class="course-link">View Details →</a>
      </div>
      <!-- Course 3 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1533750516457-a7f992034fec?auto=format&fit=crop&w=800&q=80" alt="Digital Marketing" class="course-img">
        </div>
        <h3>Digital Marketing</h3>
        <p>SEO, SEM, SMM, and more to grow businesses.</p>
        <a href="course-digital-marketing.php" class="course-link">View Details →</a>
      </div>
      <!-- Course 4 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1555255707-c07966088b7b?auto=format&fit=crop&w=800&q=80" alt="ML & AI" class="course-img">
        </div>
        <h3>ML & AI</h3>
        <p>Master Machine Learning and Artificial Intelligence from scratch.</p>
        <a href="course-ml-ai.php" class="course-link">View Details →</a>
      </div>
      <!-- Course 5 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=800&q=80" alt="Full Stack Dev" class="course-img">
        </div>
        <h3>Full Stack Dev</h3>
        <p>Become a complete MERN/MEAN stack developer.</p>
        <a href="course-web-development.php" class="course-link">View Details →</a>
      </div>
      <!-- Course 6 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1626785774573-4b7993125651?auto=format&fit=crop&w=800&q=80" alt="Graphic Design" class="course-img">
        </div>
        <h3>Graphic Design</h3>
        <p>Master Photoshop, Illustrator, and CorelDraw.</p>
        <a href="course-graphic-designing.php" class="course-link">View Details →</a>
      </div>
       <!-- Course 7 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&w=800&q=80" alt="Cyber Security" class="course-img">
        </div>
        <h3>Cyber Security</h3>
        <p>Learn Ethical Hacking and Network Security.</p>
        <a href="basic-cybersecurity.php" class="course-link">View Details →</a>
      </div>
       <!-- Course 8 -->
      <div class="course-card">
        <div class="course-img-wrapper">
             <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800&q=80" alt="C / C++" class="course-img">
        </div>
        <h3>C / C++</h3>
        <p>Strong foundation in programming logic.</p>
        <a href="course-cpp.php" class="course-link">View Details →</a>
      </div>
    </div>
  </div>
</section>

<!-- POTENTIAL SECTION -->
<section class="potential-section theme-bg">
  <div class="container">
    <div class="col-text">
        <h2>Does Your Potential Acquire Superior Skills Today?</h2>
        <p>Join us to upgrade your skills and stay ahead in the competitive market.</p>
        <ul class="potential-list">
            <li>
                <div class="list-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#4facfe" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                </div>
                Certified Courses
            </li>
            <li>
                <div class="list-icon">
                     <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00f260" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                Flexible Timings
            </li>
            <li>
                <div class="list-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FF4081" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                </div>
                Affordable Fees
            </li>
        </ul>
        <a href="contact.php" class="btn">Apply Now →</a>
    </div>
    <div class="col-img potential-img-wrapper">
        <img src="./assets/images/extracted/cta_bg.png" alt="Students" class="potential-img">
        
        <!-- Experience/Growth Badge -->
        <div class="potential-badge">
            <span class="badge-icon"><i class="fas fa-rocket"></i></span>
            <span>Career Growth</span>
        </div>

        <!-- Decorative Floating Elements -->
        <div class="decorative-svg potential-svg-1">
             <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#FFD700" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
        </div>

        <div class="decorative-svg potential-svg-2">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#00f260" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
    </div>
  </div>
</section>

<!-- PHOTO GALLERY SECTION -->
<section class="gallery-section">
    <div class="container section-header center-text">
        <span class="section-tag">Our Gallery</span>
        <h2 class="section-title">TechCadd Jalandhar: Student Success & Training Gallery</h2>
        <p class="section-subtitle">Explore our latest student projects, classroom activities, and hands-on training sessions at TechCadd Jalandhar. See how we empower learners with real-world IT skills and industry exposure.</p>
    </div>

    <!-- Swiper Gallery -->
    <div class="container">
        <div class="swiper gallery-visual-diary">
            <div class="swiper-wrapper">
                <?php
                $carouselItems = [
                    [
                        "img" => "https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80",
                        "title" => "Tech Workshop",
                        "desc" => "Coding Bootcamp"
                    ],
                    [
                        "img" => "https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80",
                        "title" => "Annual Meetup",
                        "desc" => "Connecting Minds"
                    ],
                    [
                        "img" => "https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80",
                        "title" => "Collaborative Space",
                        "desc" => "Our Lab"
                    ],
                    [
                        "img" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80",
                        "title" => "Web Development",
                        "desc" => "Live Project"
                    ],
                    [
                        "img" => "https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80",
                        "title" => "Team Meeting",
                        "desc" => "Strategy & Planning"
                    ],
                     [
                        "img" => "https://images.unsplash.com/photo-1606761568499-6d2451b23c66?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80",
                        "title" => "Classroom",
                        "desc" => "Modern Learning"
                    ]
                ];

                foreach ($carouselItems as $item) {
                    echo '<div class="swiper-slide">
                            <div class="visual-card">
                                <img src="'.$item['img'].'" alt="'.$item['title'].'">
                                <div class="visual-overlay">
                                    <h3>'.$item['title'].'</h3>
                                    <p>'.$item['desc'].'</p>
                                </div>
                            </div>
                          </div>';
                }
                ?>
            </div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>
        </div>
        <!-- Custom Cursor -->
        <div class="cursor-drag" id="cursorDrag">
            <i class="fas fa-chevron-left"></i>
            <span>DRAG</span>
            <i class="fas fa-chevron-right"></i>
        </div>
    </div>
    


    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="assets/js/gallery-carousel.js"></script>
</section>

<!-- REVIEWS -->
<?php include 'student-reviews.php'; ?>

<!-- FOOTER -->
<?php include 'footer.php'; ?>



</body>
</html>











