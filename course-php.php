<?php
// course-php.php
$course = [
    'name' => 'Best PHP Course in Phagwara',
    'subtitle' => 'Master Server-Side Scripting & Dynamic Web Development',
    'duration' => '3â€“4 Months',
    'mode' => 'Offline / Online',
    'level' => 'Beginner to Advanced',
    'certification' => 'Yes',
    'job_assistance' => 'Yes',
    'description' => 'The Best PHP Course in Phagwara at TechCadd Computer Institute is specially designed to help students and professionals master PHP, one of the most powerful and widely used server-side scripting languages. This course provides complete theoretical knowledge along with strong practical exposure to build dynamic, secure, and database-driven websites.',
];

$modules = [
    ['title' => 'PHP Fundamentals', 'desc' => 'Syntax, variables, operators, conditional statements, and loops.'],
    ['title' => 'Forms & User Input', 'desc' => 'Handling GET/POST data, input validation, and sanitization.'],
    ['title' => 'PHP with MySQL', 'desc' => 'Database connectivity, CRUD operations, and prepared statements.'],
    ['title' => 'Object-Oriented PHP', 'desc' => 'Classes, objects, inheritance, polymorphism, and modular code.'],
    ['title' => 'Dynamic Web Applications', 'desc' => 'Integration with HTML, CSS, & Javascript to build real-world apps.'],
    ['title' => 'APIs & Web Services', 'desc' => 'Third-party API integration and JSON handling.'],
    ['title' => 'Security & Best Practices', 'desc' => 'Protection against SQL Injection, XSS, and secure coding standards.'],
    ['title' => 'Project-Based Learning', 'desc' => 'Work on live projects and build a professional portfolio.']
];

$careers = [
    'PHP Developer', 'Web Developer', 'Back-End Developer',
    'Full-Stack Developer', 'Freelance PHP Developer', 'PHP Consultant'
];

$tools = ['PHP', 'MySQL', 'XAMPP/WAMP', 'VS Code', 'Git', 'Composer'];

$why_choose = [
    'Expert Faculty' => 'Learn from experienced PHP developers with real-world industry experience.',
    'Comprehensive Curriculum' => 'Covers basics to advanced concepts including OOP and APIs.',
    'State-of-the-Art Infrastructure' => 'Modern labs, high-speed systems, and updated development tools.',
    'Industry Exposure' => 'Live projects, internships, and job placement assistance.',
    'Personalized Learning' => 'Small batch sizes ensure one-to-one attention and doubt clearing.',
    'Location Advantage' => 'Located in Phagwara, a growing education and IT hub.'
];

$who_can_join = [
    'Aspiring Web Developers',
    'Students (10th / 12th / Graduates)',
    'Working IT Professionals',
    'Career Changers',
    'Freelancers',
    'Hobbyists & Coding Enthusiasts'
];

include 'course-template.php';
?>