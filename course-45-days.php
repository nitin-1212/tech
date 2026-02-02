<?php
// course-45-days.php
$course = [
    'name' => 'Best 45 Days Training in Phagwara',
    'subtitle' => 'Upgrade your skills quickly and start a career in web development',
    'duration' => '45 Days',
    'mode' => 'Offline / Online',
    'level' => 'Beginner to Intermediate',
    'certification' => 'Yes',
    'job_assistance' => 'Yes',
    'description' => 'If you want to upgrade your skills quickly and start a career in web development or programming, the Best 45 Days Training in Phagwara at TechCadd Computer Institute is the perfect choice. This short-term, job-oriented training program is specially designed to make you industry-ready in just 45 days. The course focuses on high-demand technologies like PHP, Python, and React, combining theory, practical learning, and real-world projects.',
];

$modules = [
    ['title' => 'PHP Development', 'desc' => 'Learn one of the most widely used server-side scripting languages. Covers PHP fundamentals, Forms & database connectivity, CRUD operations, and Backend logic for real projects.'],
    ['title' => 'Python Programming', 'desc' => 'Known for simplicity and versatility. Learn Core Python concepts, Automation basics, Web development using frameworks like Django / Flask, and Real-world applications.'],
    ['title' => 'React JS', 'desc' => 'In-demand frontend technology. Learn Components & JSX, State and props, API integration, and Building responsive, scalable user interfaces.']
];

$careers = [
    'PHP Developer',
    'Python Developer',
    'React Developer',
    'Full Stack Developer (Junior Level)',
    'Freelance Web Developer'
];

$tools = ['PHP', 'Python', 'React', 'VS Code', 'Git / GitHub'];

$why_choose = [
    'Expert Trainers' => 'Learn directly from industry professionals with real-world experience in PHP, Python, and React.',
    'Hands-On Projects' => 'Work on live projects and case studies that strengthen your portfolio and practical skills.',
    'Supportive Learning Environment' => 'Doubt-clearing sessions, mentorship, and a collaborative classroom culture help you learn faster.',
    'Placement Assistance' => 'After completing the Best 45 Days Training in Phagwara, students receive career guidance and placement support.',
    'Comprehensive Curriculum' => 'The training covers latest industry trends and tools, suitable for beginners and intermediate learners.',
    'Affordable Fees' => 'High-quality training at competitive and student-friendly fees.'
];

$who_can_join = [
    'Students (IT, CS, Engineering, BCA, MCA)',
    'Fresh Graduates',
    'Working Professionals looking to upskill',
    'Entrepreneurs & Freelancers',
    'Career Changers moving into IT'
];

include 'course-template.php';
?>