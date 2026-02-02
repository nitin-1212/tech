<?php
// course-details.php
include 'course-data.php';

$course_slug = isset($_GET['course']) ? $_GET['course'] : 'default';
$course = getCourseData($course_slug);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo $course['title']; ?> - TechCADD Phagwara</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=PT+Sans:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="./assets/css/common.css">
<link rel="stylesheet" href="./assets/css/course-details.css">

</head>
<body class="course-page">


<!-- NAVBAR (Same as index.php) -->
<?php include 'navbar.php'; ?>

<!-- COURSE HERO -->
<section class="course-hero">
    <div class="course-hero-content container">
        <h1><?php echo $course['title']; ?></h1>
        <p class="breadcrumb">Home > Courses > <?php echo $course['title']; ?></p>
    </div>
</section>

<!-- COURSE CONTENT -->
<!-- ABOUT SECTION WITH SIDEBAR -->
<section class="course-about-section">
    <div class="container about-layout" style="display: flex; gap: 40px; margin-top: 50px;">
        <div class="course-main">
            <img src="<?php echo $course['image']; ?>" alt="<?php echo $course['title']; ?>" class="course-feature-img">
            <section class="content-block" style="margin-bottom: 40px;">
                <h2 class="section-title">Course Overview</h2>
                <div class="about-text">
                    <p><?php echo $course['description']; ?></p>
                </div>
            </section>
        </div>

        <div class="course-sidebar">
            <?php include 'sidebar-form.php'; ?>
        </div>
    </div>
</section>

<!-- OTHER CONTENT SECTIONS -->
<section class="course-content-section" style="padding: 0;">
    <div class="container">
        <div class="course-main" style="width: 100%; max-width: 100%;">
            <div class="course-highlights">
                <h3>Key Highlights</h3>
                <ul>
                    <li>100% Practical Training</li>
                    <li>Industry Expert Trainers</li>
                    <li>Live Projects</li>
                    <li>Certification on Completion</li>
                </ul>
            </div>

            <div class="course-syllabus">
                <h3>Syllabus / Modules</h3>
                <div class="modules-list">
                    <?php foreach($course['modules'] as $index => $module): ?>
                    <div class="module-item">
                        <span class="module-number">0<?php echo $index + 1; ?></span>
                        <span class="module-name"><?php echo $module; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- FOOTER -->
<?php include 'footer.php'; ?>

</body>
</html>


