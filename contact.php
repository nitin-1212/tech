<?php
// contact.php
include 'course-data.php'; // For course dropdown
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us - techcadd Phagwara</title>
    <meta name="description" content="Contact TechCADD Phagwara for course inquiries, enrollment details, or general questions. Visit us or call us today.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    


    <!-- Styles -->
    <link rel="stylesheet" href="./assets/css/common.css">
    <link rel="stylesheet" href="./assets/css/contact.css">
</head>
<body>

    <?php include 'navbar.php'; ?>

    <!-- HERO / TITLE -->
    <section class="page-title-hero theme-bg">
        <div class="container column">
            <h1>Get In Touch</h1>
            <p>We'd love to hear from you. Reach out to us for any queries.</p>
        </div>
    </section>

    <!-- CONTACT INFO CARDS -->
    <section class="contact-info-section">
        <div class="container">
            <!-- Address Card -->
            <div class="contact-card">
                <div class="icon-circle">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Our Location</h3>
                <p>Chadha business Part GT Road Phagwara near Bus Stand 2nd Floor</p>
            </div>

            <!-- Phone Card -->
            <div class="contact-card">
                <div class="icon-circle">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>Call Us</h3>
                <p><a href="tel:+919781297802" style="color: inherit;">+91-97812-97802</a></p>
            </div>

            <!-- Email Card -->
            <div class="contact-card">
                <div class="icon-circle">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email Us</h3>
                <p><a href="mailto:info@techcadd.com" style="color: inherit;">info@techcadd.com</a></p>
            </div>
        </div>
    </section>

    <!-- CONTACT FORM SECTION -->
    <section class="form-section" style="padding-bottom: 80px;">
        <div class="container">
            <div class="form-wrapper">
                <!-- Left Image -->
                <div class="form-image">
                    <img src="./assets/images/extracted/about_image.jpg" alt="Contact Us">
                </div>

                <!-- Right Form -->
                <div class="form-content">
                    <h2>Send a Message</h2>
                    <p>Have a question or want to enroll? Fill out the form below.</p>
                    
                    <form action="process_form.php" method="POST">
                        
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" placeholder="John Doe" required>
                        </div>

                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" placeholder="+91 12345 67890" pattern="[0-9]{10}" required>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="john@example.com">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Course of Interest</label>
                                <select name="course">
                                    <option value="" disabled selected>Select Course</option>
                                    <?php if(isset($courses)): ?>
                                        <?php foreach($courses as $slug => $c): ?>
                                            <?php if($slug === 'default') continue; ?>
                                            <option value="<?php echo htmlspecialchars($c['title']); ?>"><?php echo htmlspecialchars($c['title']); ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <option value="Other">Other / General Inquiry</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Message</label>
                            <textarea name="message" rows="4" placeholder="How can we help you?"></textarea>
                        </div>

                        <button type="submit" class="btn">Submit Now</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>




</body>
</html>
