<div class="enquiry-form-card">
    <h3>Quick Inquiry</h3>
    <form action="process_form.php" method="POST">
        <input type="hidden" name="course_name" value="<?php echo isset($course['name']) ? $course['name'] : (isset($course['title']) ? $course['title'] : 'General Inquiry'); ?>">
        
        <div class="form-group">
            <input type="text" name="name" placeholder="Your Name" required>
        </div>
        
        <div class="form-group">
            <input type="tel" name="phone" placeholder="Phone Number" required pattern="[0-9]{10}">
        </div>
        
        <div class="form-group">
            <select name="mode">
                <option value="Offline">Offline Training</option>
                <option value="Online">Online Training</option>
                <option value="Hybrid">Hybrid Mode</option>
            </select>
        </div>
        
        <div class="form-group">
            <textarea name="message" placeholder="Message (Optional)" rows="4"></textarea>
        </div>


        
        <button type="submit" class="enroll-btn" style="width: 100%; border-radius: 8px; padding: 12px;">Send Message</button>
    </form>
</div>
