<?php

/*
 * Lesson content for "Introduction to Backend Web Development with PHP and MySQL".
 *
 * Visual components come from App\Support\LessonBlocks (via blocks.php) so these lessons stay editable in the curriculum builder.
 */

return [
    'course' => [
        'title' => 'Introduction to Backend Web Development with PHP and MySQL',
        'slug' => 'introduction-to-backend-web-development-with-php-and-mysql',
        'short_description' => 'A two-week beginner course: make your HTML, CSS and Bootstrap sites functional with PHP and MySQL — forms, validation, databases, CRUD, login and publishing.',
        'description' => "Introduction to Backend Web Development with PHP and MySQL is a two-week, ten-lesson course for learners who can already build static pages with HTML, CSS and Bootstrap. It explains what happens behind a website: how a browser, a web server, PHP and a database work together.\n\nLearners set up XAMPP, write their first PHP, process and validate HTML forms, design MySQL tables, connect with PDO and prepared statements, and build full CRUD features (create, read, update, delete). Week 2 adds registration, login and sessions with password_hash(), and ends with a database-driven final project, a testing checklist and a guide to publishing on PHP hosting.\n\nEvery lesson has illustrated notes with working code, guided practicals, independent exercises, a quiz drawn from the course question bank, and an assignment where learners upload their project files.",
        'difficulty_level' => 'Beginner',
        'estimated_duration' => 20,
        'category' => 'Web Development',
        'tags' => ['php', 'mysql', 'backend', 'xampp', 'pdo', 'sql', 'crud', 'forms', 'sessions', 'web-development'],
        'requirements' => [
            'Completed Web Development 1 or equivalent: HTML, CSS and Bootstrap',
            'Comfortable building HTML forms',
            'A laptop or desktop computer with a modern browser',
            'A code editor such as VS Code',
            'XAMPP installed (Apache, PHP, MariaDB/MySQL, phpMyAdmin)',
            'No prior PHP knowledge is assumed',
        ],
        'what_you_learn' => [
            'Explain the difference between a static website and a dynamic website',
            'Describe how a browser, web server, PHP and MySQL work together',
            'Set up a local PHP development environment using XAMPP',
            'Write beginner PHP using variables, output, conditions and loops',
            'Connect HTML forms to PHP and validate submitted data',
            'Create a MySQL database and tables using phpMyAdmin and SQL',
            'Connect PHP to MySQL using PDO and prepared statements',
            'Perform CRUD operations: create, read, update and delete records',
            'Build a basic registration and login flow using password hashing and sessions',
            'Deploy a small learning project to compatible PHP hosting',
        ],
    ],

    'assignment_defaults' => [
        'file_types' => ['html', 'htm', 'css', 'php', 'sql', 'txt', 'zip', 'pdf', 'png', 'jpg'],
        'upload_question' => 'Upload your project files. Zip the PHP, HTML, CSS and SQL files together when there is more than one file, and add screenshots (PNG or JPG) as evidence. Up to 3 files, 20 MB each.',
        'xp' => 50,
    ],

    'modules' => [
        [
            'title' => 'Week 1: Introduction to Backend Development',
            'description' => 'Five lessons. How the web works, XAMPP, PHP fundamentals, forms and validation, and MySQL foundations.',
            'overview' => 'Learners move from static pages to server-side code: they run PHP on localhost, process and validate forms safely, and design their first database table with SQL.',
            'hours' => 10,
            'lessons' => require __DIR__.'/week1.php',
        ],
        [
            'title' => 'Week 2: Making Websites Functional',
            'description' => 'Five lessons. PDO connections, INSERT and SELECT, UPDATE and DELETE, registration and login with sessions, then the final project and publishing.',
            'overview' => 'Learners connect PHP to MySQL, build complete CRUD features and a login-protected admin area, then build, test, publish and present a database-driven website.',
            'hours' => 10,
            'lessons' => require __DIR__.'/week2.php',
        ],
    ],
];
