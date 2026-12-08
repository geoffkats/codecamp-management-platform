<?php

/*
 * Week 2: Making Websites Functional (lessons 6–10).
 */

$b = require __DIR__.'/blocks.php';
extract($b);

$pdoDocs = ['PHP: PDO' => 'https://www.php.net/manual/en/book.pdo.php', 'PHP: The Right Way — databases' => 'https://phptherightway.com/#databases'];

return [
    // ─────────────────────────────────────────────────────────────── Lesson 6
    [
        'title' => 'Connecting PHP to MySQL Using PDO',
        'summary' => 'Create a reusable db.php connection with PDO, handle connection errors safely with try/catch, and use prepared statements to protect against SQL injection.',
        'question_of_day' => 'How can PHP safely communicate with the database?',
        'objectives' => "Explain why a PHP application needs database credentials.\nCreate a PDO connection.\nUse try/catch to handle connection errors.\nUnderstand why prepared statements are safer than joining user input into SQL.",
        'guidance' => "0–10 min: recap — the contacts table exists in student_portal; now PHP must talk to it.\n10–25 min: what PDO is; the four connection details (host, database, username, password).\n25–50 min: type db.php together; explain DSN, ERRMODE_EXCEPTION and FETCH_ASSOC; then test-connection.php.\n50–65 min: break it on purpose — wrong database name, then fix it.\n65–90 min: SQL injection — show the unsafe concatenated query on the board (do NOT run attacks on real systems), then the prepared version.\n90–110 min: practice — fetch one contact by email and print it.\n110–120 min: knowledge check.\nStress: root with an empty password is only a local XAMPP default; never commit real credentials.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 6 · Week 2', 'Connecting PHP to MySQL Using PDO', 'Build the bridge between your PHP code and your database.'),
            $box('key', 'Learning objectives', '<ul><li>Explain why a PHP application needs <strong>database credentials</strong>.</li><li>Create a <strong>PDO</strong> connection.</li><li>Use <code>try</code>/<code>catch</code> to handle connection errors.</li><li>Understand why <strong>prepared statements</strong> are safer than joining user input into SQL.</li></ul>'),
            $plan([
                ['0:00 – 0:25', 'What is PDO? Credentials and the DSN'],
                ['0:25 – 1:05', 'Build db.php and test-connection.php; break and fix it'],
                ['1:05 – 1:30', 'SQL injection and prepared statements'],
                ['1:30 – 2:00', 'Practice and knowledge check'],
            ]),

            $h2('1. What is PDO?'),
            $p('<strong>PDO</strong> means <strong>PHP Data Objects</strong>. It is a PHP interface for connecting to databases. It lets the program send SQL statements and work with the results. In this course, always use PDO with <strong>prepared statements</strong> rather than building SQL by joining user-submitted text.'),
            $flow([
                ['Your PHP page', 'e.g. messages.php', '#7c3aed'],
                ['db.php', 'creates $pdo once', '#1e3a8a'],
                ['PDO', 'sends SQL, returns rows', '#0ea5e9'],
                ['MariaDB / MySQL', 'student_portal database', '#059669'],
            ]),
            $p('To connect, PHP needs four pieces of information, just like logging into any account:'),
            $table(['Detail', 'Local XAMPP value', 'Meaning'], [
                ['Host', '<code>127.0.0.1</code>', 'Which computer runs the database (this one). Port is commonly <code>3306</code>.'],
                ['Database name', '<code>student_portal</code>', 'Which database to use'],
                ['Username', '<code>root</code>', 'The database account'],
                ['Password', '<code>""</code> (empty)', 'The account password — empty is a <strong>local XAMPP default only</strong>'],
            ]),

            $h2('2. Create a database connection file'),
            $p('Create <code>db.php</code> in your project folder. Every page that needs the database will <code>require</code> this one file, so the connection details live in a single place.'),
            $pre(<<<'CODE'
                <?php
                // db.php
                $host = "127.0.0.1";
                $dbname = "student_portal";
                $username = "root";
                $password = ""; // Common local XAMPP default only

                $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

                try {
                    $pdo = new PDO($dsn, $username, $password, [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]);
                } catch (PDOException $e) {
                    // Log details privately; do not show database secrets to visitors.
                    error_log($e->getMessage());
                    exit("The application could not connect to the database.");
                }
                ?>
                CODE),
            $table(['Code', 'What it does'], [
                ['<code>$dsn</code>', 'The <strong>Data Source Name</strong>: describes the database connection — driver (<code>mysql</code>), host, database name and character set'],
                ['<code>charset=utf8mb4</code>', 'Supports a wide range of characters, including accents and emoji'],
                ['<code>new PDO(…)</code>', 'Opens the connection and stores it in <code>$pdo</code>'],
                ['<code>ERRMODE_EXCEPTION</code>', 'Makes PDO <strong>throw an exception</strong> when a database operation fails, so errors are not silently ignored'],
                ['<code>FETCH_ASSOC</code>', 'Returns each row as an associative array using column names as keys: <code>$row["email"]</code>'],
                ['<code>try { … } catch (PDOException $e)</code>', 'If the connection fails, run the <code>catch</code> block instead of crashing with a scary error'],
                ['<code>error_log()</code>', 'Writes the real error to the server log, where only developers can see it'],
                ['<code>exit("…")</code>', 'Stops the script and shows a friendly, safe message'],
            ]),

            $h2('3. Test the connection'),
            $pre(<<<'CODE'
                <?php
                // test-connection.php
                require "db.php";
                echo "Database connection successful.";
                ?>
                CODE),
            $p('Save this as <code>test-connection.php</code> and visit it through localhost. If the connection fails, check that the database service is running, the database name is correct, the database exists, and the username/password match your local setup.'),
            $pre(<<<'CODE'
                htdocs/backend-course/
                ├── db.php                 ← connection (required by other pages)
                ├── test-connection.php
                └── ...
                CODE),
            $box('try', 'Guided practical: break it, then fix it', $steps([
                'Create <code>db.php</code> and <code>test-connection.php</code>. Visit the test page — you should see “Database connection successful.”',
                'Change <code>$dbname</code> to <code>student_portl</code> (a typo). Refresh. You see only the safe message.',
                'Open <code>C:\xampp\php\logs\php_error_log</code> (or <code>C:\xampp\apache\logs\error.log</code>) to find the real error: <em>Unknown database</em>.',
                'Stop MySQL in the XAMPP Control Panel and refresh. What changes? Start it again.',
                'Correct the name and confirm the connection works again.',
            ])),
            $box('warn', 'Never expose secrets', '<ul><li>Do not upload real passwords, API keys or production database credentials into a public code repository.</li><li>Do not display raw database exception messages to visitors — they can reveal usernames, hostnames and file paths.</li><li>For a real deployed site, store credentials outside publicly accessible files where the hosting setup allows it.</li></ul>'),

            $h2('4. SQL injection and prepared statements'),
            $p('<strong>SQL injection</strong> is when someone submits crafted text that changes the meaning of your database query. It happens when user input is <em>joined directly</em> into SQL.'),
            $h3('Unsafe — never do this'),
            $pre(<<<'CODE'
                <?php
                // UNSAFE: user text becomes part of the SQL command
                $email = $_POST["email"];
                $sql = "SELECT * FROM contacts WHERE email = '" . $email . "'";
                $rows = $pdo->query($sql)->fetchAll();

                // If someone types:   ' OR '1'='1
                // the SQL becomes:    SELECT * FROM contacts WHERE email = '' OR '1'='1'
                // ...which is true for EVERY row, so every message is returned.
                ?>
                CODE),
            $h3('Safe — a prepared statement'),
            $p('A <strong>prepared statement</strong> keeps the SQL structure separate from the values supplied by a visitor. The database receives the command first, with a <strong>placeholder</strong>, and the value afterwards — so the value can never change the command.'),
            $pre(<<<'CODE'
                <?php
                require "db.php";

                $email = "amina@example.com";

                $stmt = $pdo->prepare(
                    "SELECT id, name, email FROM contacts WHERE email = :email"
                );
                $stmt->execute(["email" => $email]);
                $contact = $stmt->fetch();

                if ($contact) {
                    echo htmlspecialchars($contact["name"], ENT_QUOTES, "UTF-8");
                } else {
                    echo "No contact found.";
                }
                ?>
                CODE),
            $table(['Step', 'Method', 'What happens'], [
                ['1. Prepare', '<code>$pdo-&gt;prepare($sql)</code>', 'Sends the SQL with named placeholders like <code>:email</code>'],
                ['2. Execute', '<code>$stmt-&gt;execute([...])</code>', 'Sends the values separately; the database treats them as data only'],
                ['3. Fetch one', '<code>$stmt-&gt;fetch()</code>', 'Returns the next row as an array, or <code>false</code> if none'],
                ['3. Fetch all', '<code>$stmt-&gt;fetchAll()</code>', 'Returns all rows as an array of arrays'],
            ]),
            $box('key', 'Key idea', '<p>Placeholders protect the <strong>database</strong> (SQL injection). <code>htmlspecialchars()</code> protects the <strong>browser</strong> (XSS). A safe page uses both.</p>'),

            $h2('5. Common mistakes'),
            $box('warn', 'Watch out', '<ul><li><strong>“could not find driver”</strong>: the <code>pdo_mysql</code> extension is disabled in <code>php.ini</code> (XAMPP enables it by default).</li><li><strong>“Access denied for user”</strong>: wrong username or password.</li><li><strong>“Unknown database”</strong>: the database does not exist, or the name is misspelled.</li><li><strong>Typing <code>require "db.php"</code> with the wrong path</strong>: the file must be in the same folder, or use the correct relative path.</li><li><strong>Placeholder name mismatch</strong>: <code>:email</code> in SQL needs the key <code>"email"</code> in <code>execute()</code>.</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['PDO', 'PHP Data Objects — a consistent PHP interface for working with databases'],
                ['Credentials', 'The host, database name, username and password needed to connect'],
                ['DSN', 'Data Source Name — a string describing the driver, host, database and charset'],
                ['Exception', 'An error object that is “thrown” and can be “caught” with try/catch'],
                ['SQL injection', 'An attack where crafted input changes the meaning of a SQL query'],
                ['Prepared statement', 'SQL sent with placeholders, with values supplied separately'],
                ['Placeholder', 'A named slot such as <code>:email</code> that is filled with a value at execute time'],
            ]),

            $h2('Practice'),
            $box('try', 'On your own', '<ol><li>Create <code>db.php</code> and <code>test-connection.php</code>.</li><li>Change the database name to a wrong value and observe the safe error message.</li><li>Correct the name and make the connection work.</li><li>Create <code>find-contact.php</code> that uses a prepared statement to find a contact by email and prints the name safely.</li><li>Explain why credentials should not be shared publicly.</li></ol>'),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What does PDO help PHP do?</li><li>What is a DSN?</li><li>Why use prepared statements?</li><li>Why should a production error message not reveal database credentials?</li><li>What is SQL injection?</li></ol>'),
            $check([
                'Write db.php with a DSN, ERRMODE_EXCEPTION and FETCH_ASSOC',
                'Handle a failed connection with try/catch and a safe message',
                'Explain SQL injection with an example',
                'Use prepare, execute and fetch with a named placeholder',
            ]),
            $sources($pdoDocs),
        ]),
        'assignment' => [
            'title' => 'Assignment: Safe Database Connection',
            'description' => '<p>Connect PHP to your database and prove you can query it safely.</p>',
            'instructions' => '<ol><li>Create <code>db.php</code> using PDO with <code>ERRMODE_EXCEPTION</code>, <code>FETCH_ASSOC</code> and a <code>try</code>/<code>catch</code> that shows a safe message.</li><li>Create <code>test-connection.php</code> and screenshot the success message.</li><li>Change the database name to a wrong value and screenshot the safe error message; then fix it.</li><li>Create <code>find-contact.php</code> that looks up a contact by email with a <strong>prepared statement</strong> and displays the name with <code>htmlspecialchars()</code>.</li><li>Zip the PHP files and screenshots and upload.</li></ol>',
            'prompt' => 'In your own words, how does a prepared statement stop SQL injection?',
            'upload' => true,
            'xp' => 70,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 7
    [
        'title' => 'Saving and Displaying Records: INSERT and SELECT',
        'summary' => 'Build a working contact form: validate the submission, INSERT it with a prepared statement, redirect to a thank-you page, and list saved messages safely with SELECT.',
        'question_of_day' => 'How can a contact form save a message and show it later?',
        'objectives' => "Insert a form submission into MySQL using PDO.\nRetrieve records using SELECT.\nDisplay database values safely in HTML.\nUse basic error handling and a redirect after successful submission.",
        'guidance' => "0–10 min: show the finished app (form → thank-you → messages list) so learners see the goal.\n10–30 min: contact.php with Bootstrap; check every name attribute matches the table columns.\n30–60 min: save-contact.php line by line — method check, validation, prepared INSERT, redirect.\n60–80 min: thank-you.php and messages.php with SELECT + fetchAll + escaping.\n80–100 min: guided practical — submit two messages, check phpMyAdmin, check messages.php, try HTML in a message.\n100–115 min: independent practice.\n115–120 min: knowledge check.\nWatch for 'headers already sent' — usually a space or blank line before <?php in save-contact.php.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 7 · Week 2', 'Saving and Displaying Records: INSERT and SELECT', 'Your first complete database-driven feature: a contact form that really saves.'),
            $box('key', 'Learning objectives', '<ul><li>Insert a form submission into MySQL using PDO.</li><li>Retrieve records using <code>SELECT</code>.</li><li>Display database values safely in HTML.</li><li>Use basic error handling and a <strong>redirect</strong> after successful submission.</li></ul>'),
            $plan([
                ['0:00 – 0:30', 'The plan and the contact form'],
                ['0:30 – 1:00', 'save-contact.php: validate, INSERT, redirect'],
                ['1:00 – 1:20', 'messages.php: SELECT and display safely'],
                ['1:20 – 1:40', 'Guided practical and testing'],
                ['1:40 – 2:00', 'Independent practice and knowledge check'],
            ]),

            $h2('1. The four files'),
            $table(['File', 'Job', 'SQL'], [
                ['<code>contact.php</code>', 'Shows the form', '—'],
                ['<code>save-contact.php</code>', 'Receives POST, validates, saves, redirects', '<code>INSERT</code>'],
                ['<code>thank-you.php</code>', 'Confirms the message was sent', '—'],
                ['<code>messages.php</code>', 'Lists saved messages (for staff only in a real site)', '<code>SELECT</code>'],
            ]),
            $flow([
                ['contact.php', 'visitor fills form', '#2563eb'],
                ['save-contact.php', 'validate + INSERT', '#7c3aed'],
                ['contacts table', 'new row saved', '#059669'],
                ['thank-you.php', 'redirect (303/302)', '#f97316'],
            ]),
            $flow([
                ['messages.php', 'staff opens page', '#2563eb'],
                ['SELECT', 'ORDER BY created_at DESC', '#7c3aed'],
                ['fetchAll()', 'array of rows', '#059669'],
                ['foreach + escape', 'safe HTML list', '#f97316'],
            ]),

            $h2('2. Build the contact form'),
            $p('The <code>name</code> attributes match the table columns, and <code>maxlength</code> matches the <code>VARCHAR</code> sizes from Lesson 5.'),
            $pre(<<<'CODE'
                <!-- contact.php -->
                <form action="save-contact.php" method="post">
                  <label for="name">Name</label>
                  <input id="name" name="name" type="text" maxlength="100" required>

                  <label for="email">Email</label>
                  <input id="email" name="email" type="email" maxlength="150" required>

                  <label for="message">Message</label>
                  <textarea id="message" name="message" required></textarea>

                  <button type="submit">Send message</button>
                </form>
                CODE),
            $box('tip', 'Make it look good', '<p>Wrap the form in a Bootstrap <code>.container</code> and <code>.card</code>, and give inputs the <code>.form-control</code> class and labels <code>.form-label</code>. The backend does not care — but your users will.</p>'),

            $h2('3. Save the message'),
            $pre(<<<'CODE'
                <?php
                // save-contact.php
                require "db.php";

                if ($_SERVER["REQUEST_METHOD"] !== "POST") {
                    http_response_code(405);
                    exit("Method not allowed.");
                }

                $name = trim($_POST["name"] ?? "");
                $email = trim($_POST["email"] ?? "");
                $message = trim($_POST["message"] ?? "");

                if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === "") {
                    exit("Please provide a name, valid email and message.");
                }

                $sql = "INSERT INTO contacts (name, email, message)
                        VALUES (:name, :email, :message)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    "name" => $name,
                    "email" => $email,
                    "message" => $message
                ]);

                header("Location: thank-you.php");
                exit;
                ?>
                CODE),
            $table(['Step', 'Code', 'Why'], [
                ['1. Only accept POST', '<code>$_SERVER["REQUEST_METHOD"] !== "POST"</code> → <code>405</code>', 'Someone typing the URL directly should not save anything'],
                ['2. Read the fields', '<code>trim($_POST["name"] ?? "")</code>', 'Avoid missing-key errors and stray spaces'],
                ['3. Validate', '<code>filter_var(…, FILTER_VALIDATE_EMAIL)</code>', 'Never trust the browser checks alone'],
                ['4. Insert safely', '<code>prepare</code> + <code>execute</code> with placeholders', 'Prevents SQL injection; apostrophes in names just work'],
                ['5. Redirect', '<code>header("Location: thank-you.php"); exit;</code>', 'Refreshing the thank-you page will not submit the form twice'],
            ]),
            $box('key', 'Post / Redirect / Get', '<p>After a successful POST, send the browser to a new page with <code>header("Location: …")</code>. If the user presses refresh, they reload the harmless thank-you page instead of re-sending the form. This pattern is called <strong>Post/Redirect/Get</strong>.</p>'),
            $box('warn', 'Headers already sent', '<p>The <code>header()</code> call must happen <strong>before any HTML or other output</strong> is sent — even a single space or blank line before <code>&lt;?php</code> counts as output. Keep processing files pure PHP.</p>'),
            $pre(<<<'CODE'
                <!-- thank-you.php -->
                <h1>Thank you!</h1>
                <p>Your message has been saved. We will reply soon.</p>
                <a href="contact.php">Send another message</a>
                CODE),

            $h2('4. Display saved messages'),
            $pre(<<<'CODE'
                <?php
                // messages.php
                require "db.php";

                $stmt = $pdo->query(
                    "SELECT id, name, email, message, created_at
                     FROM contacts
                     ORDER BY created_at DESC"
                );
                $contacts = $stmt->fetchAll();
                ?>
                <h1>Contact messages</h1>

                <?php foreach ($contacts as $contact): ?>
                  <article>
                    <h2><?= htmlspecialchars($contact["name"], ENT_QUOTES, "UTF-8") ?></h2>
                    <p><?= htmlspecialchars($contact["email"], ENT_QUOTES, "UTF-8") ?></p>
                    <p><?= nl2br(htmlspecialchars($contact["message"], ENT_QUOTES, "UTF-8")) ?></p>
                    <small><?= htmlspecialchars($contact["created_at"], ENT_QUOTES, "UTF-8") ?></small>
                  </article>
                <?php endforeach; ?>
                CODE),
            $p('This page uses <code>SELECT</code> to retrieve records. <code>fetchAll()</code> returns all matching rows. Each visitor-provided value is escaped before it is displayed in HTML. <code>nl2br()</code> turns line breaks in the message into <code>&lt;br&gt;</code> tags <em>after</em> escaping.'),
            $table(['Method', 'When to use it'], [
                ['<code>$pdo-&gt;query($sql)</code>', 'The SQL has <strong>no user input</strong> at all (like this fixed SELECT)'],
                ['<code>$pdo-&gt;prepare($sql)</code> + <code>execute()</code>', 'Any value comes from a user, URL or form'],
                ['<code>fetchAll()</code>', 'You want every row (lists)'],
                ['<code>fetch()</code>', 'You want one row (a single record)'],
            ]),
            $box('think', 'Protect the list', '<p>In a real application, the message list contains personal data. It must be protected so only authorised staff can view it. You will learn to do this with login and sessions in Lesson 9.</p>'),

            $h2('5. Guided practical'),
            $box('try', 'Build it together', $steps([
                'Create <code>contact.php</code>, <code>save-contact.php</code>, <code>thank-you.php</code> and <code>messages.php</code> next to <code>db.php</code>.',
                'Submit two different messages.',
                'Open phpMyAdmin → <code>student_portal</code> → <code>contacts</code> → <strong>Browse</strong> and confirm the records were saved (with ids and timestamps).',
                'Refresh <code>messages.php</code> and confirm both messages appear, newest first.',
                'Try entering <code>&lt;h1&gt;Hi&lt;/h1&gt;</code> as a message and check that it displays as text.',
                'Visit <code>save-contact.php</code> directly in the address bar. You should see “Method not allowed.”',
            ])),

            $h2('6. Common mistakes'),
            $box('warn', 'Watch out', '<ul><li><strong>“Table … doesn’t exist”</strong>: wrong database in <code>db.php</code>, or the <code>CREATE TABLE</code> was never run.</li><li><strong>“Unknown column”</strong>: a column name in the SQL does not match the table.</li><li><strong>Nothing saved, no error</strong>: check the form’s <code>action</code>, <code>method="post"</code> and <code>name</code> attributes.</li><li><strong>Forgetting <code>exit;</code> after <code>header()</code></strong>: the rest of the script keeps running.</li><li><strong>Escaping before saving</strong>: save the original text; escape it when you <em>display</em> it.</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['INSERT', 'SQL command that adds a new row'],
                ['SELECT', 'SQL command that retrieves rows'],
                ['fetchAll()', 'PDO method returning all result rows as an array'],
                ['Redirect', 'Telling the browser to load a different URL with a Location header'],
                ['HTTP 405', 'Status code meaning “method not allowed”'],
                ['Post/Redirect/Get', 'Redirect after a successful POST so refreshing does not resubmit'],
            ]),

            $h2('Independent practice'),
            $box('try', 'On your own', '<ol><li>Show the total number of messages at the top of <code>messages.php</code> using <code>count($contacts)</code>.</li><li>Display the messages in Bootstrap cards instead of plain articles.</li><li>Add a <code>subject</code> column to the table (<code>ALTER TABLE contacts ADD subject VARCHAR(150) NOT NULL DEFAULT \'\';</code>) and add it to the form, the INSERT and the list.</li><li>Instead of <code>exit("Please provide…")</code>, show the errors in a Bootstrap alert.</li></ol>'),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>Which SQL command adds a row?</li><li>Which SQL command retrieves rows?</li><li>Why do we use placeholders in the INSERT query?</li><li>Why should the message list be protected by login in a real project?</li><li>Why redirect after saving instead of printing a message directly?</li></ol>'),
            $check([
                'Save validated form data with a prepared INSERT',
                'Redirect after saving with header() and exit',
                'List rows with SELECT, fetchAll() and foreach',
                'Escape every database value before displaying it',
                'Confirm saved records in phpMyAdmin',
            ]),
            $sources($pdoDocs),
        ]),
        'assignment' => [
            'title' => 'Assignment: Working Contact Form',
            'description' => '<p>Submit a complete contact form that saves to MySQL and lists the saved messages.</p>',
            'instructions' => '<ol><li>Build <code>contact.php</code>, <code>save-contact.php</code>, <code>thank-you.php</code> and <code>messages.php</code> using your <code>db.php</code>.</li><li>Style the form and the message list with Bootstrap.</li><li>Validate on the server, INSERT with a prepared statement and redirect after saving.</li><li>Escape every value in <code>messages.php</code>.</li><li>Submit at least three messages, including one containing HTML tags.</li><li>Upload a zip of your project files plus screenshots of: <code>messages.php</code>, and the phpMyAdmin Browse tab showing the rows.</li></ol>',
            'prompt' => 'Walk through what happens, step by step, from clicking “Send message” to the message appearing on messages.php.',
            'upload' => true,
            'xp' => 80,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 8
    [
        'title' => 'Editing and Deleting Records: UPDATE and DELETE',
        'summary' => 'Complete CRUD: load one record by id, update it with a prepared UPDATE, delete it with a POST form and a prepared DELETE, and always target rows with WHERE.',
        'question_of_day' => 'How can an application manage information after it has been saved?',
        'objectives' => "Explain CRUD.\nUpdate a record using a prepared statement.\nDelete a record using a prepared statement.\nUse a record id to target one row.\nAvoid accidental bulk changes or deletions.",
        'guidance' => "0–10 min: recap Create and Read from Lesson 7; introduce the full CRUD table.\n10–25 min: SQL practice in phpMyAdmin — SELECT first, then UPDATE/DELETE with WHERE id = 2. Use sample data only.\n25–55 min: edit-contact.php (load by id) and update-contact.php.\n55–75 min: delete form (POST + confirm) and delete-contact.php.\n75–85 min: add Edit/Delete buttons to messages.php.\n85–110 min: independent practice and testing — confirm only the selected record changes.\n110–120 min: knowledge check.\nSafety: demonstrate (on a copy table) what UPDATE without WHERE does, then restore it. Never on real data.",
        'difficulty' => 'beginner',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 8 · Week 2', 'Editing and Deleting Records: UPDATE and DELETE', 'Finish CRUD — and learn the one word that protects your whole table: WHERE.'),
            $box('key', 'Learning objectives', '<ul><li>Explain <strong>CRUD</strong>.</li><li>Update a record using a prepared statement.</li><li>Delete a record using a prepared statement.</li><li>Use a record <strong>id</strong> to target one row.</li><li>Avoid accidental bulk changes or deletions.</li></ul>'),
            $plan([
                ['0:00 – 0:25', 'CRUD and SQL practice in phpMyAdmin'],
                ['0:25 – 0:55', 'Edit form and UPDATE'],
                ['0:55 – 1:25', 'Delete form and DELETE; Edit/Delete buttons'],
                ['1:25 – 2:00', 'Testing, independent practice and knowledge check'],
            ]),

            $h2('1. CRUD explained'),
            $p('<strong>CRUD</strong> stands for <strong>Create, Read, Update and Delete</strong>. These are the basic operations used to manage records in almost every database-driven application — from a school register to a social network.'),
            $table(['Letter', 'Operation', 'SQL', 'In our contact app', 'Lesson'], [
                ['<strong>C</strong>', 'Create', '<code>INSERT</code>', '<code>save-contact.php</code>', '7'],
                ['<strong>R</strong>', 'Read', '<code>SELECT</code>', '<code>messages.php</code>, <code>edit-contact.php</code>', '7–8'],
                ['<strong>U</strong>', 'Update', '<code>UPDATE</code>', '<code>update-contact.php</code>', '8'],
                ['<strong>D</strong>', 'Delete', '<code>DELETE</code>', '<code>delete-contact.php</code>', '8'],
            ]),
            $flow([
                ['messages.php', 'list with Edit / Delete', '#2563eb'],
                ['edit-contact.php?id=2', 'SELECT one row, fill form', '#0ea5e9'],
                ['update-contact.php', 'POST id + new values → UPDATE', '#7c3aed'],
                ['contacts', 'only row 2 changes', '#059669'],
            ]),

            $h2('2. SQL practice in phpMyAdmin'),
            $box('key', 'Safety habit', '<p>Before running <code>UPDATE</code> or <code>DELETE</code>, first run a <code>SELECT</code> with the <strong>same WHERE condition</strong> to confirm which row will be affected. Never practise deletion on important data.</p>'),
            $pre(<<<'CODE'
                -- 1. Check first: which row will be affected?
                SELECT * FROM contacts WHERE id = 2;

                -- 2. Change a record with id 2
                UPDATE contacts
                SET name = 'Amina Kato'
                WHERE id = 2;

                -- 3. Delete only the record with id 2
                DELETE FROM contacts
                WHERE id = 2;
                CODE),
            $table(['Statement', 'With <code>WHERE id = 2</code>', 'Without WHERE'], [
                ['<code>UPDATE contacts SET name = \'Amina Kato\'</code>', 'Changes <strong>one</strong> row', 'Renames <strong>every</strong> contact to Amina Kato'],
                ['<code>DELETE FROM contacts</code>', 'Removes <strong>one</strong> row', 'Empties the <strong>whole table</strong>'],
            ]),
            $box('warn', 'There is no undo', '<p>Databases do not have a recycle bin. A missing <code>WHERE</code> clause can change or delete every row instantly. Export a backup from phpMyAdmin before experimenting.</p>'),

            $h2('3. Load a record into an edit form'),
            $p('The edit page receives the id in the URL (<code>edit-contact.php?id=2</code>), loads that one row and pre-fills the form. The id travels back in a <strong>hidden input</strong>.'),
            $pre(<<<'CODE'
                <?php
                // edit-contact.php
                require "db.php";

                $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
                if (!$id) {
                    exit("A valid record ID is required.");
                }

                $stmt = $pdo->prepare("SELECT id, name, email FROM contacts WHERE id = :id");
                $stmt->execute(["id" => $id]);
                $contact = $stmt->fetch();

                if (!$contact) {
                    http_response_code(404);
                    exit("Contact not found.");
                }
                ?>
                <form action="update-contact.php" method="post">
                  <input type="hidden" name="id" value="<?= (int) $contact["id"] ?>">

                  <label for="name">Name</label>
                  <input id="name" name="name" type="text" required
                         value="<?= htmlspecialchars($contact["name"], ENT_QUOTES, "UTF-8") ?>">

                  <label for="email">Email</label>
                  <input id="email" name="email" type="email" required
                         value="<?= htmlspecialchars($contact["email"], ENT_QUOTES, "UTF-8") ?>">

                  <button type="submit">Save changes</button>
                </form>
                CODE),
            $p('<code>filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT)</code> reads <code>$_GET["id"]</code> and returns a whole number, or <code>false</code>/<code>null</code> if it is missing or not a valid integer. That stops values like <code>2abc</code> reaching the query.'),

            $h2('4. Update a record'),
            $pre(<<<'CODE'
                <?php
                // update-contact.php
                require "db.php";

                $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
                $name = trim($_POST["name"] ?? "");
                $email = trim($_POST["email"] ?? "");

                if (!$id || $name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    exit("Please provide valid information.");
                }

                $stmt = $pdo->prepare(
                    "UPDATE contacts SET name = :name, email = :email WHERE id = :id"
                );
                $stmt->execute([
                    "name" => $name,
                    "email" => $email,
                    "id" => $id
                ]);

                echo "Record updated.";
                ?>
                CODE),
            $p('The <code>WHERE id = :id</code> part is essential. It tells the database <strong>which record</strong> to update. Without a <code>WHERE</code> condition, an <code>UPDATE</code> statement can change every row in the table.'),
            $box('tip', 'How many rows changed?', '<p><code>$stmt-&gt;rowCount()</code> returns the number of rows affected. After an update or delete by id it should be <code>1</code> (or <code>0</code> if nothing matched or nothing changed).</p>'),

            $h2('5. Delete a record'),
            $p('Deletion uses a small <strong>POST form</strong> with a confirmation, never a plain link.'),
            $pre(<<<'CODE'
                <!-- inside the foreach loop on messages.php -->
                <a href="edit-contact.php?id=<?= (int) $contact["id"] ?>">Edit</a>

                <form action="delete-contact.php" method="post"
                      onsubmit="return confirm('Delete this message?');">
                  <input type="hidden" name="id" value="<?= (int) $contact["id"] ?>">
                  <button type="submit">Delete</button>
                </form>
                CODE),
            $pre(<<<'CODE'
                <?php
                // delete-contact.php
                require "db.php";

                $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
                if (!$id) {
                    exit("A valid record ID is required.");
                }

                $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = :id");
                $stmt->execute(["id" => $id]);

                echo "Delete request processed.";
                ?>
                CODE),
            $table(['Rule for deleting', 'Why'], [
                ['Use a <strong>POST</strong> form, not a GET link', 'Links can be clicked by accident, pre-loaded by browsers or shared; GET should never change data'],
                ['Ask for <strong>confirmation</strong>', 'Stops accidental clicks'],
                ['Require the user to be <strong>authorised</strong>', 'Only staff/admins should delete (Lesson 9)'],
                ['Validate the id as an <strong>integer</strong>', 'Stops crafted values'],
                ['Consider <strong>CSRF protection</strong> in production', 'Stops other websites tricking a logged-in user into submitting the form'],
            ]),

            $h2('6. Guided practical'),
            $box('try', 'Complete CRUD', $steps([
                'Add <strong>Edit</strong> and <strong>Delete</strong> controls to each message on <code>messages.php</code>.',
                'Create <code>edit-contact.php</code> and <code>update-contact.php</code>. Change one contact’s name and check phpMyAdmin.',
                'Create <code>delete-contact.php</code>. Delete one <strong>test</strong> record.',
                'Confirm that only the selected record changed — the others are untouched.',
                'Try <code>edit-contact.php?id=abc</code> and <code>edit-contact.php?id=9999</code>. Do you get friendly messages?',
                'Bonus: redirect back to <code>messages.php</code> after updating or deleting instead of echoing a message.',
            ])),

            $h2('7. Common mistakes'),
            $box('warn', 'Watch out', '<ul><li><strong>Missing WHERE</strong> — every row changes. Always check before you run.</li><li><strong>Forgetting the hidden id input</strong> — <code>update-contact.php</code> receives no id.</li><li><strong>Not escaping <code>value="…"</code></strong> — a quote in a name breaks the form; use <code>ENT_QUOTES</code>.</li><li><strong>Deleting with a GET link</strong> such as <code>delete.php?id=3</code>.</li><li><strong>Mixing up <code>INPUT_GET</code> and <code>INPUT_POST</code></strong> — the edit page reads the URL; the update page reads the form.</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['CRUD', 'Create, Read, Update, Delete — the four basic data operations'],
                ['UPDATE', 'SQL command that changes existing rows'],
                ['DELETE', 'SQL command that removes rows'],
                ['WHERE', 'A clause that limits which rows a statement affects'],
                ['Hidden input', 'A form field the user does not see, used to send values like an id'],
                ['filter_input()', 'Reads and validates a GET/POST value in one step'],
                ['CSRF', 'Cross-site request forgery — tricking a logged-in user’s browser into submitting a request'],
            ]),

            $h2('Independent practice'),
            $box('try', 'On your own', '<ol><li>Add an edit form that loads one contact record by its id.</li><li>Allow the user to change the name, email <strong>and message</strong>.</li><li>Add a delete form that sends the record id using POST.</li><li>Test with sample records and confirm only the selected record changes.</li><li>Show a Bootstrap success alert on <code>messages.php</code> after an edit or delete (hint: redirect to <code>messages.php?status=updated</code>).</li></ol>'),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What does CRUD stand for?</li><li>What does <code>WHERE</code> do?</li><li>What might happen if <code>DELETE</code> has no <code>WHERE</code> condition?</li><li>Why should delete operations use POST and authorisation?</li></ol>'),
            $check([
                'Name the SQL command for each CRUD letter',
                'Load one record by id and pre-fill an edit form',
                'Update and delete with prepared statements and WHERE id = :id',
                'Delete only through a confirmed POST form',
                'Run a SELECT with the same WHERE before changing data',
            ]),
            $sources($pdoDocs + ['PHP: filter_input' => 'https://www.php.net/manual/en/function.filter-input.php']),
        ]),
        'assignment' => [
            'title' => 'Assignment: Full CRUD Contact Manager',
            'description' => '<p>Extend your contact form into a complete Create, Read, Update and Delete manager.</p>',
            'instructions' => '<ol><li>Start from your Lesson 7 project.</li><li>Add Edit and Delete controls to every message on <code>messages.php</code>.</li><li>Build <code>edit-contact.php</code> (loads by id), <code>update-contact.php</code> and <code>delete-contact.php</code>, all with prepared statements and <code>WHERE id = :id</code>.</li><li>Delete must use a POST form with a confirmation.</li><li>Test: edit one record, delete one test record, and try an invalid id.</li><li>Upload a zip of the project plus before-and-after screenshots from phpMyAdmin.</li></ol>',
            'prompt' => 'Why is the WHERE clause so important in your UPDATE and DELETE statements? Describe what would happen without it.',
            'upload' => true,
            'xp' => 90,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 9
    [
        'title' => 'User Registration, Login and Sessions',
        'summary' => 'Build a basic authentication flow: register users with password_hash(), log in with password_verify(), remember them with sessions, protect a page and log out.',
        'question_of_day' => 'How can a website recognise a signed-in user?',
        'objectives' => "Explain authentication and sessions.\nRegister a user using password_hash().\nVerify a password using password_verify().\nUse sessions to remember a signed-in user.\nProtect a page and provide a logout action.",
        'guidance' => "0–15 min: authentication vs authorisation with a school example (gate guard checks your ID = authentication; only teachers enter the staff room = authorisation).\n15–30 min: users table with UNIQUE email; why we hash passwords (show a hash in phpMyAdmin).\n30–50 min: register.html + register.php.\n50–75 min: login.php — password_verify, session_regenerate_id, \$_SESSION.\n75–90 min: dashboard.php (protected) and logout.php; test the whole flow.\n90–110 min: independent practice — protect messages.php from Lesson 7.\n110–120 min: knowledge check.\nRules for class: never use real personal passwords; this is a learning example, not production authentication.",
        'difficulty' => 'intermediate',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 9 · Week 2', 'User Registration, Login and Sessions', 'Let people create accounts, sign in, and see pages only they should see.'),
            $box('key', 'Learning objectives', '<ul><li>Explain <strong>authentication</strong> and <strong>sessions</strong>.</li><li>Register a user using <code>password_hash()</code>.</li><li>Verify a password using <code>password_verify()</code>.</li><li>Use sessions to remember a signed-in user.</li><li>Protect a page and provide a logout action.</li></ul>'),
            $plan([
                ['0:00 – 0:30', 'Authentication, authorisation and the users table'],
                ['0:30 – 0:50', 'Registration with password_hash()'],
                ['0:50 – 1:15', 'Login with password_verify() and sessions'],
                ['1:15 – 1:30', 'Protected dashboard and logout'],
                ['1:30 – 2:00', 'Protect messages.php; knowledge check'],
            ]),

            $h2('1. Authentication basics'),
            $p('<strong>Authentication</strong> is the process of checking <strong>who a user is</strong>, usually by verifying an email and password. A <strong>session</strong> lets the server remember that a visitor has successfully signed in across multiple page requests.'),
            $table(['', 'Authentication', 'Authorisation'], [
                ['<strong>Question</strong>', '<em>Who are you?</em>', '<em>What are you allowed to do?</em>'],
                ['<strong>School example</strong>', 'The gate guard checks your student ID', 'Only teachers may enter the staff room'],
                ['<strong>Web example</strong>', 'Email + password checked at login', 'Only admins can delete messages'],
                ['<strong>Happens</strong>', 'First', 'After authentication, on every protected action'],
            ]),
            $h3('The authentication flow'),
            $flow([
                ['register.php', 'hash password, INSERT user', '#2563eb'],
                ['login.php', 'SELECT by email, password_verify', '#7c3aed'],
                ['$_SESSION', 'user_id stored on server', '#059669'],
                ['dashboard.php', 'checks session, shows page', '#0ea5e9'],
                ['logout.php', 'destroy session', '#f97316'],
            ]),

            $h2('2. Create a users table'),
            $pre(<<<'CODE'
                CREATE TABLE users (
                    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(150) NOT NULL UNIQUE,
                    password_hash VARCHAR(255) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                );
                CODE),
            $p('The <code>email</code> column is <code>UNIQUE</code>, so the database will not allow two users with the same email. The <code>password_hash</code> column stores a <strong>one-way password hash</strong>, not the original password. <code>VARCHAR(255)</code> leaves room for future, longer hashing algorithms.'),

            $h2('3. Why hash passwords?'),
            $table(['How the password is stored', 'What an attacker who steals the table sees', 'Safe?'], [
                ['Plain text: <code>amina2026</code>', 'Every password, ready to use on other sites', '<strong>No — never</strong>'],
                ['Home-made “encryption”', 'Something that can often be reversed', '<strong>No</strong> — never invent your own'],
                ['<code>password_hash()</code>: <code>$2y$10$Qm…</code>', 'A one-way hash that is slow and salted, so it is very hard to reverse', '<strong>Yes</strong>'],
            ]),
            $p('<code>password_hash()</code> creates a secure password hash using a suitable algorithm (currently bcrypt) and adds a random <strong>salt</strong>, so two users with the same password get different hashes. <code>password_verify()</code> later checks a typed password against the stored hash.'),

            $h2('4. Register a user'),
            $pre(<<<'CODE'
                <!-- register.html -->
                <form action="register.php" method="post">
                  <label for="name">Name</label>
                  <input id="name" name="name" type="text" required>

                  <label for="email">Email</label>
                  <input id="email" name="email" type="email" required>

                  <label for="password">Password (at least 8 characters)</label>
                  <input id="password" name="password" type="password" minlength="8" required>

                  <button type="submit">Create account</button>
                </form>
                CODE),
            $pre(<<<'CODE'
                <?php
                // register.php
                require "db.php";

                $name = trim($_POST["name"] ?? "");
                $email = trim($_POST["email"] ?? "");
                $password = $_POST["password"] ?? "";

                if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
                    || strlen($password) < 8) {
                    exit("Enter a name, valid email and password of at least 8 characters.");
                }

                $hash = password_hash($password, PASSWORD_DEFAULT);

                try {
                    $stmt = $pdo->prepare(
                        "INSERT INTO users (name, email, password_hash)
                         VALUES (:name, :email, :password_hash)"
                    );
                    $stmt->execute([
                        "name" => $name,
                        "email" => $email,
                        "password_hash" => $hash
                    ]);
                    echo "Registration successful. You can now log in.";
                } catch (PDOException $e) {
                    // In a real project, inspect the error privately and handle duplicate email.
                    echo "We could not complete registration. Check the details or try another email.";
                }
                ?>
                CODE),
            $box('tip', 'Notice', '<ul><li>The password is <strong>not trimmed</strong> — spaces can be part of a password.</li><li>The <code>try</code>/<code>catch</code> handles a duplicate email: the <code>UNIQUE</code> constraint makes the INSERT fail.</li><li>Open phpMyAdmin after registering: the <code>password_hash</code> column starts with <code>$2y$</code>. The real password is nowhere in the database.</li></ul>'),

            $h2('5. Log in and create a session'),
            $pre(<<<'CODE'
                <?php
                // login.php
                session_start();
                require "db.php";

                $email = trim($_POST["email"] ?? "");
                $password = $_POST["password"] ?? "";

                $stmt = $pdo->prepare(
                    "SELECT id, name, password_hash FROM users WHERE email = :email"
                );
                $stmt->execute(["email" => $email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user["password_hash"])) {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["user_name"] = $user["name"];
                    header("Location: dashboard.php");
                    exit;
                }

                echo "Email or password is incorrect.";
                ?>
                CODE),
            $table(['Code', 'What it does'], [
                ['<code>session_start()</code>', 'Starts or resumes a session. Must be called <strong>before any output</strong>.'],
                ['<code>password_verify($password, $hash)</code>', 'Returns <code>true</code> if the typed password matches the stored hash'],
                ['<code>session_regenerate_id(true)</code>', 'Replaces the session ID after login, protecting against <em>session fixation</em>'],
                ['<code>$_SESSION["user_id"] = …</code>', 'Remembers who is signed in. Store the id and display name — <strong>never the password</strong>.'],
                ['“Email or password is incorrect.”', 'One vague message for both cases, so attackers cannot discover which emails are registered'],
            ]),
            $h3('How a session works'),
            $flow([
                ['Browser', 'keeps a cookie: PHPSESSID=abc123', '#2563eb'],
                ['Every request', 'sends the cookie back', '#0ea5e9'],
                ['PHP session_start()', 'finds session abc123', '#7c3aed'],
                ['Server-side data', 'user_id = 7, user_name = Amina', '#059669'],
            ]),
            $p('The browser only holds a random <strong>session ID</strong>. The actual data (<code>user_id</code>, <code>user_name</code>) stays on the <strong>server</strong>.'),

            $h2('6. Protect a page'),
            $pre(<<<'CODE'
                <?php
                // dashboard.php
                session_start();

                if (!isset($_SESSION["user_id"])) {
                    header("Location: login.html");
                    exit;
                }
                ?>
                <h1>Welcome, <?= htmlspecialchars($_SESSION["user_name"], ENT_QUOTES, "UTF-8") ?></h1>
                <p>You are signed in.</p>
                <a href="logout.php">Log out</a>
                CODE),
            $p('Put the same four-line check at the top of any page that must be private — for example <code>messages.php</code> from Lesson 7.'),

            $h2('7. Log out'),
            $pre(<<<'CODE'
                <?php
                // logout.php
                session_start();
                $_SESSION = [];
                session_destroy();
                header("Location: login.html");
                exit;
                ?>
                CODE),

            $h2('8. Guided practical'),
            $box('try', 'Build the full flow', $steps([
                'Run the <code>CREATE TABLE users</code> statement in <code>student_portal</code>.',
                'Create <code>register.html</code>, <code>register.php</code>, <code>login.html</code>, <code>login.php</code>, <code>dashboard.php</code> and <code>logout.php</code>. (<code>login.html</code> is a form with <code>email</code> and <code>password</code> fields posting to <code>login.php</code>.)',
                'Register a test account (use a made-up password like <code>practice123</code>). Look at the hash in phpMyAdmin.',
                'Register again with the same email. What happens?',
                'Log in with the wrong password, then the right one.',
                'Open <code>dashboard.php</code> in a private window (not logged in). You should be redirected to the login page.',
                'Log out, then press the browser Back button and refresh. Are you still let in?',
            ])),

            $h2('9. Scope and safety'),
            $box('warn', 'This is a learning example', '<p>This is an introductory example, <strong>not a complete production authentication system</strong>. Real deployments also need HTTPS, secure cookie settings, CSRF protection, rate limiting (to stop password guessing), careful error handling, password reset procedures and proper authorisation checks. Never use real personal passwords during class demonstrations.</p>'),
            $box('warn', 'Common mistakes', '<ul><li><strong>“Headers already sent”</strong> — <code>session_start()</code> or <code>header()</code> after HTML or whitespace.</li><li><strong>Comparing passwords with <code>===</code></strong> against the hash — always use <code>password_verify()</code>.</li><li><strong>Forgetting <code>session_start()</code></strong> on a protected page — <code>$_SESSION</code> will be empty.</li><li><strong>Storing the password in the session</strong> — store only the id and name.</li><li><strong><code>password_hash</code> column too short</strong> — use <code>VARCHAR(255)</code>.</li></ul>'),

            $h2('Vocabulary'),
            $table(['Term', 'Meaning'], [
                ['Authentication', 'Checking who a user is'],
                ['Authorisation', 'Deciding what an authenticated user is allowed to do'],
                ['Hash', 'A one-way scrambled value; you cannot turn it back into the password'],
                ['Salt', 'Random data added before hashing so identical passwords give different hashes'],
                ['Session', 'Server-side information used to remember a visitor across requests'],
                ['Session ID', 'The random identifier stored in the browser cookie that links to the session'],
                ['UNIQUE', 'A database rule that no two rows may have the same value in that column'],
            ]),

            $h2('Independent practice'),
            $box('try', 'On your own', '<ol><li>Protect <code>messages.php</code>, <code>edit-contact.php</code> and <code>delete-contact.php</code> so only signed-in users can open them.</li><li>Show “Signed in as …” and a Log out link in a Bootstrap navbar on protected pages.</li><li>On registration, show a friendly “That email is already registered” message for duplicates.</li><li>Bonus: create a shared <code>auth.php</code> containing the session check and <code>require</code> it on every protected page.</li></ol>'),

            $h2('Knowledge check'),
            $box('think', 'Answer in your notebook', '<ol><li>What is authentication?</li><li>Why should passwords be hashed?</li><li>What does <code>password_verify()</code> do?</li><li>What information can a session remember?</li><li>What is the difference between authentication and authorisation?</li></ol>'),
            $check([
                'Create a users table with a UNIQUE email and a password_hash column',
                'Register users with password_hash()',
                'Log in with password_verify() and store the user id in $_SESSION',
                'Protect pages with a session check and redirect',
                'Log out by clearing and destroying the session',
            ]),
            $sources(['PHP: password_hash' => 'https://www.php.net/manual/en/function.password-hash.php', 'PHP: Sessions' => 'https://www.php.net/manual/en/book.session.php', 'OWASP Authentication Cheat Sheet' => 'https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html']),
        ]),
        'assignment' => [
            'title' => 'Assignment: Login-Protected Admin Area',
            'description' => '<p>Add registration, login and logout to your contact manager, and protect the admin pages.</p>',
            'instructions' => '<ol><li>Create the <code>users</code> table with a <code>UNIQUE</code> email and a <code>password_hash</code> column.</li><li>Build registration with <code>password_hash()</code> and login with <code>password_verify()</code>.</li><li>Use sessions: regenerate the id on login and store only the user id and name.</li><li>Protect <code>messages.php</code> and the edit/delete pages; add a logout link.</li><li>Use test accounts only — no real passwords.</li><li>Upload a zip of the project plus screenshots of: the users table showing a hash, the dashboard after login, and the redirect when not logged in.</li></ol>',
            'prompt' => 'Explain the difference between authentication and authorisation, and point to where each happens in your project.',
            'upload' => true,
            'xp' => 100,
        ],
    ],

    // ─────────────────────────────────────────────────────────────── Lesson 10
    [
        'title' => 'Final Project, Testing and Publishing',
        'summary' => 'Plan, build and test a small database-driven website with Bootstrap, PHP and MySQL, learn how to publish it on PHP hosting, present it, and take the final exam.',
        'question_of_day' => 'Can you build, test and explain a complete small web application?',
        'objectives' => "Plan a small database-driven website.\nConnect a Bootstrap frontend to PHP and MySQL.\nDemonstrate at least two CRUD operations.\nTest expected and unexpected inputs.\nExplain basic security and deployment considerations.",
        'guidance' => "This lesson can stretch across the final sessions of the course.\n0–15 min: present the four project options and the minimum requirements; learners choose and write a one-paragraph plan.\n15–30 min: plan the table(s) and pages on paper; instructor approves each plan.\n30–80 min: build time — reuse db.php, the contact form, CRUD and login code from earlier lessons.\n80–95 min: testing checklist in pairs (each learner tests a partner's project and records results).\n95–105 min: publishing walkthrough (demonstrate; only publish non-sensitive sample data).\n105–120 min: presentations using the presentation questions; mark with the rubric.\nFinal exam: 25 random questions from the course bank, 60 minutes, 2 attempts, 70% to pass.",
        'difficulty' => 'intermediate',
        'minutes' => 120,
        'content' => implode('', [
            $hero('Lesson 10 · Week 2', 'Final Project, Testing and Publishing', 'Bring it all together: build, test, publish and present a real database-driven website.'),
            $box('key', 'Learning objectives', '<ul><li>Plan a small database-driven website.</li><li>Connect a Bootstrap frontend to PHP and MySQL.</li><li>Demonstrate at least two CRUD operations.</li><li>Test expected and unexpected inputs.</li><li>Explain basic security and deployment considerations.</li></ul>'),
            $plan([
                ['0:00 – 0:30', 'Choose a project; plan tables and pages'],
                ['0:30 – 1:20', 'Build: reuse your code from Lessons 4–9'],
                ['1:20 – 1:35', 'Peer testing with the checklist'],
                ['1:35 – 1:45', 'Publishing a PHP project'],
                ['1:45 – 2:00', 'Presentations, then the final exam'],
            ]),

            $h2('1. Final project brief'),
            $p('Build a small web application using the HTML, CSS and Bootstrap skills you already have, <strong>PHP</strong> for server-side processing and <strong>MySQL/MariaDB</strong> for data storage. Choose one project idea or agree on another with your instructor.'),
            $table(['Project option', 'Minimum functionality', 'Suggested table(s)'], [
                ['<strong>Student Registration System</strong>', 'Register students, list registrations, edit a record and delete a test record', '<code>students</code> (id, name, email, class, created_at)'],
                ['<strong>Restaurant Ordering Website</strong>', 'Display menu items, collect an order and list submitted orders for an authorised administrator', '<code>menu_items</code>, <code>orders</code>, <code>users</code>'],
                ['<strong>School Club Membership System</strong>', 'Collect member details, save them, display the membership list and update a member’s contact details', '<code>members</code> (id, name, phone, email, club, joined_at)'],
                ['<strong>Dynamic Portfolio with Contact Management</strong>', 'Display project information and save visitor messages to a database', '<code>projects</code>, <code>contacts</code>'],
            ]),

            $h2('2. Minimum project requirements'),
            $check([
                'At least three pages or views, styled using Bootstrap',
                'At least one HTML form processed by PHP',
                'At least one database with at least one meaningful table',
                'PDO and prepared statements for all database values',
                'Save information using INSERT and display it using SELECT',
                'UPDATE or DELETE for at least one record type',
                'Server-side validation of submitted data',
                'User-supplied text escaped before it is displayed in HTML',
                'If login is included: hashed passwords and sessions',
                'A short explanation of how the project works',
            ]),

            $h2('3. How the pieces fit together'),
            $flow([
                ['Bootstrap pages', 'index · form · list', '#2563eb'],
                ['PHP processing', 'validate · escape · redirect', '#7c3aed'],
                ['db.php + PDO', 'prepared statements', '#0ea5e9'],
                ['MySQL tables', 'INSERT · SELECT · UPDATE · DELETE', '#059669'],
            ]),
            $h3('Suggested folder structure'),
            $pre(<<<'CODE'
                htdocs/club-portal/
                ├── db.php              ← PDO connection (keep credentials out of public repos)
                ├── auth.php            ← session check for protected pages (optional)
                ├── index.php           ← home page (Bootstrap)
                ├── join.php            ← the form
                ├── save-member.php     ← validate + INSERT + redirect
                ├── members.php         ← SELECT list (protected)
                ├── edit-member.php     ← load one row by id
                ├── update-member.php   ← UPDATE ... WHERE id = :id
                ├── delete-member.php   ← DELETE ... WHERE id = :id (POST only)
                ├── login.php / logout.php
                └── database.sql        ← exported structure + sample data
                CODE),
            $h3('Build order'),
            $steps([
                '<strong>Plan</strong>: write what the site helps people do, list the pages, and sketch the table columns and data types.',
                '<strong>Database</strong>: create the database and table(s) in phpMyAdmin; insert two sample rows by SQL.',
                '<strong>Connect</strong>: copy and adjust <code>db.php</code>; check it with <code>test-connection.php</code>.',
                '<strong>Create + Read</strong>: build the form, the save script and the list page.',
                '<strong>Update / Delete</strong>: add edit and delete for at least one record type.',
                '<strong>Protect</strong> (optional): add login and protect the admin pages.',
                '<strong>Test</strong>: work through the testing checklist below and fix what fails.',
                '<strong>Document</strong>: write a short README explaining how it works and how to set it up.',
            ]),

            $h2('4. Testing checklist'),
            $p('Test like a visitor who makes mistakes — and like someone trying to break your site. Record the result of every check.'),
            $table(['#', 'Check', 'How to test', 'Pass?'], [
                ['1', 'Home page loads without PHP errors', 'Open every page through localhost', '☐'],
                ['2', 'Form rejects missing required information', 'Remove <code>required</code> with DevTools and submit blank', '☐'],
                ['3', 'Form rejects an invalid email', 'Submit <code>amina@</code>', '☐'],
                ['4', 'Valid information appears in the database', 'Submit, then Browse in phpMyAdmin', '☐'],
                ['5', 'Saved records are retrieved and displayed', 'Open the list page', '☐'],
                ['6', 'Edit and delete affect only the selected record', 'Change record 2; check records 1 and 3', '☐'],
                ['7', 'User-entered values are escaped', 'Submit <code>&lt;script&gt;alert(1)&lt;/script&gt;</code> as a name', '☐'],
                ['8', 'Credentials kept out of public pages and repositories', 'Search your files and repo for the password', '☐'],
                ['9', 'Helpful message when something goes wrong', 'Stop MySQL and reload a page', '☐'],
                ['10', 'Tested with more than one sample record', 'Add at least three rows', '☐'],
            ]),

            $h2('5. Publishing a PHP project'),
            $p('A PHP application needs a host that can <strong>run PHP</strong> and provide a <strong>compatible database</strong>. Static-only services such as GitHub Pages cannot execute PHP — they would show your PHP files as plain text or offer them as downloads.'),
            $table(['Hosting type', 'Runs PHP?', 'Database?', 'Good for'], [
                ['GitHub Pages / static hosting', 'No', 'No', 'HTML, CSS and Bootstrap sites only'],
                ['Free shared PHP hosting', 'Yes', 'Usually, with limits', 'Classroom demonstrations'],
                ['Paid shared hosting', 'Yes', 'Yes', 'Small real sites'],
                ['VPS / cloud server', 'Yes (you install it)', 'Yes (you install it)', 'Larger projects; needs server skills'],
            ]),
            $steps([
                'Create an account with a hosting provider that explicitly supports PHP and MySQL-compatible databases.',
                'Create a database and database user in the hosting control panel.',
                'Export the local database structure and sample data from phpMyAdmin (<strong>Export → SQL</strong>), then import it into the hosted database if the provider allows it.',
                'Upload the project files to the provider’s documented web root (often <code>public_html</code>). Do not upload local XAMPP configuration or database files.',
                'Update the connection settings to use the host’s database hostname, database name, username and password.',
                'Test the deployed site using non-sensitive sample data. Do not publish student personal information or real passwords.',
            ]),
            $pre(<<<'CODE'
                <?php
                // db.php on the live host — values come from the hosting control panel
                $host = "localhost";             // or the host name your provider gives you
                $dbname = "u123456_clubportal";
                $username = "u123456_clubuser";
                $password = "a-strong-password-from-the-panel";
                // ...same PDO code as Lesson 6
                CODE),
            $box('warn', 'Deployment caution', '<p>Free hosting is for practice and demonstrations, not a promise of permanent availability or suitable security for real customer data. Free plans can change their limits, suspend inactive accounts or restrict database access. Check the provider’s terms, PHP version, database limits, backups, SSL (HTTPS) and acceptable-use rules before choosing it.</p>'),

            $h2('6. Presentation questions'),
            $box('think', 'Be ready to answer', '<ol><li>What does your website help people do?</li><li>Which page sends information to PHP?</li><li>Which database table stores the information?</li><li>Show one INSERT or SELECT operation in your code.</li><li>How did you validate the information?</li><li>What did you find difficult, and how did you solve it?</li></ol>'),

            $h2('7. Marking rubric'),
            $table(['Criterion', 'Marks', 'What is assessed'], [
                ['Frontend and usability', '20', 'Pages are organised, readable and consistently styled; forms are understandable'],
                ['PHP processing', '20', 'PHP receives and validates form data and responds appropriately'],
                ['Database design and SQL', '20', 'Tables are sensible; data is inserted and retrieved correctly'],
                ['CRUD functionality', '15', 'At least one record type can be created, read, and updated or deleted'],
                ['Safety and testing', '15', 'Prepared statements, output escaping, validation and meaningful tests are demonstrated'],
                ['Explanation and presentation', '10', 'Learner can explain the request flow and demonstrate the project'],
                ['<strong>Total</strong>', '<strong>100</strong>', ''],
            ]),

            $h2('8. Quick PHP and SQL reference'),
            $table(['Purpose', 'Example'], [
                ['PHP output', '<code>echo "Hello";</code>'],
                ['Variable', '<code>$name = "Amina";</code>'],
                ['Condition', '<code>if ($score &gt;= 50) { echo "Pass"; } else { echo "Try again"; }</code>'],
                ['Loop', '<code>foreach ($items as $item) { echo htmlspecialchars($item); }</code>'],
                ['Read POST', '<code>$name = trim($_POST["name"] ?? "");</code>'],
                ['Validate email', '<code>filter_var($email, FILTER_VALIDATE_EMAIL)</code>'],
                ['Escape HTML', '<code>htmlspecialchars($value, ENT_QUOTES, "UTF-8")</code>'],
                ['Connect with PDO', '<code>$pdo = new PDO($dsn, $username, $password);</code>'],
                ['Prepare query', '<code>$stmt = $pdo-&gt;prepare("SELECT * FROM users WHERE id = :id");</code>'],
                ['Execute query', '<code>$stmt-&gt;execute(["id" =&gt; $id]);</code>'],
                ['Create row', '<code>INSERT INTO table_name (column_name) VALUES (\'value\');</code>'],
                ['Read rows', '<code>SELECT * FROM table_name;</code>'],
                ['Update row', '<code>UPDATE table_name SET column_name = \'value\' WHERE id = 1;</code>'],
                ['Delete row', '<code>DELETE FROM table_name WHERE id = 1;</code>'],
                ['Hash password', '<code>$hash = password_hash($password, PASSWORD_DEFAULT);</code>'],
                ['Verify password', '<code>password_verify($password, $hash);</code>'],
                ['Start session', '<code>session_start();</code>'],
            ]),

            $h2('9. Common errors and first checks'),
            $table(['Problem', 'What to check'], [
                ['404 Not Found', 'Check the folder and file name; confirm the URL matches the project folder under htdocs'],
                ['PHP code appears as text', 'Open through localhost; check Apache is running and PHP is configured'],
                ['Apache will not start', 'A different service may be using a required port. Read the XAMPP log and ask the instructor'],
                ['Database connection failed', 'Check database service, host, database name, username, password and port'],
                ['Unknown database', 'Create the database or correct the spelling in the connection settings'],
                ['Table does not exist', 'Check the selected database and run the CREATE TABLE statement'],
                ['Undefined array key', 'Check the form field has the expected name and the correct request method was used'],
                ['Headers already sent', 'Call <code>header()</code> or <code>session_start()</code> before any HTML, whitespace or echo output'],
                ['Duplicate email', 'The UNIQUE constraint is working; show a friendly message and ask for another email'],
            ]),

            $h2('10. Final exam'),
            $box('warn', 'About the exam', '<ul><li>The final exam is attached to this lesson.</li><li>Each attempt draws <strong>25 questions at random</strong> from the whole course question bank, so every learner gets a different paper.</li><li>You have <strong>60 minutes</strong> and <strong>2 attempts</strong>. The pass mark is <strong>70%</strong>.</li></ul>'),
            $box('tip', 'Revision questions', '<ol><li>What is the difference between frontend and backend development?</li><li>Why does PHP need a web server to run?</li><li>What is the role of Apache in a local XAMPP environment?</li><li>What is the difference between a database and a table?</li><li>What does a primary key do?</li><li>What does the name attribute do in an HTML form?</li><li>What is the difference between GET and POST?</li><li>Why is server-side validation important?</li><li>What is PDO?</li><li>What is SQL injection, and how do prepared statements help?</li><li>What do INSERT and SELECT do?</li><li>What does CRUD stand for?</li><li>Why should UPDATE and DELETE statements normally include a WHERE clause?</li><li>Why should passwords be hashed rather than stored as plain text?</li><li>What is a session used for?</li><li>What is the difference between authentication and authorisation?</li><li>Why can a static hosting service not run a PHP application?</li><li>What should you test before publishing a website?</li></ol>'),
            $check([
                'Choose a project and plan its tables and pages',
                'Build at least three Bootstrap pages connected to PHP and MySQL',
                'Demonstrate INSERT, SELECT and UPDATE or DELETE',
                'Complete the testing checklist',
                'Present your project and answer the presentation questions',
                'Take the final exam',
            ]),
            $sources([
                'PHP Manual' => 'https://www.php.net/manual/en/',
                'PHP: The Right Way' => 'https://phptherightway.com/',
                'MySQL Reference Manual' => 'https://dev.mysql.com/doc/',
                'Apache Friends / XAMPP' => 'https://www.apachefriends.org/',
                'Bootstrap documentation' => 'https://getbootstrap.com/docs/',
                'MDN: Web forms' => 'https://developer.mozilla.org/en-US/docs/Learn/Forms',
            ]),
        ]),
        'assignment' => [
            'title' => 'Final Project: Database-Driven Website',
            'description' => '<p>Submit your complete final project: a Bootstrap website powered by PHP and MySQL.</p>',
            'instructions' => '<ol><li>Build one of the four project options (or an approved idea) meeting <strong>all minimum requirements</strong>.</li><li>Export your database from phpMyAdmin as <code>database.sql</code> (structure + sample data only — no real personal data or passwords).</li><li>Write a short <code>README.txt</code>: what the site does, the pages, the table(s), and how to set it up on XAMPP.</li><li>Complete the testing checklist and include it (screenshot or text).</li><li>Zip the project folder, <code>database.sql</code>, <code>README.txt</code> and screenshots of the main pages. If you published it online, add the link to your answer below.</li></ol>',
            'prompt' => 'What does your website help people do, which table stores its data, and how did you keep it safe (validation, prepared statements, escaping)? Include your live link if published.',
            'upload_question' => 'Upload your final project zip: PHP files, database.sql export, README.txt and screenshots. Up to 3 files, 20 MB each.',
            'upload' => true,
            'xp' => 200,
            'rubric' => [
                'Frontend and usability' => 20,
                'PHP processing' => 20,
                'Database design and SQL' => 20,
                'CRUD functionality' => 15,
                'Safety and testing' => 15,
                'Explanation and presentation' => 10,
            ],
        ],
        'final_exam' => true,
    ],
];
