<?php

/*
 * Week 1: Introduction to Backend Development (lessons 1–5).
 */

$b = require __DIR__.'/blocks.php';
extract($b);

$phpManual = ['PHP Manual' => 'https://www.php.net/manual/en/', 'PHP: The Right Way' => 'https://phptherightway.com/'];

return [
    // ─────────────────────────────────────────────────────────────── Lesson 1
    [
        'title' => 'Understanding Frontend, Backend and the Web',
        'summary' => 'Learn the difference between static and dynamic websites, and trace what happens between a browser, a web server, PHP and a database when someone clicks Submit.',
        'question_of_day' => 'What happens after someone clicks Submit on a website form?',
        'objectives' => "Distinguish frontend from backend development.\nExplain why static HTML alone cannot securely save form submissions.\nDescribe the roles of a browser, web server, PHP and database.\nTrace a simple request from a form to a response.",
        'guidance' => "0–15 min: open a familiar site (a school portal or online shop) and ask learners which parts must be saved somewhere.\n15–40 min: static vs dynamic websites, then the three main parts (frontend, backend, database) with the request–response diagram.\n40–60 min: the restaurant analogy and the HTTP request example.\n60–85 min: guided activity — classify the parts (pairs), then discuss answers.\n85–105 min: independent practice — learners draw their own browser/server/database diagram.\n105–120 min: knowledge check and assignment brief.\nCommon misconception to correct: \"Bootstrap saves the form\". Bootstrap only styles the page.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 1 · Week 1', 'Understanding Frontend, Backend and the Web', 'You can already build beautiful pages. Now find out what happens behind them when someone clicks Submit.'),
            $box('key', 'Learning objectives', '<ul><li>Distinguish <strong>frontend</strong> from <strong>backend</strong> development.</li><li>Explain why static HTML alone cannot securely save form submissions.</li><li>Describe the roles of a <strong>browser</strong>, <strong>web server</strong>, <strong>PHP</strong> and <strong>database</strong>.</li><li>Trace a simple request from a form to a response.</li></ul>'),
            $plan([
                ['0:00 – 0:15', 'Warm-up: what does a school portal need to remember?'],
                ['0:15 – 0:40', 'Static vs dynamic websites; frontend, backend and database'],
                ['0:40 – 1:00', 'The request–response cycle and the restaurant analogy'],
                ['1:00 – 1:25', 'Guided activity: classify the parts'],
                ['1:25 – 1:45', 'Independent practice: draw your own diagram'],
                ['1:45 – 2:00', 'Knowledge check and assignment'],
            ]),

            $h2('1. Static websites and dynamic websites'),
            $p('A <strong>static website</strong> sends prepared files to the browser. The browser displays the HTML, CSS, images and JavaScript that it receives. A page can look attractive and contain links, but plain HTML by itself <strong>does not save a visitor’s form response</strong> into a server database.'),
            $p('A <strong>dynamic website</strong> can create or change content using information from a visitor, a database or other server-side rules. For example, a school website might show a student’s details after the student logs in. The page is <em>generated</em> using data rather than being only a fixed file.'),
            $table(['', 'Static website', 'Dynamic website'], [
                ['<strong>What the server sends</strong>', 'The same prepared file to every visitor', 'A page built for this request, often from database data'],
                ['<strong>Built with</strong>', 'HTML, CSS, Bootstrap, images', 'HTML, CSS, Bootstrap <em>plus</em> PHP and a database'],
                ['<strong>Can it save a form?</strong>', 'No — there is nothing on the server to receive it', 'Yes — PHP receives, checks and stores the data'],
                ['<strong>Example</strong>', 'A one-page portfolio or event poster', 'A school portal, an online shop, a blog with comments'],
                ['<strong>Changing content</strong>', 'Edit the file and upload it again', 'Change the data; the pages update automatically'],
            ]),
            $box('key', 'Key idea', '<p>Everything you built in Web Development 1 was <strong>frontend</strong>. This course adds the <strong>backend</strong>: the part that receives information, applies rules and remembers data.</p>'),

            $h2('2. The three main parts of a web application'),
            $flow([
                ['Frontend', 'HTML · CSS · Bootstrap<br>runs in the browser', '#2563eb'],
                ['Backend', 'PHP on the web server<br>checks and decides', '#7c3aed'],
                ['Database', 'MySQL / MariaDB<br>stores tables of data', '#059669'],
            ]),
            $table(['Part', 'Technology', 'Main job', 'Where it runs'], [
                ['<strong>Frontend</strong>', 'HTML, CSS, Bootstrap, JavaScript', 'HTML gives structure, CSS controls appearance, Bootstrap gives ready-made layout and components. This is what the visitor sees.', 'The visitor’s browser'],
                ['<strong>Backend</strong>', 'PHP (with a web server such as Apache)', 'Receives requests, checks submitted information, applies application rules and decides what response to send.', 'The web server'],
                ['<strong>Database</strong>', 'MySQL or MariaDB', 'Stores information in organised tables. PHP sends SQL commands to add, find, change or remove records.', 'The database server (often the same machine as the web server)'],
            ]),
            $box('tip', 'Remember', '<p><strong>PHP runs on the server, not in the browser.</strong> The browser never sees your PHP code — it only receives the HTML that PHP produces.</p>'),

            $h2('3. What happens when a visitor submits a form?'),
            $p('Follow one form submission from start to finish. This journey is called the <strong>request–response cycle</strong>.'),
            $flow([
                ['1. Browser', 'Visitor fills the form and clicks Submit', '#2563eb'],
                ['2. HTTP request', 'Form values travel to a PHP URL', '#0ea5e9'],
                ['3. PHP', 'Reads and validates the values', '#7c3aed'],
                ['4. Database', 'Stores or finds records with SQL', '#059669'],
                ['5. HTTP response', 'PHP sends back an HTML page', '#f97316'],
            ]),
            $steps([
                'The browser sends the form values to a PHP URL (for example <code>save-contact.php</code>). This message is an <strong>HTTP request</strong>.',
                'The <strong>web server</strong> (Apache) receives the request and hands the <code>.php</code> file to PHP.',
                'PHP reads the submitted values and <strong>validates</strong> them: is the name filled in? Is the email a real email format?',
                'If the values are valid, PHP may ask the <strong>database</strong> to store them using SQL.',
                'PHP returns a <strong>response</strong>, usually an HTML page showing a success or error message. The browser displays it.',
            ]),
            $h3('What an HTTP request and response look like'),
            $p('You never type these by hand — the browser and server create them — but it helps to see that they are just structured text messages.'),
            $pre(<<<'CODE'
                POST /backend-course/save-contact.php HTTP/1.1
                Host: localhost
                Content-Type: application/x-www-form-urlencoded

                name=Amina&email=amina%40example.com&message=Please+send+course+details

                ---------------- response from the server ----------------

                HTTP/1.1 200 OK
                Content-Type: text/html; charset=UTF-8

                <p>Thank you, Amina. Your message has been saved.</p>
                CODE),

            $h2('4. A useful analogy: the restaurant'),
            $table(['Restaurant', 'Web application', 'Why it matters'], [
                ['The customer', 'The visitor using a browser', 'Makes a request'],
                ['The menu and ordering counter', 'The frontend (HTML, CSS, Bootstrap form)', 'Shows choices and collects the order — but does not store it'],
                ['The staff member processing the order', 'PHP on the web server', 'Checks the order is valid and decides what happens next'],
                ['The order book', 'The database', 'Keeps a permanent record that can be looked up later'],
                ['The plate brought back to the table', 'The HTTP response (an HTML page)', 'What the customer actually receives'],
            ]),
            $box('think', 'Think about it', '<p>The menu does not store the order by itself. In the same way, a beautiful Bootstrap form does not save anything until a backend program receives it.</p>'),

            $h2('5. Guided activity: classify the parts'),
            $box('try', 'Work in pairs', '<p>For each item, decide whether it is mainly <strong>frontend</strong>, <strong>backend</strong> or <strong>database</strong>. Write your answer and one reason.</p>'.$steps([
                'A Bootstrap navigation bar',
                'A PHP script checking a password',
                'A table containing customer records',
                'A contact form',
                'A SQL query that retrieves products',
            ])),
            $box('tip', 'Check your answers', $table(['Item', 'Answer', 'Reason'], [
                ['Bootstrap navigation bar', 'Frontend', 'It is HTML and CSS the visitor sees in the browser'],
                ['PHP script checking a password', 'Backend', 'It runs on the server and applies a rule'],
                ['Table of customer records', 'Database', 'It stores organised data permanently'],
                ['Contact form', 'Frontend', 'It collects input; the backend must process it'],
                ['SQL query retrieving products', 'Backend → Database', 'PHP sends the query; the database runs it and returns rows'],
            ])),

            $h2('6. Common misconceptions'),
            $box('warn', 'Watch out', '<ul><li><strong>“Bootstrap saves my form.”</strong> No. Bootstrap only styles the page. Saving needs a backend.</li><li><strong>“PHP runs in the browser like JavaScript.”</strong> No. PHP runs on the web server; the browser only receives the result.</li><li><strong>“A database is just a spreadsheet.”</strong> Both show rows and columns, but a database is built for many users, rules and fast searching.</li><li><strong>“If the form has <code>required</code>, the data is safe.”</strong> Browser checks can be bypassed; the server must check again (Lesson 4).</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['Frontend', 'The part of a website the visitor sees and interacts with in the browser'],
                ['Backend', 'The server-side part that processes requests, applies rules and works with data'],
                ['Web server', 'Software such as Apache that receives HTTP requests and serves responses'],
                ['PHP', 'A server-side programming language used to generate web pages and process forms'],
                ['Database', 'An organised collection of information stored so it can be searched and changed'],
                ['SQL', 'A language used to create, read, update and delete relational database data'],
                ['HTTP request', 'A message a browser sends to a web server asking it to do something'],
                ['HTTP response', 'The reply the server sends back, usually an HTML page'],
                ['Static website', 'A site that sends the same prepared files to every visitor'],
                ['Dynamic website', 'A site that builds pages using visitor input, a database or server rules'],
            ]),

            $h2('Independent practice'),
            $box('try', 'On your own', '<ol><li>Draw your own diagram showing a <strong>browser</strong>, <strong>server</strong> and <strong>database</strong>, with arrows for the request and the response.</li><li>Write three examples of information a school website might need to save.</li><li>Explain in your own words why a contact form needs backend processing if its messages must be saved.</li></ol>'),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What is one difference between a static and a dynamic website?</li><li>Where does PHP normally run: in the visitor’s browser or on the web server?</li><li>What is the purpose of a database?</li><li>Does Bootstrap save form submissions? Explain.</li></ol>'),

            $check([
                'Explain the difference between static and dynamic websites',
                'Name the job of the frontend, backend and database',
                'Describe the five steps of the request–response cycle',
                'Explain why a contact form needs PHP to save messages',
            ]),
            $sources(['MDN: How the web works' => 'https://developer.mozilla.org/en-US/docs/Learn/Getting_started_with_the_web/How_the_Web_works', 'MDN: Overview of HTTP' => 'https://developer.mozilla.org/en-US/docs/Web/HTTP/Overview']),
        ]),
        'assignment' => [
            'title' => 'Assignment: Request–Response Diagram',
            'description' => '<p>Draw and explain how a contact form on a school website saves a message.</p>',
            'instructions' => '<ol><li>Draw a diagram with a <strong>browser</strong>, <strong>web server with PHP</strong> and a <strong>database</strong>.</li><li>Number the arrows to show the five steps: submit, request, PHP validates, database stores, response returns.</li><li>Label each part as frontend, backend or database.</li><li>Under the diagram, list three things a school website might need to save.</li><li>Draw on paper and take a clear photo, or use any drawing tool and export PNG or PDF.</li></ol>',
            'prompt' => 'In your own words, why can a Bootstrap contact form not save messages without a backend?',
            'upload' => true,
            'xp' => 50,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 2
    [
        'title' => 'Setting Up XAMPP and Running PHP',
        'summary' => 'Install XAMPP, start Apache and the database service, create a project inside htdocs and run your first PHP file through localhost.',
        'question_of_day' => 'How can your own computer act like a small web server?',
        'objectives' => "Explain the purpose of Apache, PHP, MariaDB/MySQL and phpMyAdmin in XAMPP.\nStart and stop local services safely.\nCreate a project folder in the web root (htdocs).\nRun a PHP file through localhost.",
        'guidance' => "Before class: install XAMPP on every machine and confirm http://localhost/ opens. Installation in class can take 20+ minutes.\n0–15 min: recap the request–response cycle; explain that XAMPP puts a server on your own computer.\n15–40 min: tour the XAMPP Control Panel; start Apache and MySQL; open localhost and phpMyAdmin.\n40–70 min: create C:\\xampp\\htdocs\\backend-course\\index.php together and echo Hello.\n70–95 min: mix HTML and PHP; use View Source to prove the browser never sees PHP.\n95–110 min: practice task (my-first-site).\n110–120 min: knowledge check and assignment.\nCommon problems: port 80/443 already in use (Skype, IIS, WAMP); opening the file by double-clicking instead of via localhost.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 2 · Week 1', 'Setting Up XAMPP and Running PHP', 'Turn your laptop into a small web server and run your first PHP program.'),
            $box('key', 'Learning objectives', '<ul><li>Explain the purpose of <strong>Apache</strong>, <strong>PHP</strong>, <strong>MariaDB/MySQL</strong> and <strong>phpMyAdmin</strong> in XAMPP.</li><li>Start and stop local services safely.</li><li>Create a project folder in the web root (<code>htdocs</code>).</li><li>Run a PHP file through <code>localhost</code>.</li></ul>'),
            $plan([
                ['0:00 – 0:15', 'Recap: why PHP needs a web server'],
                ['0:15 – 0:40', 'Install and tour XAMPP; start Apache and MySQL'],
                ['0:40 – 1:10', 'First project in htdocs: echo Hello'],
                ['1:10 – 1:35', 'HTML and PHP in one file; View Source'],
                ['1:35 – 1:50', 'Practice task'],
                ['1:50 – 2:00', 'Knowledge check and assignment'],
            ]),

            $h2('1. What is a local development environment?'),
            $p('A <strong>development environment</strong> is the set of tools used to build and test a website before it is published online. XAMPP provides a local web server and database tools. <strong>“Local”</strong> means the website is running on your own computer, not yet available to everyone on the internet.'),
            $p('PHP cannot run by double-clicking a file the way an HTML page can. A web server must receive the request and pass the <code>.php</code> file to PHP. XAMPP gives you that server.'),
            $table(['XAMPP part', 'What it is', 'Its job in this course'], [
                ['<strong>Apache</strong>', 'Web server', 'Receives browser requests for <code>http://localhost/…</code> and runs PHP files'],
                ['<strong>PHP</strong>', 'Server-side language', 'Executes your <code>.php</code> code and produces HTML'],
                ['<strong>MariaDB / MySQL</strong>', 'Database server', 'Stores data in tables (XAMPP may bundle MariaDB, a MySQL-compatible server)'],
                ['<strong>phpMyAdmin</strong>', 'Web-based database tool', 'Lets you create databases and tables and run SQL in the browser'],
                ['<strong>Control Panel</strong>', 'XAMPP’s window', 'Start, stop and check the logs of each service'],
            ]),
            $flow([
                ['Browser', 'http://localhost/backend-course/', '#2563eb'],
                ['Apache', 'finds the file in htdocs', '#0ea5e9'],
                ['PHP', 'runs the code', '#7c3aed'],
                ['MariaDB', 'data (from Lesson 5)', '#059669'],
            ]),
            $box('tip', 'Compatibility note', '<p>Depending on the XAMPP release, the database component may be <strong>MariaDB</strong> rather than Oracle MySQL. The Control Panel still labels it “MySQL”. Everything taught in this course works with both.</p>'),

            $h2('2. Install and start XAMPP'),
            $steps([
                'Download XAMPP from <a href="https://www.apachefriends.org/">apachefriends.org</a> and choose the installer for your operating system.',
                'Install Apache, PHP, the database component and phpMyAdmin. The default installation options are normally suitable for this course.',
                'Open the <strong>XAMPP Control Panel</strong>. Click <strong>Start</strong> next to <strong>Apache</strong> and <strong>MySQL</strong>. Both names should turn green.',
                'Open <a href="http://localhost/">http://localhost/</a> in your browser. The XAMPP welcome page or local dashboard should appear.',
                'If Apache cannot start, another program may already be using port <strong>80</strong> or <strong>443</strong>. Ask the instructor to help identify the conflict; do not randomly change system settings.',
                'If the database service cannot start, check the XAMPP log and ask the instructor before deleting or replacing database files.',
            ]),

            $h2('3. Create your first project'),
            $p('On a standard Windows XAMPP installation, projects are placed inside <code>C:\xampp\htdocs</code>. This folder is called the <strong>web root</strong>: Apache serves files from here. Create a folder named <code>backend-course</code> and inside it create <code>index.php</code>.'),
            $pre(<<<'CODE'
                C:\xampp\htdocs\
                └── backend-course\
                    └── index.php      →  http://localhost/backend-course/
                CODE),
            $pre(<<<'CODE'
                <?php
                echo "Hello, web developers!";
                ?>
                CODE),
            $p('Open <a href="http://localhost/backend-course/">http://localhost/backend-course/</a> in the browser. You should see the message. Notice that you visit the file <strong>through localhost</strong>, not by double-clicking it in File Explorer. PHP must be processed by the web server.'),
            $table(['Folder or file', 'URL in the browser'], [
                ['<code>htdocs\backend-course\index.php</code>', '<code>http://localhost/backend-course/</code> (index.php opens automatically)'],
                ['<code>htdocs\backend-course\about.php</code>', '<code>http://localhost/backend-course/about.php</code>'],
                ['<code>htdocs\my-first-site\index.php</code>', '<code>http://localhost/my-first-site/</code>'],
            ]),

            $h2('4. HTML and PHP in one file'),
            $p('A <code>.php</code> file can contain normal HTML. Only the parts between <code>&lt;?php</code> and <code>?&gt;</code> are run by PHP.'),
            $pre(<<<'CODE'
                <!doctype html>
                <html lang="en">
                <head>
                  <meta charset="UTF-8">
                  <title>My first PHP page</title>
                </head>
                <body>
                  <h1>Welcome!</h1>
                  <?php
                  echo "<p>This paragraph was generated by PHP.</p>";
                  ?>
                </body>
                </html>
                CODE),
            $p('The server executes the PHP code and sends the resulting output to the browser. <strong>The browser does not receive the PHP source code.</strong> Right-click the page and choose <em>View page source</em>: you will see only this:'),
            $pre(<<<'CODE'
                <h1>Welcome!</h1>
                <p>This paragraph was generated by PHP.</p>
                CODE),
            $box('try', 'Guided practical: prove PHP runs on the server', $steps([
                'Add <code>echo date("l, j F Y");</code> inside the PHP block and refresh. Today’s date appears.',
                'View the page source. Can you find the word <code>date</code>? (You cannot — only its result.)',
                'Now open the same file by double-clicking it in File Explorer. What do you see instead?',
                'Optional check: create <code>info.php</code> containing only <code>&lt;?php phpinfo(); ?&gt;</code>, open it at <code>http://localhost/backend-course/info.php</code>, confirm the PHP version, then <strong>delete the file</strong> (it exposes server details).',
            ])),

            $h2('5. Common beginner mistakes'),
            $box('warn', 'Watch out', '<ul><li><strong>PHP code appears as text in the browser.</strong> The file is not running through Apache. Use a <code>http://localhost/…</code> URL and check Apache is green.</li><li><strong>Saved as <code>index.php.txt</code> or <code>index.html</code>.</strong> PHP only runs in files ending in <code>.php</code>. Turn on file extensions in File Explorer.</li><li><strong>Missing semicolon.</strong> Most PHP statements end with <code>;</code>. A missing one causes a “syntax error, unexpected…” message.</li><li><strong>Project outside htdocs.</strong> Apache only serves files inside the web root.</li></ul>'),
            $table(['Problem', 'What to check first'], [
                ['404 Not Found', 'Check the folder and file name; confirm the URL matches the project folder under htdocs'],
                ['PHP code appears as text', 'Open through localhost; check Apache is running'],
                ['Apache will not start', 'Another service may be using port 80/443. Read the XAMPP log and ask the instructor'],
                ['Blank white page', 'There may be a PHP error; check for missing semicolons or quotes'],
            ]),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['Local development environment', 'Tools on your own computer for building and testing a site before publishing'],
                ['XAMPP', 'A free package containing Apache, PHP, MariaDB/MySQL and phpMyAdmin'],
                ['localhost', 'The name your computer uses for itself; <code>http://localhost/</code> means “this computer’s web server”'],
                ['Web root (htdocs)', 'The folder Apache serves files from'],
                ['Port', 'A numbered “door” a service listens on; Apache uses 80 (HTTP) and 443 (HTTPS)'],
                ['phpMyAdmin', 'A browser tool for managing MySQL/MariaDB databases'],
                ['echo', 'A PHP statement that sends output into the page'],
            ]),

            $h2('Practice task'),
            $box('try', 'On your own', '<ol><li>Create a folder called <code>my-first-site</code> inside <code>htdocs</code>.</li><li>Create <code>index.php</code> and display your name, course name and a welcome heading.</li><li>Add an HTML list containing three things you want to build.</li><li>Change the message and refresh the browser to see the result.</li><li>Bonus: link Bootstrap from the CDN so the page looks like your Web 1 projects.</li></ol>'),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What is localhost?</li><li>What does Apache do?</li><li>Why should a PHP file be opened through localhost?</li><li>What is phpMyAdmin used for?</li></ol>'),
            $check([
                'Start and stop Apache and MySQL in the XAMPP Control Panel',
                'Create a project folder inside htdocs',
                'Run a PHP file at http://localhost/…',
                'Explain why the browser never sees PHP source code',
            ]),
            $sources(['Apache Friends / XAMPP' => 'https://www.apachefriends.org/'] + $phpManual),
        ]),
        'assignment' => [
            'title' => 'Assignment: My First PHP Page',
            'description' => '<p>Run your own PHP page through localhost and show the evidence.</p>',
            'instructions' => '<ol><li>Create <code>htdocs/my-first-site/index.php</code>.</li><li>Display a welcome heading, your name and the course name using <code>echo</code>.</li><li>Add an HTML list of three things you want to build.</li><li>Take two screenshots: the page at <code>http://localhost/my-first-site/</code> (address bar visible) and the XAMPP Control Panel with Apache running.</li><li>Upload <code>index.php</code> and the screenshots (or zip them together).</li></ol>',
            'prompt' => 'What did you see when you opened View Source on your page, and why was the PHP code not there?',
            'upload' => true,
            'xp' => 50,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 3
    [
        'title' => 'PHP Fundamentals: Output, Variables, Conditions and Loops',
        'summary' => 'Write real PHP: echo output, store values in variables, recognise data types, make decisions with if/else and repeat work with loops.',
        'question_of_day' => 'How can a page make decisions and display changing information?',
        'objectives' => "Use echo to display output.\nCreate variables and identify common data types.\nUse if/else to make decisions.\nUse loops to repeat instructions.\nCombine PHP output with HTML.",
        'guidance' => "0–10 min: recap — PHP runs on the server and outputs HTML.\n10–35 min: syntax rules, variables, concatenation and data types. Learners type every example.\n35–55 min: conditions — if/else, elseif, comparison operators; stress == vs ===.\n55–75 min: arrays and foreach (with htmlspecialchars), then for and while.\n75–100 min: guided practical — course welcome page with the alternative syntax.\n100–115 min: independent practice.\n115–120 min: knowledge check.\nCommon mistakes: missing $, missing semicolon, using + instead of . to join strings, = instead of == in conditions.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 3 · Week 1', 'PHP Fundamentals: Output, Variables, Conditions and Loops', 'The building blocks every PHP program uses.'),
            $box('key', 'Learning objectives', '<ul><li>Use <code>echo</code> to display output.</li><li>Create <strong>variables</strong> and identify common <strong>data types</strong>.</li><li>Use <code>if</code>/<code>else</code> to make decisions.</li><li>Use <strong>loops</strong> to repeat instructions.</li><li>Combine PHP output with HTML.</li></ul>'),
            $plan([
                ['0:00 – 0:35', 'Syntax, echo, variables and data types'],
                ['0:35 – 0:55', 'Conditions: if, else, elseif and comparison operators'],
                ['0:55 – 1:15', 'Arrays and loops'],
                ['1:15 – 1:40', 'Guided practical: course welcome page'],
                ['1:40 – 2:00', 'Independent practice and knowledge check'],
            ]),

            $h2('1. PHP syntax rules'),
            $table(['Rule', 'Example'], [
                ['PHP code goes inside PHP tags', '<code>&lt;?php … ?&gt;</code>'],
                ['Most statements end with a semicolon', '<code>echo "Hi";</code>'],
                ['A variable starts with a dollar sign', '<code>$studentName</code>'],
                ['Variable names are case-sensitive', '<code>$studentName</code> and <code>$studentname</code> are different'],
                ['Comments are ignored by PHP', '<code>// one line</code> or <code>/* many lines */</code>'],
            ]),

            $h2('2. Output and variables'),
            $p('A <strong>variable</strong> is a named box that stores a value. You create it by assigning a value with <code>=</code>.'),
            $pre(<<<'CODE'
                <?php
                $studentName = "Amina";
                $age = 14;
                $isRegistered = true;

                echo $studentName;
                echo "<p>Age: " . $age . "</p>";
                ?>
                CODE),
            $p('The dot (<code>.</code>) <strong>joins strings together</strong> in PHP (this is called <em>concatenation</em>). <code>echo</code> sends output into the page. Double-quoted strings can also include variables directly: <code>echo "&lt;p&gt;Age: $age&lt;/p&gt;";</code>'),
            $box('warn', 'Safety first', '<p>In real projects, escape user-supplied text before placing it into HTML. The safe display pattern, <code>htmlspecialchars()</code>, is introduced below and used throughout Lesson 4.</p>'),

            $h2('3. Common data types'),
            $table(['Type', 'Meaning', 'Example'], [
                ['<strong>String</strong>', 'Text, inside quotes', '<code>"Amina"</code>, <code>"Web Development"</code>'],
                ['<strong>Integer</strong>', 'A whole number', '<code>14</code>, <code>-3</code>, <code>2026</code>'],
                ['<strong>Float</strong>', 'A decimal number', '<code>12.5</code>, <code>3.14</code>'],
                ['<strong>Boolean</strong>', 'True or false', '<code>true</code>, <code>false</code>'],
                ['<strong>Array</strong>', 'A collection of values', '<code>["Amina", "Brian", "Joel"]</code>'],
            ]),
            $pre(<<<'CODE'
                <?php
                $product = "Exercise book";   // string
                $price = 1500;                // integer (UGX)
                $discount = 0.1;              // float
                $inStock = true;              // boolean
                $sizes = ["A5", "A4"];        // array

                $total = $price * 3;
                echo "<p>3 x $product = UGX $total</p>";
                var_dump($discount);          // shows type and value: float(0.1)
                ?>
                CODE),
            $box('tip', 'Debugging tip', '<p><code>var_dump($value)</code> prints both the type and the value. Use it when you are not sure what a variable contains.</p>'),

            $h2('4. Conditions: making decisions'),
            $pre(<<<'CODE'
                <?php
                $score = 72;

                if ($score >= 50) {
                    echo "You passed.";
                } else {
                    echo "Keep practising.";
                }
                ?>
                CODE),
            $p('The condition inside the parentheses is checked. If it is <strong>true</strong>, the first block runs; otherwise, the <code>else</code> block runs. Use <code>elseif</code> to check more than two cases:'),
            $pre(<<<'CODE'
                <?php
                $score = 72;

                if ($score >= 80) {
                    echo "Distinction";
                } elseif ($score >= 50) {
                    echo "Pass";
                } else {
                    echo "Not yet — try again";
                }
                ?>
                CODE),
            $h3('Comparison and logical operators'),
            $table(['Operator', 'Meaning', 'Example (true)'], [
                ['<code>==</code>', 'Equal value', '<code>5 == "5"</code>'],
                ['<code>===</code>', 'Equal value <strong>and</strong> type (prefer this)', '<code>5 === 5</code>'],
                ['<code>!=</code> / <code>!==</code>', 'Not equal / not identical', '<code>5 !== "5"</code>'],
                ['<code>&gt;</code> <code>&lt;</code> <code>&gt;=</code> <code>&lt;=</code>', 'Greater / less (or equal)', '<code>72 &gt;= 50</code>'],
                ['<code>&amp;&amp;</code>', 'And — both must be true', '<code>$age &gt;= 13 &amp;&amp; $age &lt;= 17</code>'],
                ['<code>||</code>', 'Or — at least one is true', '<code>$day === "Sat" || $day === "Sun"</code>'],
                ['<code>!</code>', 'Not — flips true/false', '<code>!$isRegistered</code>'],
            ]),
            $box('key', 'Key idea', '<p>Prefer <code>===</code> when comparing values whose types matter. <code>"0" == false</code> is true in PHP, but <code>"0" === false</code> is false.</p>'),

            $h2('5. Arrays and loops'),
            $p('A <strong>loop</strong> repeats instructions. A <code>foreach</code> loop is useful when you want to do something for every item in an array.'),
            $pre(<<<'CODE'
                <?php
                $names = ["Amina", "Brian", "Joel"];

                foreach ($names as $name) {
                    echo "<p>" . htmlspecialchars($name) . "</p>";
                }
                ?>
                CODE),
            $p('<code>htmlspecialchars()</code> converts special HTML characters (such as <code>&lt;</code> and <code>&gt;</code>) so text is displayed as text rather than interpreted as markup.'),
            $h3('Associative arrays'),
            $p('An associative array uses names (keys) instead of numbers. Database rows arrive in PHP in exactly this shape from Lesson 6 onwards.'),
            $pre(<<<'CODE'
                <?php
                $student = [
                    "name"  => "Amina",
                    "age"   => 14,
                    "class" => "S2",
                ];

                echo $student["name"];            // Amina

                foreach ($student as $key => $value) {
                    echo "<p>$key: " . htmlspecialchars((string) $value) . "</p>";
                }
                ?>
                CODE),
            $h3('for and while loops'),
            $pre(<<<'CODE'
                <?php
                // for: when you know how many times to repeat
                for ($i = 1; $i <= 5; $i++) {
                    echo "<p>Lesson $i</p>";
                }

                // while: repeat as long as a condition is true
                $seats = 3;
                while ($seats > 0) {
                    echo "<p>Seats left: $seats</p>";
                    $seats--;
                }
                ?>
                CODE),
            $table(['Loop', 'Best used when'], [
                ['<code>foreach</code>', 'Going through every item in an array (most common in web apps)'],
                ['<code>for</code>', 'You know how many times to repeat'],
                ['<code>while</code>', 'You repeat until something changes'],
            ]),

            $h2('6. Guided practical: a course welcome page'),
            $p('PHP has a shorter <strong>alternative syntax</strong> that reads well inside HTML: <code>&lt;?= … ?&gt;</code> is short for <code>&lt;?php echo … ?&gt;</code>, and <code>if: … else: … endif;</code> replaces curly braces.'),
            $pre(<<<'CODE'
                <?php
                $course = "Backend Web Development";
                $learner = "Amina";
                $lessonsCompleted = 3;
                $totalLessons = 10;
                ?>
                <h1>Welcome, <?= htmlspecialchars($learner) ?>!</h1>
                <p>You are studying <?= htmlspecialchars($course) ?>.</p>
                <p>Lessons completed: <?= $lessonsCompleted ?> of <?= $totalLessons ?>.</p>

                <?php if ($lessonsCompleted >= $totalLessons): ?>
                    <p>Course completed!</p>
                <?php else: ?>
                    <p>Keep learning. You are making progress.</p>
                <?php endif; ?>
                CODE),
            $box('try', 'Build it together', $steps([
                'Save the code as <code>htdocs/backend-course/welcome.php</code> and open it through localhost.',
                'Change <code>$lessonsCompleted</code> to <code>10</code> and refresh. Which message appears now?',
                'Add a Bootstrap progress bar whose width is <code>&lt;?= $lessonsCompleted * 10 ?&gt;%</code>.',
                'Add an array of the 10 lesson titles and list them with <code>foreach</code>.',
            ])),

            $h2('7. Common mistakes'),
            $box('warn', 'Watch out', '<ul><li><strong>Forgetting the <code>$</code></strong>: <code>name = "Amina";</code> is a syntax error.</li><li><strong>Using <code>+</code> to join text</strong>: in PHP use <code>.</code> — <code>"Hi " . $name</code>.</li><li><strong><code>=</code> instead of <code>==</code>/<code>===</code> in a condition</strong>: <code>if ($score = 50)</code> <em>assigns</em> 50 and is always true.</li><li><strong>Missing semicolon or closing brace</strong>: read the line number in the error, then look at the line <em>before</em> it too.</li><li><strong>Single quotes do not insert variables</strong>: <code>\'Hi $name\'</code> prints the text <code>$name</code>.</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['Variable', 'A named storage location for a value; starts with <code>$</code>'],
                ['Data type', 'The kind of value: string, integer, float, boolean, array'],
                ['Concatenation', 'Joining strings with the dot operator <code>.</code>'],
                ['Condition', 'An expression that is true or false, used by <code>if</code>'],
                ['Loop', 'A structure that repeats instructions'],
                ['Array', 'A collection of values; associative arrays use named keys'],
                ['htmlspecialchars()', 'Converts special characters so text is shown as text, not HTML'],
            ]),

            $h2('Independent practice'),
            $box('try', 'On your own', '<ol><li>Create variables for a product name, price and quantity, then display them and the total cost.</li><li>Use an <code>if</code>/<code>else</code> statement to check whether a learner’s score is at least 50.</li><li>Create an array of five favourite foods and display each item using <code>foreach</code>.</li><li>Change the values and explain how the output changes.</li></ol>'),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What symbol begins a PHP variable?</li><li>What does <code>echo</code> do?</li><li>What is the difference between an <code>if</code> block and an <code>else</code> block?</li><li>When would you use <code>foreach</code>?</li><li>What is the difference between <code>==</code> and <code>===</code>?</li></ol>'),
            $check([
                'Create variables of each common data type',
                'Join text and variables with the dot operator',
                'Write if / elseif / else decisions',
                'Loop over an array with foreach and escape each value',
                'Mix PHP and HTML using &lt;?= ?&gt; and the alternative syntax',
            ]),
            $sources($phpManual),
        ]),
        'assignment' => [
            'title' => 'Assignment: Report Card Generator',
            'description' => '<p>Use variables, arrays, conditions and loops to generate a learner report card.</p>',
            'instructions' => '<ol><li>Create <code>report.php</code> with a learner name and an associative array of at least five subjects and scores, for example <code>["Maths" =&gt; 72, …]</code>.</li><li>Use <code>foreach</code> to show each subject and score in a Bootstrap table.</li><li>Use <code>if</code>/<code>elseif</code>/<code>else</code> to show <em>Distinction</em> (80+), <em>Pass</em> (50–79) or <em>Not yet</em> for each subject.</li><li>Calculate and show the average score.</li><li>Escape text with <code>htmlspecialchars()</code>.</li><li>Upload <code>report.php</code> and a screenshot of the page in the browser.</li></ol>',
            'prompt' => 'Explain how your loop and your if/elseif/else work together to produce each row of the report.',
            'upload' => true,
            'xp' => 60,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 4
    [
        'title' => 'HTML Forms, PHP and Validation',
        'summary' => 'Send form data to PHP with action, method and name, read it with $_POST, validate it on the server and display it safely with htmlspecialchars().',
        'question_of_day' => 'How does information move from a form into PHP?',
        'objectives' => "Identify the purpose of action, method, name and required in a form.\nRead submitted values using \$_POST.\nDistinguish browser-side checks from server-side validation.\nDisplay submitted text safely using htmlspecialchars().",
        'guidance' => "0–15 min: recap Web 1 forms; ask what happens when you click Submit right now (nothing is saved).\n15–35 min: form anatomy — action, method, name, id, required. Stress that PHP reads name, not id.\n35–50 min: GET vs POST; show values appearing in the URL with GET.\n50–80 min: build index.php + process.php together; walk through trim, ??, filter_var and htmlspecialchars.\n80–95 min: test cases — empty name, invalid email, valid data, and a <script> tag (show it is displayed as text).\n95–115 min: independent practice (phone, course dropdown).\n115–120 min: knowledge check.\nDemo idea: remove the required attribute with browser DevTools and submit — server validation still catches it.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 4 · Week 1', 'HTML Forms, PHP and Validation', 'Your first form that actually does something on the server.'),
            $box('key', 'Learning objectives', '<ul><li>Identify the purpose of <code>action</code>, <code>method</code>, <code>name</code> and <code>required</code> in a form.</li><li>Read submitted values using <code>$_POST</code>.</li><li>Distinguish browser-side checks from <strong>server-side validation</strong>.</li><li>Display submitted text safely using <code>htmlspecialchars()</code>.</li></ul>'),
            $plan([
                ['0:00 – 0:35', 'Form anatomy; GET and POST'],
                ['0:35 – 1:20', 'Build the form and process.php; validate and escape'],
                ['1:20 – 1:35', 'Test with good and bad input'],
                ['1:35 – 2:00', 'Independent practice and knowledge check'],
            ]),

            $h2('1. The important parts of a form'),
            $p('An HTML form collects information. Four attributes connect it to PHP:'),
            $table(['Attribute', 'Where', 'What it does'], [
                ['<code>action</code>', '<code>&lt;form&gt;</code>', 'The server page that receives the form, e.g. <code>process.php</code>'],
                ['<code>method</code>', '<code>&lt;form&gt;</code>', 'How the browser sends the values: <code>get</code> or <code>post</code>'],
                ['<code>name</code>', 'Each input', 'The <strong>key</strong> PHP uses to read the value: <code>$_POST["fullname"]</code>'],
                ['<code>id</code>', 'Each input', 'Connects the <code>&lt;label for&gt;</code> and CSS — <strong>PHP does not read it</strong>'],
                ['<code>required</code>', 'Each input', 'A browser check that the field is not empty (can be bypassed)'],
            ]),
            $pre(<<<'CODE'
                <!-- index.php -->
                <form action="process.php" method="post">
                  <label for="fullname">Full name</label>
                  <input id="fullname" name="fullname" type="text" required>

                  <label for="email">Email</label>
                  <input id="email" name="email" type="email" required>

                  <button type="submit">Register</button>
                </form>
                CODE),
            $flow([
                ['index.php', 'Form with action="process.php"', '#2563eb'],
                ['POST request', 'fullname=Amina&amp;email=…', '#0ea5e9'],
                ['process.php', 'reads $_POST, validates', '#7c3aed'],
                ['Response', 'errors or thank-you page', '#f97316'],
            ]),

            $h2('2. GET and POST'),
            $table(['', 'GET', 'POST'], [
                ['<strong>Where the values go</strong>', 'In the URL query string: <code>search.php?q=php</code>', 'In the request body (not visible in the URL)'],
                ['<strong>Read in PHP with</strong>', '<code>$_GET["q"]</code>', '<code>$_POST["fullname"]</code>'],
                ['<strong>Good for</strong>', 'Searches and filters that can be bookmarked', 'Creating or changing data (registration, messages, login)'],
                ['<strong>Passwords?</strong>', '<strong>Never</strong> — they appear in history and logs', 'Yes, but only over HTTPS on a real site'],
            ]),
            $box('warn', 'POST is not encryption', '<p>POST does not automatically encrypt information. <strong>HTTPS</strong> is still required when data travels over a network. Never put passwords in a GET URL.</p>'),

            $h2('3. Read and validate submitted data'),
            $p('Create <code>process.php</code> in the same folder:'),
            $pre(<<<'CODE'
                <?php
                // process.php
                if ($_SERVER["REQUEST_METHOD"] === "POST") {
                    $name = trim($_POST["fullname"] ?? "");
                    $email = trim($_POST["email"] ?? "");
                    $errors = [];

                    if ($name === "") {
                        $errors[] = "Please enter your name.";
                    }

                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $errors[] = "Please enter a valid email address.";
                    }

                    if (count($errors) > 0) {
                        foreach ($errors as $error) {
                            echo "<p>" . htmlspecialchars($error) . "</p>";
                        }
                    } else {
                        echo "<p>Thank you, " . htmlspecialchars($name) . ".</p>";
                        echo "<p>Your email is " . htmlspecialchars($email) . ".</p>";
                    }
                }
                ?>
                CODE),
            $table(['Code', 'What it does'], [
                ['<code>$_SERVER["REQUEST_METHOD"] === "POST"</code>', 'Only process the form when it was actually submitted with POST'],
                ['<code>$_POST["fullname"] ?? ""</code>', 'The <strong>null coalescing operator</strong> supplies an empty string if the key is missing (avoids “Undefined array key”)'],
                ['<code>trim()</code>', 'Removes spaces from the beginning and end, so <code>"   "</code> becomes <code>""</code>'],
                ['<code>$errors[] = "…"</code>', 'Adds a message to the end of the errors array'],
                ['<code>filter_var($email, FILTER_VALIDATE_EMAIL)</code>', 'Checks the email has a valid email format; returns false if not'],
                ['<code>count($errors) &gt; 0</code>', 'True when at least one rule failed'],
                ['<code>htmlspecialchars()</code>', 'Escapes text so the browser shows it instead of running it as HTML'],
            ]),

            $h2('4. Browser checks vs server-side validation'),
            $table(['', 'Browser-side checks', 'Server-side validation'], [
                ['<strong>Examples</strong>', '<code>required</code>, <code>type="email"</code>, <code>maxlength</code>', '<code>trim</code>, <code>filter_var</code>, your own <code>if</code> rules in PHP'],
                ['<strong>Runs in</strong>', 'The visitor’s browser', 'The web server'],
                ['<strong>Purpose</strong>', 'Fast, friendly feedback', 'The real gatekeeper — protects your data'],
                ['<strong>Can be bypassed?</strong>', 'Yes — DevTools, old browsers, scripts', 'No — the visitor cannot change your PHP'],
            ]),
            $box('key', 'Key idea', '<p>Use both. Browser checks help honest users; <strong>server-side validation is required</strong> because visitors can bypass browser checks.</p>'),

            $h2('5. Security rule: escape output'),
            $p('Do not print untrusted form values directly into HTML. Imagine someone types this into the name field:'),
            $pre('<script>alert("hacked")</script>'),
            $p('Without escaping, the browser would <strong>run</strong> that script. This attack is called <strong>cross-site scripting (XSS)</strong>. With escaping, the visitor just sees the text.'),
            $pre(<<<'CODE'
                <?php
                // Recommended full form when showing user text in HTML:
                echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                ?>
                CODE),
            $table(['Character typed', 'After htmlspecialchars()', 'Browser shows'], [
                ['<code>&lt;</code>', '<code>&amp;lt;</code>', '&lt;'],
                ['<code>&gt;</code>', '<code>&amp;gt;</code>', '&gt;'],
                ['<code>"</code>', '<code>&amp;quot;</code>', '"'],
                ['<code>\'</code>', '<code>&amp;#039;</code>', '\''],
                ['<code>&amp;</code>', '<code>&amp;amp;</code>', '&amp;'],
            ]),
            $box('tip', 'Validation vs escaping', '<p><strong>Validation</strong> checks whether data follows your rules. <strong>Escaping</strong> helps prevent the browser from treating user text as HTML or JavaScript. You need both.</p>'),

            $h2('6. Guided practical'),
            $box('try', 'Build and test', $steps([
                'Create <code>htdocs/backend-course/forms/index.php</code> containing the form, and <code>process.php</code> containing the PHP code above.',
                'Submit the form with an <strong>empty name</strong>. (Remove <code>required</code> temporarily, or delete it with DevTools.)',
                'Submit with an <strong>invalid email</strong> such as <code>amina@</code> (remove <code>type="email"</code> to let it through).',
                'Submit with <strong>valid information</strong>. Observe the thank-you message.',
                'Submit <code>&lt;b&gt;Amina&lt;/b&gt;</code> as the name. Is it bold, or shown as text?',
            ])),
            $table(['Test', 'Input', 'Expected result'], [
                ['Empty name', 'name = (blank), email = amina@example.com', '“Please enter your name.”'],
                ['Spaces only', 'name = “&nbsp;&nbsp;&nbsp;”', '“Please enter your name.” (trim removed the spaces)'],
                ['Bad email', 'email = amina@', '“Please enter a valid email address.”'],
                ['Valid', 'Amina / amina@example.com', 'Thank-you message with both values'],
                ['HTML in name', '&lt;b&gt;Amina&lt;/b&gt;', 'The tags are shown as text, not bold'],
            ]),

            $h2('7. Common mistakes'),
            $box('warn', 'Watch out', '<ul><li><strong>“Undefined array key”</strong>: the input’s <code>name</code> does not match the key in <code>$_POST</code>, or the form used GET. Use <code>?? ""</code>.</li><li><strong>Using <code>id</code> instead of <code>name</code></strong>: an input without <code>name</code> is not sent at all.</li><li><strong>Wrong <code>action</code> path</strong>: a 404 after submitting means the file name or folder is wrong.</li><li><strong>Trusting <code>required</code></strong>: it is only a browser convenience.</li><li><strong>Echoing raw input</strong>: always wrap user text in <code>htmlspecialchars()</code>.</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['Superglobal', 'A built-in PHP array available everywhere, e.g. <code>$_POST</code>, <code>$_GET</code>, <code>$_SERVER</code>'],
                ['Validation', 'Checking that submitted information follows the rules before using it'],
                ['Escaping', 'Converting special characters so they are displayed as text'],
                ['XSS', 'Cross-site scripting: injecting script into a page through unescaped user input'],
                ['Null coalescing <code>??</code>', 'Returns the left value if it exists and is not null, otherwise the right value'],
                ['Query string', 'The part of a URL after <code>?</code> that carries GET values'],
            ]),

            $h2('Independent practice'),
            $box('try', 'On your own', '<ol><li>Add a <strong>phone number</strong> field and check that it is not empty.</li><li>Add a dropdown (<code>&lt;select name="course"&gt;</code>) with two or more choices.</li><li>Display a helpful error when the selected course is missing.</li><li>Explain why <code>required</code> in HTML is not enough on its own.</li></ol>'),
            $pre(<<<'CODE'
                <label for="course">Course</label>
                <select id="course" name="course">
                  <option value="">-- choose --</option>
                  <option value="web">Web Development</option>
                  <option value="robotics">Robotics</option>
                </select>

                <?php
                $course = $_POST["course"] ?? "";
                $allowed = ["web", "robotics"];
                if (!in_array($course, $allowed, true)) {
                    $errors[] = "Please choose a course.";
                }
                ?>
                CODE),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What does the <code>name</code> attribute do?</li><li>Which superglobal reads POST values?</li><li>Why is server-side validation needed?</li><li>What problem does <code>htmlspecialchars()</code> help prevent?</li><li>What is the difference between GET and POST?</li></ol>'),
            $check([
                'Connect a form to PHP with action, method and name',
                'Read values with $_POST and the ?? operator',
                'Validate required fields and email format on the server',
                'Escape every user value with htmlspecialchars()',
                'Explain why required alone is not enough',
            ]),
            $sources(['MDN: Web forms' => 'https://developer.mozilla.org/en-US/docs/Learn/Forms', 'PHP: filter_var' => 'https://www.php.net/manual/en/function.filter-var.php', 'PHP: htmlspecialchars' => 'https://www.php.net/manual/en/function.htmlspecialchars.php']),
        ]),
        'assignment' => [
            'title' => 'Assignment: Validated Registration Form',
            'description' => '<p>Build a Bootstrap registration form that PHP validates and displays safely.</p>',
            'instructions' => '<ol><li>Create <code>index.php</code> with a Bootstrap-styled form: full name, email, phone and a course dropdown.</li><li>Create <code>process.php</code> that reads the values with <code>$_POST</code>, uses <code>trim()</code> and <code>??</code>, and validates every field (email with <code>filter_var</code>, course from an allowed list).</li><li>Show all errors in a Bootstrap alert, or a thank-you summary when everything is valid.</li><li>Escape every displayed value with <code>htmlspecialchars()</code>.</li><li>Take screenshots of three tests: an error case, a valid case, and a name containing <code>&lt;b&gt;</code> tags.</li><li>Zip both PHP files with the screenshots and upload.</li></ol>',
            'prompt' => 'Why does your form still need server-side validation even though the inputs use required and type="email"?',
            'upload' => true,
            'xp' => 70,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 5
    [
        'title' => 'MySQL Foundations: Databases, Tables and SQL',
        'summary' => 'Understand databases, tables, rows, columns and primary keys, create a database in phpMyAdmin and write CREATE TABLE, INSERT and SELECT statements.',
        'question_of_day' => 'How can a website organise information so it can be found later?',
        'objectives' => "Explain database, table, row, column and primary key.\nOpen phpMyAdmin and create a database and table.\nRun basic SQL statements.\nChoose suitable data types for simple fields.",
        'guidance' => "0–15 min: show a class register on paper — columns, rows, a unique student number. That is a table with a primary key.\n15–35 min: database vocabulary with the contacts table diagram.\n35–60 min: phpMyAdmin tour; create student_portal; run CREATE TABLE contacts in the SQL tab.\n60–80 min: data types; INSERT and SELECT; WHERE and ORDER BY.\n80–105 min: guided activity — class_projects database and projects table.\n105–120 min: knowledge check and assignment.\nCommon errors: forgetting to select the database before running SQL; double quotes vs single quotes; missing commas between columns.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 5 · Week 1', 'MySQL Foundations: Databases, Tables and SQL', 'Give your website a memory.'),
            $box('key', 'Learning objectives', '<ul><li>Explain <strong>database</strong>, <strong>table</strong>, <strong>row</strong>, <strong>column</strong> and <strong>primary key</strong>.</li><li>Open phpMyAdmin and create a database and table.</li><li>Run basic SQL statements.</li><li>Choose suitable data types for simple fields.</li></ul>'),
            $plan([
                ['0:00 – 0:35', 'How relational databases organise data'],
                ['0:35 – 1:00', 'phpMyAdmin: create student_portal and the contacts table'],
                ['1:00 – 1:20', 'Data types; INSERT and SELECT'],
                ['1:20 – 1:45', 'Guided activity: class_projects'],
                ['1:45 – 2:00', 'Knowledge check and assignment'],
            ]),

            $h2('1. How relational databases organise data'),
            $p('A <strong>database</strong> is an organised collection of information. A <strong>relational database</strong> stores information in <strong>tables</strong>. A table contains <strong>columns</strong> (the fields) and <strong>rows</strong> (individual records). One database usually holds several tables.'),
            $flow([
                ['Database server', 'MariaDB / MySQL in XAMPP', '#0f172a'],
                ['Database', 'student_portal', '#1e3a8a'],
                ['Tables', 'contacts · users', '#2563eb'],
                ['Rows', 'one record each', '#059669'],
            ]),
            $h3('Example: the contacts table'),
            $table(['id <em>(primary key)</em>', 'name', 'email', 'message', 'created_at'], [
                ['1', 'Amina', 'amina@example.com', 'Please send course details', '2026-12-01 09:14:00'],
                ['2', 'Brian', 'brian@example.com', 'Is there a weekend class?', '2026-12-01 10:02:00'],
                ['3', 'Joel', 'joel@example.com', 'Thank you for the lesson!', '2026-12-02 15:40:00'],
            ]),
            $table(['Word', 'In the example above'], [
                ['<strong>Table</strong>', 'The whole grid, named <code>contacts</code>'],
                ['<strong>Column</strong> (field)', 'A vertical category: <code>name</code>, <code>email</code>…'],
                ['<strong>Row</strong> (record)', 'One horizontal line: everything about Brian’s message'],
                ['<strong>Primary key</strong>', 'The <code>id</code> column — a unique number for each row'],
            ]),
            $p('A <strong>primary key</strong> uniquely identifies each row. Two people may share a name, but never an id. An auto-incrementing integer id is a common primary key for beginner projects.'),
            $box('think', 'Database or spreadsheet?', '<p>A database is not the same thing as a spreadsheet, although both can display rows and columns. A database enforces rules (types, required fields, unique values), handles many users at once and is searched with SQL by programs like PHP.</p>'),

            $h2('2. Create a database in phpMyAdmin'),
            $steps([
                'Make sure <strong>Apache</strong> and the database service (<strong>MySQL</strong>) are running in XAMPP.',
                'Open <a href="http://localhost/phpmyadmin/">http://localhost/phpmyadmin/</a> in your browser.',
                'Choose <strong>New</strong> in the left panel, enter the database name <code>student_portal</code>, and click <strong>Create</strong>.',
                'Select the new database in the left panel, open the <strong>SQL</strong> tab, paste the statement below and click <strong>Go</strong>.',
            ]),
            $pre(<<<'CODE'
                CREATE TABLE contacts (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(150) NOT NULL,
                    message TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                );
                CODE),
            $h3('Reading the CREATE TABLE statement'),
            $table(['Part', 'Meaning'], [
                ['<code>INT UNSIGNED</code>', 'A whole number that cannot be negative'],
                ['<code>AUTO_INCREMENT</code>', 'The database generates the next id (1, 2, 3…) automatically'],
                ['<code>PRIMARY KEY</code>', 'This column uniquely identifies each row'],
                ['<code>VARCHAR(100)</code>', 'Text up to 100 characters — good for names'],
                ['<code>TEXT</code>', 'Longer text — good for messages'],
                ['<code>NOT NULL</code>', 'A value is required'],
                ['<code>TIMESTAMP DEFAULT CURRENT_TIMESTAMP</code>', 'Records the date and time the row was created, automatically'],
            ]),
            $h3('Choosing data types'),
            $table(['Data type', 'Stores', 'Use it for'], [
                ['<code>INT</code>', 'Whole numbers', 'ids, ages, quantities'],
                ['<code>DECIMAL(10,2)</code>', 'Exact decimals', 'prices and money'],
                ['<code>VARCHAR(n)</code>', 'Short text up to <em>n</em> characters', 'names, emails, titles, phone numbers'],
                ['<code>TEXT</code>', 'Long text', 'messages, descriptions'],
                ['<code>DATE</code> / <code>TIMESTAMP</code>', 'Dates / date and time', 'birthdays / created_at'],
                ['<code>BOOLEAN</code> (<code>TINYINT(1)</code>)', '0 or 1', 'is_active, is_paid'],
            ]),
            $box('tip', 'Phone numbers are text', '<p>Store phone numbers as <code>VARCHAR</code>, not <code>INT</code>. A leading zero (<code>0772…</code>) or a plus sign (<code>+256…</code>) would be lost in a number column.</p>'),

            $h2('3. SQL: the language of the database'),
            $p('<strong>SQL</strong> (Structured Query Language) is how you talk to the database. The four commands you will use most match the four CRUD operations:'),
            $table(['SQL command', 'CRUD operation', 'What it does'], [
                ['<code>INSERT</code>', 'Create', 'Adds a new row'],
                ['<code>SELECT</code>', 'Read', 'Retrieves rows'],
                ['<code>UPDATE</code>', 'Update', 'Changes existing rows (Lesson 8)'],
                ['<code>DELETE</code>', 'Delete', 'Removes rows (Lesson 8)'],
            ]),
            $pre(<<<'CODE'
                -- Add one contact record
                INSERT INTO contacts (name, email, message)
                VALUES ('Amina', 'amina@example.com', 'Please send course details');

                -- View saved records
                SELECT id, name, email, message, created_at
                FROM contacts
                ORDER BY id DESC;
                CODE),
            $p('SQL keywords are often written in UPPERCASE for readability, but SQL is generally not case-sensitive for keywords. Text values are placed inside <strong>single quotes</strong>. A <strong>semicolon</strong> marks the end of a statement. Lines starting with <code>--</code> are comments.'),
            $p('Notice that the <code>INSERT</code> does not give <code>id</code> or <code>created_at</code>: the database fills them in automatically.'),
            $h3('Filtering and sorting'),
            $pre(<<<'CODE'
                -- Only one person's messages
                SELECT name, message FROM contacts WHERE email = 'amina@example.com';

                -- Newest first, only the latest 5
                SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5;

                -- How many messages are there?
                SELECT COUNT(*) FROM contacts;
                CODE),
            $table(['Clause', 'Purpose', 'Example'], [
                ['<code>WHERE</code>', 'Choose which rows', '<code>WHERE id = 2</code>'],
                ['<code>ORDER BY</code>', 'Sort the results (<code>ASC</code> or <code>DESC</code>)', '<code>ORDER BY name ASC</code>'],
                ['<code>LIMIT</code>', 'Return at most n rows', '<code>LIMIT 10</code>'],
                ['<code>*</code>', 'All columns', '<code>SELECT * FROM contacts</code>'],
            ]),

            $h2('4. Guided activity'),
            $box('try', 'Build a class_projects database', $steps([
                'Create a database called <code>class_projects</code>.',
                'Create a table called <code>projects</code> with <code>id</code>, <code>title</code>, <code>description</code> and <code>created_at</code>.',
                'Insert two sample projects using SQL.',
                'Run <code>SELECT * FROM projects;</code> and inspect the returned rows.',
                'Open the <strong>Browse</strong> and <strong>Structure</strong> tabs in phpMyAdmin and match what you see to your SQL.',
            ])),
            $box('tip', 'Model answer', '<p>Try first, then compare.</p>'.$pre(<<<'CODE'
                CREATE TABLE projects (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(150) NOT NULL,
                    description TEXT NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                );

                INSERT INTO projects (title, description)
                VALUES ('Portfolio site', 'My personal site built with Bootstrap'),
                       ('Camp registration', 'A form that saves camp sign-ups');

                SELECT * FROM projects;
                CODE)),

            $h2('5. Common mistakes'),
            $box('warn', 'Watch out', '<ul><li><strong>“No database selected”</strong>: click the database name in phpMyAdmin’s left panel before using the SQL tab.</li><li><strong>Missing comma</strong> between column definitions in <code>CREATE TABLE</code>.</li><li><strong>Extra comma</strong> after the last column, before <code>)</code>.</li><li><strong>Forgetting quotes</strong> around text values: <code>VALUES (Amina)</code> fails; use <code>\'Amina\'</code>.</li><li><strong>Apostrophes inside text</strong>: <code>\'Joel\'s idea\'</code> breaks; write <code>\'Joel\'\'s idea\'</code>. (PHP prepared statements in Lesson 6 solve this for you.)</li><li><strong>Inserting into <code>id</code> yourself</strong>: let <code>AUTO_INCREMENT</code> do it.</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['Database', 'An organised collection of information that can be searched and changed'],
                ['Table', 'A set of rows and columns about one kind of thing'],
                ['Row (record)', 'One item in a table'],
                ['Column (field)', 'One property every row has'],
                ['Primary key', 'A column whose value uniquely identifies each row'],
                ['AUTO_INCREMENT', 'Automatically generates the next number for new rows'],
                ['SQL', 'Structured Query Language, used to work with relational data'],
                ['Query', 'A SQL statement sent to the database'],
            ]),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What is a row? What is a column?</li><li>Why is a primary key useful?</li><li>What does <code>AUTO_INCREMENT</code> do?</li><li>What is the difference between <code>VARCHAR</code> and <code>TEXT</code>?</li><li>What is the difference between a database and a table?</li></ol>'),
            $check([
                'Explain table, row, column and primary key with an example',
                'Create a database and table in phpMyAdmin',
                'Choose suitable data types for names, emails, messages and dates',
                'Write INSERT and SELECT statements, with WHERE and ORDER BY',
            ]),
            $sources(['MySQL Reference Manual' => 'https://dev.mysql.com/doc/', 'phpMyAdmin documentation' => 'https://docs.phpmyadmin.net/']),
        ]),
        'assignment' => [
            'title' => 'Assignment: Design a Database Table',
            'description' => '<p>Design and build a table for a real school or community need, then fill it with sample data.</p>',
            'instructions' => '<ol><li>Choose a topic: library books, club members, school events, or your own idea.</li><li>Create a database and one table with at least <strong>five columns</strong>, including an auto-increment primary key and a <code>created_at</code> timestamp.</li><li>Choose suitable data types and use <code>NOT NULL</code> where a value is required.</li><li>Insert at least <strong>four rows</strong> with SQL.</li><li>Write and run two <code>SELECT</code> queries: one with <code>WHERE</code> and one with <code>ORDER BY</code>.</li><li>Export the database from phpMyAdmin (<strong>Export → SQL</strong>) and upload the <code>.sql</code> file with a screenshot of your query results.</li></ol>',
            'prompt' => 'Explain why you chose the data type for each column, and which column is your primary key.',
            'upload' => true,
            'xp' => 70,
        ],
    ],
];
