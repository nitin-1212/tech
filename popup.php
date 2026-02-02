<?php
// popup.php

// Ensure course data is available
if (!isset($courses)) {
    include_once 'course-data.php';
}
?>
<link rel="stylesheet" href="./assets/css/popup.css">

<div id="inquiryModal" class="popup-modal">
    <div class="popup-content new-design">
        <span class="close-btn">&times;</span>
        
        <!-- Left Panel -->
        <div class="popup-left">
            <div class="popup-left-content">
                <h3><span>🤖</span> Let TechCadd support your learning goals</h3>
                <ul class="popup-features">
                    <li>Get hands-on training from industry experts</li>
                    <li>Explore live projects & real-world tools</li>
                    <li>Flexible batches for students & professionals</li>
                    <li>Career-focused courses with certification</li>
                    <li>100% practical learning approach</li>
                </ul>
                <div class="popup-robot-container">
                    <!-- Using a high-quality 3D robot illustration URL -->
                    <img src="./assets/images/extracted/robot.png" alt="TechCadd Robot" class="robot-img">
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="popup-right">
             <div class="popup-right-header">
                <p>🚀 Ready to build skills that shape your future?</p>
                <h3>Reserve your free demo session</h3>
            </div>
            
            <form action="process_form.php" method="POST" class="popup-form">
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label>Contact Number *</label>
                    <div class="phone-input-group">
                        <span class="country-code">+91</span>
                        <input type="tel" name="phone" class="form-control" placeholder="Enter 10-digit mobile number" required pattern="[0-9]{10}">
                    </div>
                </div>

                <div class="form-group">
                    <label>Select Subject *</label>
                    <select name="course" class="form-control">
                        <option value="" disabled selected>Type or select a subject</option>
                        <?php foreach ($courses as $key => $course): ?>
                            <option value="<?php echo htmlspecialchars($course['title']); ?>">
                                <?php echo htmlspecialchars($course['title']); ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit Form</button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById("inquiryModal");
    const closeBtn = document.querySelector(".close-btn");
    const autoPopupDelay = 1000; // 5 seconds
    const POPUP_SHOWN_KEY = 'techcadd_popup_shown';

    // Function to open modal
    function openModal() {
        modal.style.display = "flex";
        document.body.style.overflow = "hidden"; // Prevent background scrolling
    }

    // Function to close modal
    function closeModal() {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }

    // 1. Auto Open after delay (if not already submitted/shown in this session?)
    // For now, following "every page" request, we allow it to open on every page load.
    // If you want to limit it to once per session, uncomment the check below.
    // if (!sessionStorage.getItem(POPUP_SHOWN_KEY)) {
        setTimeout(() => {
            openModal();
            // sessionStorage.setItem(POPUP_SHOWN_KEY, 'true');
        }, autoPopupDelay);
    // }

    // 2. Open on clicking trigger buttons (Class: open-modal-btn)
    document.querySelectorAll('.open-modal-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });
    });

    // 3. Close on 'X' click
    closeBtn.addEventListener('click', closeModal);

    // 4. Close on clicking outside the modal content
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeModal();
        }
    });

    // 5. Close on simple Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === "Escape" && modal.style.display === "flex") {
            closeModal();
        }
    });
});
</script>
