<?php
// courses.php
include 'course-data.php';

// If course-data.php only defined a few, let's artificially expand it for the griddemo
// In reality, this would iterate over the full real list. 
// We will just use the $courses array from course-data.php.

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Courses - TechCADD Phagwara</title>
<meta name="description" content="Explore our wide range of computer courses including Web Development, Digital Marketing, CAD, Accounting, and more at TechCADD Phagwara.">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">


<link rel="stylesheet" href="./assets/css/common.css">
<link rel="stylesheet" href="./assets/css/courses.css">


</head>
<body class="courses-page">

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- HERO -->
<section class="page-title-hero centered">
    <h1>Best Computer Courses In Phagwara</h1>
    <div class="search-bar-wrapper">
        <input type="text" id="courseSearchInput" placeholder="Search your course name..." onkeyup="filterCourses()">
        <button class="btn">Search</button>
    </div>
</section>

<!-- COURSE GRID -->
<section class="all-courses-section">
    <div class="container">
        <div class="courses-grid" id="coursesGrid">
            <?php 
            // Loop through existing courses in data, ignoring 'default'
            $count = 0;
            foreach($courses as $slug => $data): 
                if($slug === 'default') continue;
                $count++;
            ?>
            <div class="course-card vertical" data-title="<?php echo strtolower($data['title']); ?>">
                <div class="course-img-wrapper">
                    <img src="<?php echo $data['image']; ?>" alt="<?php echo $data['title']; ?>" class="course-img" loading="lazy">
                </div>
                <div class="course-content">
                    <h3><?php echo $data['title']; ?></h3>
                    <p>Learn <?php echo $data['title']; ?> with expert guidance.</p>
                    <?php 
                        $link = isset($data['link']) ? $data['link'] : "course-details.php?course=$slug";
                    ?>
                    <a href="<?php echo $link; ?>" class="btn-small">View Course</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="load-more-container">
            <button id="loadMoreBtn" onclick="loadMoreCourses()">Load More Courses</button>
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const cards = document.querySelectorAll('.course-card');
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        const itemsPerPage = 9;
        let visibleCount = itemsPerPage;

        // Initial setup: Show only first 9, hide rest
        // Unless visibleCount >= cards.length, then hide button
        if (cards.length <= itemsPerPage) {
            loadMoreBtn.style.display = 'none';
        }

        cards.forEach((card, index) => {
            if (index >= itemsPerPage) {
                card.style.display = 'none';
            }
        });

        window.loadMoreCourses = function() {
            // Show all cards
            cards.forEach(card => card.style.display = 'flex');
            loadMoreBtn.style.display = 'none';
        };

        window.filterCourses = function() {
            const input = document.getElementById('courseSearchInput');
            const filter = input.value.toLowerCase();
            const grid = document.getElementById('coursesGrid');
            const cards = grid.getElementsByClassName('course-card');
            
            let hasVisible = false;

            // If search is active, ignore "Load More" limit and just filter all
            if (filter.length > 0) {
                loadMoreBtn.style.display = 'none'; // Hide load more when searching
                
                for (let i = 0; i < cards.length; i++) {
                    const title = cards[i].getAttribute('data-title');
                    if (title.indexOf(filter) > -1) {
                        cards[i].style.display = "flex";
                        hasVisible = true;
                    } else {
                        cards[i].style.display = "none";
                    }
                }
            } else {
                // If search is cleared, reset to "Load More" state? 
                // Or just show initial 9? Let's reset to initial state for consistency.
                for (let i = 0; i < cards.length; i++) {
                    if (i < itemsPerPage) {
                        cards[i].style.display = "flex";
                    } else {
                        cards[i].style.display = "none";
                    }
                }
                if (cards.length > itemsPerPage) {
                    loadMoreBtn.style.display = 'inline-block';
                }
            }
        }
    });
</script>

<!-- FOOTER -->
<?php include 'footer.php'; ?>



</body>
</html>

