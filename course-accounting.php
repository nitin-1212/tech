<?php
// course-accounting.php
$course = [
    'name' => 'Accounting Course',
    'duration' => '3 Months',
    'mode' => 'Offline / Online',
    'level' => 'Beginner to Intermediate',
    'certification' => 'Yes',
    'job_assistance' => 'Yes',
    'fee' => 'Contact us',
    'description' => 'Comprehensive accounting training fundamentals. Understand manual and computerized accounting, GST, and taxation basics.',
];

$modules = [
    ['title' => 'Module 1: Accounting Principles', 'desc' => 'Golden rules of accounting, journal entries, and ledger posting.'],
    ['title' => 'Module 2: Accounts Receivables & Payables', 'desc' => 'Managing debtors and creditors, tracking payments and dues.'],
    ['title' => 'Module 3: Bank Reconciliation', 'desc' => 'Matching bank statements with company records to ensure accuracy.'],
    ['title' => 'Module 4: GST Basics', 'desc' => 'Introduction to Goods and Service Tax, tax types (CGST, SGST, IGST).'],
    ['title' => 'Module 5: Payroll Accounting', 'desc' => 'Basics of salary calculation, PF, and ESI deductions.'],
    ['title' => 'Module 6: Final Accounts', 'desc' => 'Preparation of Trading, Profit & Loss Account, and Balance Sheet.']
];

$careers = ['Accountant', 'Bookkeeper', 'Finance Executive', 'Audit Assistant'];

$tools = ['Manual Accounting', 'Tally', 'Excel'];

include 'course-template.php';
?>