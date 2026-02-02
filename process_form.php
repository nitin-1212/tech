<?php
// process_form.php
session_start();
include 'db_connect.php';

// Prepare response array
$response = ['status' => 'error', 'message' => 'Something went wrong.'];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Collect and Sanitize Input
    $name = isset($_POST['name']) ? $conn->real_escape_string(trim($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? $conn->real_escape_string(trim($_POST['phone'])) : '';
    $email = isset($_POST['email']) ? $conn->real_escape_string(trim($_POST['email'])) : 'Not Provided';
    
    // Form sends 'course_name', DB allows 100 chars
    if (isset($_POST['course_name'])) {
        $course = $conn->real_escape_string(trim($_POST['course_name']));
    } elseif (isset($_POST['course'])) {
        $course = $conn->real_escape_string(trim($_POST['course']));
    } else {
        $course = '';
    }

    $mode = isset($_POST['mode']) ? $conn->real_escape_string(trim($_POST['mode'])) : '';
    $raw_message = isset($_POST['message']) ? $conn->real_escape_string(trim($_POST['message'])) : '';
    // Append Email to message since DB column might be missing
    $full_message = "Email: $email | Mode: $mode | Message: $raw_message";

    $web_url = isset($_SERVER['HTTP_REFERER']) ? $conn->real_escape_string($_SERVER['HTTP_REFERER']) : 'Unknown';

    if (empty($name) || empty($phone)) {
        echo "<script>alert('Name and Phone are required!'); window.history.back();</script>";
        exit;
    }

    // Server-side Phone Validation (Simple 10-digit check)
    if (!preg_match('/^[0-9]{10}$/', $phone)) {
         echo "<script>alert('Please enter a valid 10-digit phone number.'); window.history.back();</script>";
         exit;
    }

    // 2. Insert Data
    // Matches Schema: id, timestamp, name, course, phone, captcha_input, captcha_expected, web_url, message, submission_date
    // Note: 'email' is REMOVED because it does not exist in the table.
    // Removed captcha fields from query
    $sql = "INSERT INTO submissions (timestamp, name, course, phone, web_url, message, submission_date) 
            VALUES (NOW(), '$name', '$course', '$phone', '$web_url', '$full_message', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Thank you! Your enquiry has been submitted successfully.');
                window.location.href = '" . $web_url . "';
              </script>";
    } else {
        // Output error for debugging (User can see why it failed)
        echo "Database Error: " . $conn->error;
    }

    $conn->close();
} else {
    // Not a POST request
    header("Location: index.php");
    exit();
}
?>
