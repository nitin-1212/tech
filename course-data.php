<?php
// course-data.php

$courses = [
    'basic-computer' => [
        'title' => 'Basic Computer Course',
        'duration' => '3 Months',
        'description' => 'Learn the fundamentals of computers, including MS Office, Internet usage, and basic troubleshooting. Perfect for beginners.',
        'modules' => ['Computer Fundamentals', 'MS Word, Excel, PowerPoint', 'Internet & Email', 'Windows Operating System', 'Typing Master'],
        'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800',
        'link' => 'course-basic-computer.php'
    ],
    'ms-excel' => [
        'title' => 'Microsoft Excel Training',
        'duration' => '1.5 Months',
        'description' => 'Master data organization, formulas, functions, and charts with our comprehensive Excel training.',
        'modules' => ['Interface & Navigation', 'Formulas & Functions', 'Charts & Graphs', 'Data Sorting & Filtering', 'Pivot Tables'],
        'image' => 'https://images.unsplash.com/photo-1543286386-713df548e9cc?auto=format&fit=crop&w=800',
        'link' => 'course-ms-excel.php'
    ],
    'advance-excel' => [
        'title' => 'Advanced Excel Course',
        'duration' => '2-3 Months',
        'description' => 'Take your Excel skills to the next level with macros, VBA, advanced formulas, and data analysis techniques.',
        'modules' => ['Advanced Formulas (VLOOKUP, HLOOKUP)', 'Macros & VBA', 'Dashboard Creation', 'Data Validation', 'Power Query'],
        'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800',
        'link' => 'course-advance-excel.php'
    ],
    'quickbooks' => [
        'title' => 'QuickBooks Training',
        'duration' => '2 Months',
        'description' => 'Master accounting software for business management.',
        'modules' => ['Company Setup', 'Invoicing', 'Payroll', 'GST Reports'],
        'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800',
        'link' => 'course-quickbooks.php'
    ],
    'ms-office' => [
        'title' => 'MS Office Automation',
        'duration' => '3 Months',
        'description' => 'Complete office automation course covering Word, Excel, PowerPoint.',
        'modules' => ['MS Word', 'MS Excel', 'MS PowerPoint', 'Internet'],
        'image' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800',
        'link' => 'course-ms-office.php'
    ],
    'web-designing' => [
        'title' => 'Web Designing Course',
        'duration' => '6 Months',
        'description' => 'Learn to create stunning, responsive websites using the latest technologies. This course covers everything from layout to animation.',
        'modules' => ['HTML5 & Semantic Structure', 'CSS3 & Flexbox/Grid', 'Responsive Web Design', 'JavaScript Basics', 'Bootstrap / Tailwind CSS', 'Adobe Photoshop / Figma for UI Design'],
        'image' => 'https://images.unsplash.com/photo-1547658719-da2b51169166?auto=format&fit=crop&w=800',
        'link' => 'course-web-designing.php'
    ],
    'java-training' => [
        'title' => 'Java Training Course',
        'duration' => '3 Months',
        'description' => 'Master Java programming from core to advanced.',
        'modules' => ['Core Java', 'OOPs', 'Spring Boot', 'Hibernate'],
        'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800',
        'link' => 'course-java-training.php'
    ],
    'computer-training' => [
        'title' => 'Computer Training',
        'duration' => '3-6 Months',
        'description' => 'Comprehensive computer skills training.',
        'modules' => ['Basics', 'Office Tools', 'Internet', 'Programming'],
        'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800',
        'link' => 'course-computer-training.php'
    ],
    'industrial-training' => [
        'title' => 'Industrial Training',
        'duration' => '6 Months',
        'description' => 'Live project training for students.',
        'modules' => ['Web Dev', 'Digital Marketing', 'Live Projects'],
        'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800',
        'link' => 'course-industrial-training.php'
    ],
    'python' => [
        'title' => 'Python Programming',
        'duration' => '3 Months',
        'description' => 'Master Python, one of the most versatile and popular programming languages in the world. Ideal for Data Science and Web Development.',
        'modules' => ['Python Syntax & Variables', 'Control Flow (If/Else, Loops)', 'Functions & Modules', 'File Handling', 'OOP Concepts', 'Libraries (NumPy, Pandas basic)'],
        'image' => 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?auto=format&fit=crop&w=800',
        'link' => 'course-python.php'
    ],
    'full-stack-web-dev' => [
        'title' => 'Full Stack Web Development',
        'duration' => '6 Months',
        'description' => 'Become a complete developer capable of building both front-end and back-end of web applications using MERN stack.',
        'modules' => ['HTML/CSS/JS', 'React.js', 'Node.js', 'Express.js', 'MongoDB', 'REST APIs', 'Deployment'],
        'image' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=800',
        'link' => 'course-web-development.php'
    ],
    'ms-word' => [
        'title' => 'Microsoft Word Mastery',
        'duration' => '1 Month',
        'description' => 'Master document creation, formatting, and office correspondence.',
        'modules' => ['Document Formatting', 'Tables & Graphics', 'Mail Merge', 'Proofing Tools'],
        'image' => 'https://images.unsplash.com/photo-1585076641566-ae95521bdc57?auto=format&fit=crop&w=800',
        'link' => 'course-ms-word.php'
    ],
    'ms-powerpoint' => [
        'title' => 'Microsoft PowerPoint Training',
        'duration' => '1 Month',
        'description' => 'Create professional presentations with animations and multimedia.',
        'modules' => ['Slide Design', 'Animations & Transitions', 'Multimedia Integration', 'Master Slides'],
        'image' => 'https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=800',
        'link' => 'course-ms-powerpoint.php'
    ],
    'digital-marketing' => [
        'title' => 'Digital Marketing Course',
        'duration' => '3 Months',
        'description' => 'Learn SEO, SEM, SMM, and Email Marketing to grow businesses online.',
        'modules' => ['SEO', 'Google Ads', 'Social Media Marketing', 'Email Marketing', 'Analytics'],
        'image' => 'https://images.unsplash.com/photo-1533750516457-a7f992034fec?auto=format&fit=crop&w=800',
        'link' => 'course-digital-marketing.php'
    ],
    'seo' => [
        'title' => 'SEO Training Course',
        'duration' => '45 Days',
        'description' => 'Master Search Engine Optimization to rank websites on Google.',
        'modules' => ['On-Page SEO', 'Off-Page SEO', 'Technical SEO', 'Keyword Research'],
        'image' => 'https://images.unsplash.com/photo-1560472352-9480dc532c58?auto=format&fit=crop&w=800',
        'link' => 'course-seo-training.php'
    ],
    'google-ads' => [
        'title' => 'Google Ads Course',
        'duration' => '1 Month',
        'description' => 'Learn to create and manage profitable Google Ads campaigns.',
        'modules' => ['Campaign Setup', 'Keyword Targeting', 'Bidding Strategies', 'Ad Copywriting'],
        'image' => 'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=800',
        'link' => 'course-google-ads.php'
    ],
    'tally' => [
        'title' => 'Tally Prime with GST',
        'duration' => '2 Months',
        'description' => 'Complete Tally training including GST, payroll, and inventory management.',
        'modules' => ['Company Creation', 'Ledgers & Vouchers', 'GST Filing', 'Inventory Management'],
        'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800',
        'link' => 'course-tally.php'
    ],
    'accounting' => [
        'title' => 'Accounting Course',
        'duration' => '3 Months',
        'description' => 'Combined manual and computerized accounting training.',
        'modules' => ['Journal Entries', 'Balance Sheet', 'PnL', 'Taxation', 'Banking'],
        'image' => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=800',
        'link' => 'course-accounting.php'
    ],
    'tally-erp-9' => [
        'title' => 'Tally ERP 9 Training',
        'duration' => '1.5 Months',
        'description' => 'Training on the classic Tally ERP 9 software.',
        'modules' => ['Accounting Vouchers', 'Inventory Vouchers', 'VAT/CST Concepts', 'Reports'],
        'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=800',
        'link' => 'course-tally-erp-9.php'
    ],
    'photoshop' => [
        'title' => 'Adobe Photoshop Course',
        'duration' => '1.5 Months',
        'description' => 'Master image editing, retouching, and graphic design.',
        'modules' => ['Layers & Masks', 'Selection Tools', 'Color Correction', 'Photo Retouching'],
        'image' => 'https://images.unsplash.com/photo-1502945015378-0e284ca1a5fd?auto=format&fit=crop&w=800',
        'link' => 'course-photoshop.php'
    ],
    'corel-draw' => [
        'title' => 'CorelDRAW Course',
        'duration' => '1.5 Months',
        'description' => 'Learn vector graphics design for print and web.',
        'modules' => ['Vector Illustration', 'Logo Design', 'Brochures & Flyers', 'Print Prep'],
        'image' => 'https://images.unsplash.com/photo-1626785774573-4b7993125651?auto=format&fit=crop&w=800',
        'link' => 'course-corel-draw.php'
    ],
    'graphic-designing' => [
        'title' => 'Graphic Designing Course',
        'duration' => '3 Months',
        'description' => 'Comprehensive course covering Photoshop, CorelDRAW, and design principles.',
        'modules' => ['Color Theory', 'Typography', 'Layout Design', 'Brand Identity', 'Portfolio Building'],
        'image' => 'https://images.unsplash.com/photo-1626785774573-4b7993125651?auto=format&fit=crop&w=800',
        'link' => 'course-graphic-designing.php'
    ],
    'video-editing' => [
        'title' => 'Video Editing Course',
        'duration' => '2 Months',
        'description' => 'Professional video editing with Premiere Pro and After Effects.',
        'modules' => ['Timeline Editing', 'Transitions & Effects', 'Audio Mixing', 'Color Grading'],
        'image' => 'https://images.unsplash.com/photo-1574717432722-a03306377ec2?auto=format&fit=crop&w=800',
        'link' => 'course-video-editing.php'
    ],
    'c-language' => [
        'title' => 'C Language Course',
        'duration' => '1 Month',
        'description' => 'Build a strong programming foundation with C.',
        'modules' => ['Syntax & Variables', 'Control Structures', 'Arrays & Pointers', 'File Handling'],
        'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800',
        'link' => 'course-c-language.php'
    ],
    'cpp' => [
        'title' => 'C++ Training Course',
        'duration' => '1.5 Months',
        'description' => 'Object-oriented programming mastery with C++.',
        'modules' => ['OOPs Concepts', 'Classes & Objects', 'Inheritance', 'STL'],
        'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?auto=format&fit=crop&w=800',
        'link' => 'course-cpp.php'
    ],
    'php' => [
        'title' => 'PHP Web Development',
        'duration' => '2 Months',
        'description' => 'Server-side web development with PHP and MySQL.',
        'modules' => ['Core PHP', 'Form Handling', 'Sessions & Cookies', 'Database Connectivity'],
        'image' => 'https://images.unsplash.com/photo-1599507593499-a3f7d7d97667?auto=format&fit=crop&w=800',
        'link' => 'course-php.php'
    ],
    'programming-language' => [
        'title' => 'Programming Fundamentals',
        'duration' => '1 Month',
        'description' => 'Understand the core logic of programming independent of syntax.',
        'modules' => ['Algorithms', 'Flowcharts', 'Pseudocode', 'Logic Building'],
        'image' => 'https://images.unsplash.com/photo-1516116216624-53e697fedbea?auto=format&fit=crop&w=800',
        'link' => 'course-programming-language.php'
    ],
    'coding' => [
        'title' => 'Coding Course',
        'duration' => '3 Months',
        'description' => 'Learn to code from scratch with Python and Web basics.',
        'modules' => ['Intro to Coding', 'Python Basics', 'Web Basics', 'Simple Projects'],
        'image' => 'https://images.unsplash.com/photo-1534972195531-d756b9bfa9f2?auto=format&fit=crop&w=800',
        'link' => 'course-coding.php'
    ],
    '45-days-training' => [
        'title' => '45 Days Industrial Training',
        'duration' => '45 Days',
        'description' => 'Intensive short-term training for students.',
        'modules' => ['Web', 'Programming', 'Marketing', 'Project Work'],
        'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b955?auto=format&fit=crop&w=800',
        'link' => 'course-45-days-training.php'
    ],
    'ml-ai' => [
        'title' => 'Certificate Course Program in ML & AI',
        'duration' => '3-6 Months',
        'description' => 'Master Machine Learning and Artificial Intelligence with Python, Deep Learning, and Neural Networks.',
        'modules' => ['Python for ML', 'ML Algorithms', 'Neural Networks', 'NLP', 'Computer Vision', 'AI Deployment'],
        'image' => 'https://images.unsplash.com/photo-1555255707-c07966088b7b?auto=format&fit=crop&w=800',
        'link' => 'course-ml-ai.php'
    ],
    'cyber-security' => [
        'title' => 'Certificate Course in Cyber Security',
        'duration' => '3-6 Months',
        'description' => 'Master Ethical Hacking, Network Defense, and Cyber Forensics with hands-on practice in professional labs.',
        'modules' => ['Networking', 'Linux Security', 'Vulnerability Assessment', 'Web App Tech', 'Digital Forensics'],
        'image' => 'https://images.unsplash.com/photo-1614064641938-3bbee52942c7?auto=format&fit=crop&w=800',
        'link' => 'course-cyber-security.php'
    ],
    'generative-ai' => [
        'title' => 'Advance Generative AI Course',
        'duration' => '3-6 Months',
        'description' => 'Master the future of AI creativity with ChatGPT, Midjourney, DALL·E, and Hugging Face frameworks.',
        'modules' => ['Prompt Engineering', 'Image & Video Gen', 'Text & Code Gen', 'Custom AI Models', 'AI Automation'],
        'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=800',
        'link' => 'course-generative-ai.php'
    ],
    'cloud-devops' => [
        'title' => 'Professional Certificate Program in Cloud Computing and DevOps',
        'duration' => '3-6 Months',
        'description' => 'Master AWS, Azure, GCP, Docker, Kubernetes, and Jenkins to power modern IT infrastructure.',
        'modules' => ['Cloud Platforms', 'DevOps Principles', 'Containerization', 'IaC', 'CI/CD Pipelines'],
        'image' => 'https://images.unsplash.com/photo-1667372393119-c81c0cda71cd?auto=format&fit=crop&w=800',
        'link' => 'course-cloud-devops.php'
    ],
    'ai-datascience' => [
        'title' => 'Advance Certificate Course in AI and Data Science',
        'duration' => '3-6 Months',
        'description' => 'Master Machine Learning, Deep Learning, and Data Analytics with Python, TensorFlow, and Power BI.',
        'modules' => ['Python for AI', 'ML Algorithms', 'Deep Learning', 'Big Data Analytics', 'Data Visualization'],
        'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=800',
        'link' => 'course-ai-datascience.php'
    ],
    'ml-dl' => [
        'title' => 'Certificate Course in Machine Learning and Deep Learning',
        'duration' => '3-6 Months',
        'description' => 'Master neural networks, predictive algorithms, and AI model deployment with TensorFlow and Keras.',
        'modules' => ['Python for ML', 'ML Algorithms', 'Neural Networks', 'Model Deployment', 'AI Ethics'],
        'image' => 'https://images.unsplash.com/photo-1591453089816-0fbb971b454c?auto=format&fit=crop&w=800',
        'link' => 'course-ml-dl.php'
    ],
    'cybersecurity-hacking' => [
        'title' => 'Advanced Program in Cybersecurity and Ethical Hacking',
        'duration' => '3-6 Months',
        'description' => 'Master penetration testing, network security, and digital forensics to protect the digital future.',
        'modules' => ['Ethical Hacking', 'Penetration Testing', 'Network Security', 'Digital Forensics', 'Cloud Security'],
        'image' => 'https://images.unsplash.com/photo-1563206767-5b1d97299a87?auto=format&fit=crop&w=800',
        'link' => 'course-cybersecurity-hacking.php'
    ],
    'default' => [
        'title' => 'Course Details',
        'duration' => 'Flexible',
        'description' => 'Contact us for more details about this course. We offer comprehensive training with expert guidance.',
        'modules' => ['Introduction', 'Core Concepts', 'Advanced Topics', 'Practical Projects', 'Certification'],
        'image' => 'https://placehold.co/800x400/222/FFF?text=TechCADD+Course'
    ]
];

function getCourseData($slug) {
    global $courses;
    return isset($courses[$slug]) ? $courses[$slug] : $courses['default'];
}
?>

