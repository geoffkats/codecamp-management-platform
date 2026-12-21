<?php

/*
 * Lesson notes for "Python Advanced for Django".
 * Ten lessons, quizzes only. No assignments.
 */

use App\Support\LessonBlocks;

$hero = fn (string $kicker, string $title, string $tagline): string => LessonBlocks::hero(
    $kicker,
    $title,
    $tagline,
    'Python Advanced for Django · Code Academy Uganda'
);
$h2 = fn (string $text): string => LessonBlocks::h2($text);
$box = fn (string $kind, string $label, string $html): string => LessonBlocks::box($kind, $label, $html);
$steps = fn (array $items): string => LessonBlocks::steps($items);
$table = fn (array $headers, array $rows): string => LessonBlocks::table($headers, $rows);
$check = fn (array $items): string => LessonBlocks::checklist($items, 'Check that you can:');
$pre = function (string $code): string {
    $safe = htmlspecialchars($code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    return '<pre style="background:#0f172a;color:#e2e8f0;border-radius:12px;padding:16px 18px;overflow:auto;font-size:14px;line-height:1.55;"><code>'.$safe.'</code></pre>';
};
$p = fn (string $html): string => '<p>'.$html.'</p>';

return [
    'course' => [
        'title' => 'Python Advanced for Django',
        'slug' => 'python-advanced-for-django',
        'short_description' => 'The Python skills Django is built on: classes, functions, files, errors, data, algorithms, databases, APIs, desktop windows, and async.',
        'description' => "Python Advanced for Django prepares you for web apps by teaching the Python that Django uses every day.\n\nYou will not build a full Django site in this course. You will learn the ideas behind it: classes for models, functions and decorators for views, files and JSON, errors, data structures, simple algorithms, SQL databases, APIs, desktop windows, and async code.\n\nThere are 10 lessons. Each lesson has notes and a 10-question quiz. There are no assignments. The questions stay straightforward so you can show what the lesson taught.",
        'difficulty_level' => 'Intermediate',
        'estimated_duration' => 12,
        'category' => 'Programming',
        'tags' => ['python', 'django', 'oop', 'databases', 'apis', 'async'],
        'requirements' => [
            'Python 3 installed on your computer',
            'A code editor such as VS Code or Thonny',
            'You can already write variables, if statements, loops, and simple functions',
        ],
        'what_you_learn' => [
            'Classes, objects, inheritance, polymorphism, and encapsulation',
            'Lambda functions, decorators, closures, recursion, and generators',
            'Reading and writing files, CSV, and JSON',
            'Exceptions, custom exceptions, and simple debugging',
            'Stacks, queues, linked lists, trees, and dictionaries',
            'Searching, sorting, recursion, and Big O in plain language',
            'SQLite, MySQL, SQL queries, and Python',
            'HTTP requests, REST APIs, and JSON responses',
            'Tkinter and PySide6 desktop windows',
            'Threading and asyncio',
        ],
    ],

    'modules' => [
        [
            'title' => 'Python building blocks',
            'description' => 'Classes, smarter functions, files, and errors.',
            'overview' => 'These four lessons are the Python Django uses for models, views, settings files, and error pages.',
            'hours' => 5,
            'lessons' => [
                [
                    'title' => 'Object-Oriented Programming',
                    'summary' => 'Make classes and objects, then share behaviour with inheritance, polymorphism, and encapsulation.',
                    'question_of_day' => 'What is the difference between a class and an object?',
                    'objectives' => "Explain class, object, inheritance, polymorphism, and encapsulation.\nWrite a small class with __init__ and one method.\nMake a child class that reuses a parent class.",
                    'guidance' => 'Keep examples tiny. One Animal class and one Dog child is enough. Connect it to Django models at the end, but do not open a Django project.',
                    'difficulty' => 'intermediate',
                    'minutes' => 45,
                    'content' => $hero('Lesson 1', 'Object-Oriented Programming', 'Classes are the blueprints. Objects are the things you build from them.')
                        .$p('Django models, forms, and views are classes. Before you write Django, you need to be comfortable making your own classes.')
                        .$h2('Class and object')
                        .$p('A <strong>class</strong> is a plan. An <strong>object</strong> is one real thing made from that plan. One class can make many objects.')
                        .$pre("class Student:\n    def __init__(self, name):\n        self.name = name\n\n    def greet(self):\n        return f\"Hello, I am {self.name}\"\n\nada = Student(\"Ada\")\nprint(ada.greet())")
                        .$box('key', 'Remember', '<p><code>__init__</code> runs when you create the object. <code>self</code> means “this object”.</p>')
                        .$h2('The four ideas')
                        .$table(
                            ['Idea', 'In plain words', 'Tiny example'],
                            [
                                ['Inheritance', 'A child class gets the parent’s features', 'class Dog(Animal)'],
                                ['Polymorphism', 'The same method name can work differently', 'dog.speak() and cat.speak()'],
                                ['Encapsulation', 'Keep data inside the object and use methods to change it', 'self._score with add_points()'],
                                ['Object', 'One example of a class', 'ada = Student("Ada")'],
                            ]
                        )
                        .$h2('Inheritance')
                        .$pre("class Animal:\n    def speak(self):\n        return \"...\"\n\nclass Dog(Animal):\n    def speak(self):\n        return \"Woof\"\n\npet = Dog()\nprint(pet.speak())")
                        .$p('<code>Dog</code> inherits from <code>Animal</code>. It keeps the parent and replaces <code>speak</code>. That replacement is polymorphism: one name, different behaviour.')
                        .$h2('Encapsulation')
                        .$p('Put a single underscore in front of data you do not want other code to poke at, and change it through a method.')
                        .$pre("class Score:\n    def __init__(self):\n        self._points = 0\n\n    def add(self, amount):\n        if amount > 0:\n            self._points += amount\n\n    def total(self):\n        return self._points")
                        .$box('tip', 'How this helps with Django', '<p>A Django model is a class. Each saved row is an object. <code>Student.objects.create(name="Ada")</code> is just making an object and storing it.</p>')
                        .$check([
                            'Say what a class and an object are',
                            'Write __init__ and use self',
                            'Make a child class with class Child(Parent)',
                            'Explain inheritance, polymorphism, and encapsulation in one sentence each',
                        ]),
                ],
                [
                    'title' => 'Advanced Functions',
                    'summary' => 'Use lambda, decorators, closures, recursion, and generators.',
                    'question_of_day' => 'How can a function remember something, or call itself?',
                    'objectives' => "Write a lambda.\nExplain what a decorator and a closure do.\nShow a small recursive function and a generator.",
                    'guidance' => 'One example each. Do not ask students to write a decorator from memory in the quiz.',
                    'difficulty' => 'intermediate',
                    'minutes' => 45,
                    'content' => $hero('Lesson 2', 'Advanced Functions', 'Functions can be tiny, wrapped, remembered, repeated, or paused.')
                        .$p('Django views are functions or methods. Django also uses decorators such as <code>@login_required</code>. This lesson is those ideas in plain Python.')
                        .$h2('Lambda')
                        .$p('A <strong>lambda</strong> is a one-line function with no name.')
                        .$pre("double = lambda n: n * 2\nprint(double(5))  # 10")
                        .$h2('Decorators')
                        .$p('A <strong>decorator</strong> wraps a function and adds something extra. You put <code>@name</code> above the function.')
                        .$pre("def shout(func):\n    def wrapper():\n        return func().upper()\n    return wrapper\n\n@shout\ndef hello():\n    return \"hi\"\n\nprint(hello())  # HI")
                        .$h2('Closures')
                        .$p('A <strong>closure</strong> is an inner function that remembers variables from the function that created it.')
                        .$pre("def make_adder(start):\n    def add(amount):\n        return start + amount\n    return add\n\nadd5 = make_adder(5)\nprint(add5(3))  # 8")
                        .$h2('Recursion')
                        .$p('<strong>Recursion</strong> means a function calls itself with a smaller problem, and stops at a base case.')
                        .$pre("def countdown(n):\n    if n <= 0:\n        print(\"Go\")\n        return\n    print(n)\n    countdown(n - 1)")
                        .$h2('Generators')
                        .$p('A <strong>generator</strong> uses <code>yield</code>. It gives one value, pauses, then continues when you ask again.')
                        .$pre("def count_to(n):\n    current = 1\n    while current <= n:\n        yield current\n        current += 1\n\nfor number in count_to(3):\n    print(number)")
                        .$box('tip', 'How this helps with Django', '<p>Views are functions. <code>@login_required</code> is a decorator. You do not need recursion or generators on day one of Django, but you will recognise them in other people’s code.</p>')
                        .$check([
                            'Write a lambda that doubles a number',
                            'Say what @ does',
                            'Explain a closure in one sentence',
                            'Point to yield in a generator',
                        ]),
                ],
                [
                    'title' => 'File Handling',
                    'summary' => 'Read and write text files, CSV, and JSON.',
                    'question_of_day' => 'How does a program remember data after it stops?',
                    'objectives' => "Open a file with with.\nRead and write a text file.\nLoad and save a small CSV and a small JSON file.",
                    'guidance' => 'Use files in the same folder as the script. Show with so files get closed.',
                    'difficulty' => 'intermediate',
                    'minutes' => 40,
                    'content' => $hero('Lesson 3', 'File Handling', 'Files keep data after your program stops.')
                        .$p('Always open files with <code>with</code>. Python closes the file for you, even if something goes wrong.')
                        .$h2('Text files')
                        .$pre("with open(\"notes.txt\", \"w\") as file:\n    file.write(\"Hello from Python\\n\")\n\nwith open(\"notes.txt\", \"r\") as file:\n    print(file.read())")
                        .$table(
                            ['Mode', 'What it does'],
                            [
                                ['"r"', 'Read. The file must already exist.'],
                                ['"w"', 'Write. Creates the file, or replaces what is inside.'],
                                ['"a"', 'Add to the end of the file.'],
                            ]
                        )
                        .$h2('CSV')
                        .$p('CSV means comma-separated values. It is a simple table in a text file. Use the <code>csv</code> module.')
                        .$pre("import csv\n\nwith open(\"students.csv\", \"w\", newline=\"\") as file:\n    writer = csv.writer(file)\n    writer.writerow([\"name\", \"level\"])\n    writer.writerow([\"Ada\", \"2\"])")
                        .$h2('JSON')
                        .$p('JSON is text that looks like Python dictionaries and lists. APIs and Django fixtures use it.')
                        .$pre("import json\n\nstudent = {\"name\": \"Ada\", \"level\": 2}\n\nwith open(\"student.json\", \"w\") as file:\n    json.dump(student, file)\n\nwith open(\"student.json\", \"r\") as file:\n    data = json.load(file)\n\nprint(data[\"name\"])")
                        .$box('key', 'dump or dumps', '<p><code>json.dump</code> writes to a file. <code>json.dumps</code> makes a JSON string. <code>load</code> reads a file. <code>loads</code> reads a string.</p>')
                        .$box('tip', 'How this helps with Django', '<p>Django settings, fixtures, and API responses are often JSON. Uploaded files are still files on disk. The same <code>open</code> and <code>json</code> skills apply.</p>')
                        .$check([
                            'Use with open(...)',
                            'Tell "r", "w", and "a" apart',
                            'Name the csv and json modules',
                            'Load a JSON file into a dictionary',
                        ]),
                ],
                [
                    'title' => 'Error Handling',
                    'summary' => 'Catch exceptions, write a custom exception, and debug a small error.',
                    'question_of_day' => 'What should a program do when something goes wrong?',
                    'objectives' => "Use try, except, else, and finally.\nName three common exceptions.\nCreate a custom exception class.",
                    'guidance' => 'Cause a ZeroDivisionError and a FileNotFoundError on purpose, then catch them. Keep custom exceptions to one class.',
                    'difficulty' => 'intermediate',
                    'minutes' => 40,
                    'content' => $hero('Lesson 4', 'Error Handling', 'An exception is Python’s way of saying “this step failed”.')
                        .$p('If you do not catch an exception, the program stops and prints a traceback. The traceback is useful: read the last line first.')
                        .$h2('try and except')
                        .$pre("try:\n    number = int(input(\"Age: \"))\n    print(100 / number)\nexcept ValueError:\n    print(\"Please type a whole number.\")\nexcept ZeroDivisionError:\n    print(\"Age cannot be zero.\")\nelse:\n    print(\"That worked.\")\nfinally:\n    print(\"Done.\")")
                        .$table(
                            ['Part', 'When it runs'],
                            [
                                ['try', 'The code that might fail'],
                                ['except', 'Only if that kind of error happens'],
                                ['else', 'Only if there was no error'],
                                ['finally', 'Always, error or not'],
                            ]
                        )
                        .$h2('Common exceptions')
                        .$table(
                            ['Exception', 'When you see it'],
                            [
                                ['ValueError', 'The type is right but the value is not, such as int("abc")'],
                                ['ZeroDivisionError', 'You divided by zero'],
                                ['FileNotFoundError', 'The file is not there'],
                                ['KeyError', 'That dictionary key does not exist'],
                                ['TypeError', 'You used the wrong type, such as "hi" + 3'],
                            ]
                        )
                        .$h2('Your own exception')
                        .$pre("class LevelError(Exception):\n    pass\n\ndef set_level(level):\n    if level < 1:\n        raise LevelError(\"Level must be 1 or more\")\n    return level")
                        .$box('warn', 'Watch out', '<p>Avoid a bare <code>except:</code>. Catch the error you expect so real bugs are not hidden.</p>')
                        .$box('tip', 'How this helps with Django', '<p>Django turns some exceptions into web pages, such as “page not found”. When your own code fails, the same traceback skills help you fix the view.</p>')
                        .$check([
                            'Write try and except',
                            'Say when else and finally run',
                            'Name ValueError, ZeroDivisionError, and FileNotFoundError',
                            'Raise a custom exception',
                        ]),
                ],
            ],
        ],
        [
            'title' => 'Data and algorithms',
            'description' => 'How Python stores data, and how we search and sort it.',
            'overview' => 'Django querysets, sessions, and caches sit on dictionaries, lists, and simple algorithms.',
            'hours' => 3,
            'lessons' => [
                [
                    'title' => 'Data Structures',
                    'summary' => 'Use dictionaries, stacks, queues, linked lists, and trees.',
                    'question_of_day' => 'Which container should I pick for this data?',
                    'objectives' => "Store pairs in a dictionary.\nShow a stack and a queue with a list or deque.\nDescribe a linked list and a tree in words.",
                    'guidance' => 'Dictionaries and stacks are the practical part. Linked lists and trees can stay as a drawing plus a tiny class.',
                    'difficulty' => 'intermediate',
                    'minutes' => 45,
                    'content' => $hero('Lesson 5', 'Data Structures', 'Pick the container that matches the job.')
                        .$p('A <strong>list</strong> keeps items in order. A <strong>dictionary</strong> finds a value by a key. Stacks, queues, linked lists, and trees are patterns built on top of those ideas.')
                        .$h2('Dictionary')
                        .$pre("student = {\"name\": \"Ada\", \"level\": 2}\nprint(student[\"name\"])\nstudent[\"level\"] = 3")
                        .$h2('Stack')
                        .$p('A <strong>stack</strong> is last in, first out. Like a stack of plates: you take the top one.')
                        .$pre("stack = []\nstack.append(\"first\")\nstack.append(\"second\")\nprint(stack.pop())  # second")
                        .$h2('Queue')
                        .$p('A <strong>queue</strong> is first in, first out. Like a line at a shop. <code>collections.deque</code> is the usual tool.')
                        .$pre("from collections import deque\n\nline = deque()\nline.append(\"Ada\")\nline.append(\"Ben\")\nprint(line.popleft())  # Ada")
                        .$h2('Linked list and tree')
                        .$p('A <strong>linked list</strong> is a chain of nodes. Each node keeps a value and a link to the next node. A <strong>tree</strong> starts at a root. Each node can have children. A folder of folders is a tree.')
                        .$pre("class Node:\n    def __init__(self, value):\n        self.value = value\n        self.next = None\n\nfirst = Node(\"Ada\")\nfirst.next = Node(\"Ben\")\nprint(first.next.value)")
                        .$box('tip', 'How this helps with Django', '<p>Session data and JSON bodies are dictionaries. A queryset behaves like a list of model objects. You rarely build a linked list in Django, but you should recognise the picture.</p>')
                        .$check([
                            'Read a value from a dictionary',
                            'Explain last-in first-out and first-in first-out',
                            'Use append and pop for a stack',
                            'Describe a node in a linked list',
                        ]),
                ],
                [
                    'title' => 'Algorithms',
                    'summary' => 'Search, sort, use recursion, and describe speed with Big O.',
                    'question_of_day' => 'How many steps does this search take?',
                    'objectives' => "Explain linear search and binary search.\nDescribe one simple sort.\nSay what O(1), O(n), and O(n²) mean in words.",
                    'guidance' => 'Use a list of five names. Do not prove Big O. “Grows with the list” is enough.',
                    'difficulty' => 'intermediate',
                    'minutes' => 45,
                    'content' => $hero('Lesson 6', 'Algorithms', 'An algorithm is a clear list of steps that solves a problem.')
                        .$h2('Linear search')
                        .$p('Look at each item until you find the one you want, or reach the end. It works on any list.')
                        .$pre("def linear_search(items, target):\n    for item in items:\n        if item == target:\n            return True\n    return False")
                        .$h2('Binary search')
                        .$p('<strong>Binary search</strong> only works on a <strong>sorted</strong> list. Look in the middle, then keep the half that could hold the value.')
                        .$box('key', 'Sorted first', '<p>If the list is not in order, binary search can miss the answer. Use linear search instead.</p>')
                        .$h2('Sorting')
                        .$p('<strong>Sorting</strong> puts items in order. Bubble sort walks the list, compares neighbours, and swaps them if they are in the wrong order. Python’s <code>sorted()</code> is what you use in real programs. It is faster than bubble sort.')
                        .$pre("names = [\"Ben\", \"Ada\", \"Chia\"]\nprint(sorted(names))")
                        .$h2('Big O in plain words')
                        .$table(
                            ['Name', 'Meaning for a list of n items'],
                            [
                                ['O(1)', 'About the same time no matter how long the list is. Example: read a dictionary by key.'],
                                ['O(n)', 'The work grows with the list. Example: linear search.'],
                                ['O(n²)', 'The work grows much faster. Example: bubble sort comparing pairs.'],
                            ]
                        )
                        .$p('Recursion, from Lesson 2, is one way to write algorithms such as walking a tree. Always keep a base case so it stops.')
                        .$box('tip', 'How this helps with Django', '<p>Database indexes help Django find a row without scanning every row. That is the same idea as choosing a faster search.</p>')
                        .$check([
                            'Linear search checks one by one',
                            'Binary search needs a sorted list',
                            'Say what sorting does',
                            'Explain O(1) and O(n) without formulas',
                        ]),
                ],
            ],
        ],
        [
            'title' => 'Ready for the web',
            'description' => 'Databases, APIs, desktop windows, and work that happens at the same time.',
            'overview' => 'Django talks to a database, serves HTTP, and can run async views. These lessons are that toolbox.',
            'hours' => 4,
            'lessons' => [
                [
                    'title' => 'Database Programming',
                    'summary' => 'Run SQL with SQLite from Python, and see how MySQL uses the same idea.',
                    'question_of_day' => 'How does a program store rows of students?',
                    'objectives' => "Describe a table, row, and column.\nWrite SELECT and INSERT in SQL.\nRun a query from Python with sqlite3.",
                    'guidance' => 'SQLite needs no server. Show one CREATE, one INSERT, and one SELECT. Mention MySQL uses the same SQL with a different connector.',
                    'difficulty' => 'intermediate',
                    'minutes' => 45,
                    'content' => $hero('Lesson 7', 'Database Programming', 'A database stores rows so many programs can share them.')
                        .$p('A <strong>table</strong> is like a spreadsheet. A <strong>column</strong> is one field, such as name. A <strong>row</strong> is one record. <strong>SQL</strong> is the language you use to ask the database questions.')
                        .$h2('SQLite from Python')
                        .$p('SQLite keeps the whole database in one file. It is built into Python.')
                        .$pre("import sqlite3\n\nconnection = sqlite3.connect(\"school.db\")\ncursor = connection.cursor()\n\ncursor.execute(\"CREATE TABLE IF NOT EXISTS students (name TEXT, level INTEGER)\")\ncursor.execute(\"INSERT INTO students (name, level) VALUES (?, ?)\", (\"Ada\", 2))\nconnection.commit()\n\nfor row in cursor.execute(\"SELECT name, level FROM students\"):\n    print(row)\n\nconnection.close()")
                        .$table(
                            ['SQL', 'What it does'],
                            [
                                ['SELECT', 'Read rows'],
                                ['INSERT', 'Add a row'],
                                ['UPDATE', 'Change rows'],
                                ['DELETE', 'Remove rows'],
                            ]
                        )
                        .$box('warn', 'Use ? placeholders', '<p>Pass values as <code>(\"Ada\", 2)</code>, not by gluing them into the SQL string. That keeps quotes and user input safe.</p>')
                        .$h2('MySQL')
                        .$p('MySQL is a database server. The SQL is almost the same. You connect with a library such as <code>mysql-connector-python</code> instead of <code>sqlite3</code>. You still use a cursor and <code>execute</code>.')
                        .$box('tip', 'How this helps with Django', '<p>Django’s ORM writes SQL for you: <code>Student.objects.filter(level=2)</code> becomes a SELECT. When something looks wrong, it helps to read the SQL.</p>')
                        .$check([
                            'Point to a table, a row, and a column',
                            'Write a simple SELECT and INSERT',
                            'Open SQLite with sqlite3.connect',
                            'Say that MySQL uses SQL too',
                        ]),
                ],
                [
                    'title' => 'APIs',
                    'summary' => 'Send an HTTP request, read a JSON response, and explain a REST API.',
                    'question_of_day' => 'How can my program ask another program for data?',
                    'objectives' => "Explain API, HTTP, and JSON.\nUse requests.get and check the status code.\nTurn a JSON response into a Python dictionary.",
                    'guidance' => 'Use a public read-only example such as https://api.github.com or a JSON placeholder. No API keys.',
                    'difficulty' => 'intermediate',
                    'minutes' => 40,
                    'content' => $hero('Lesson 8', 'APIs', 'An API is a doorway another program can use.')
                        .$p('On the web, that doorway usually speaks <strong>HTTP</strong>. You ask with a request. The server answers with a status code and, often, <strong>JSON</strong>.')
                        .$h2('A GET request')
                        .$p('Install the helper once: <code>pip install requests</code>. Then:')
                        .$pre("import requests\n\nresponse = requests.get(\"https://api.github.com\")\nprint(response.status_code)\n\nif response.status_code == 200:\n    data = response.json()\n    print(data)")
                        .$table(
                            ['Status', 'Meaning'],
                            [
                                ['200', 'OK. You got the data.'],
                                ['201', 'Created. Something new was saved.'],
                                ['404', 'Not found. That address does not exist.'],
                                ['500', 'The server had an error.'],
                            ]
                        )
                        .$h2('REST')
                        .$p('A <strong>REST API</strong> uses URLs as names for things. <code>GET /students</code> might list students. <code>GET /students/3</code> might return student 3. The body is usually JSON, which <code>response.json()</code> turns into a dictionary or list.')
                        .$table(
                            ['Method', 'Usual meaning'],
                            [
                                ['GET', 'Read'],
                                ['POST', 'Create'],
                                ['PUT or PATCH', 'Update'],
                                ['DELETE', 'Remove'],
                            ]
                        )
                        .$box('tip', 'How this helps with Django', '<p>A Django site can be the API. Django REST framework turns models into JSON. The same status codes and verbs are what your Python client already uses.</p>')
                        .$check([
                            'Say what an API is',
                            'Send a GET request',
                            'Tell 200 from 404',
                            'Turn JSON into a Python dictionary',
                        ]),
                ],
                [
                    'title' => 'GUI Development',
                    'summary' => 'Build a small desktop window with Tkinter, and know what PySide6 is.',
                    'question_of_day' => 'How do I put a button on the screen?',
                    'objectives' => "Explain GUI.\nOpen a Tkinter window with a label and a button.\nSay what PySide6 is for.",
                    'guidance' => 'Tkinter is already installed with Python. One button that changes a label is the whole practical.',
                    'difficulty' => 'intermediate',
                    'minutes' => 40,
                    'content' => $hero('Lesson 9', 'GUI Development', 'A GUI is a window with buttons, labels, and boxes.')
                        .$p('GUI means graphical user interface. The user clicks instead of typing every command. <strong>Tkinter</strong> comes with Python. <strong>PySide6</strong> is another toolkit, used for larger desktop apps. You install it with <code>pip install PySide6</code>. You do not need both for this lesson.')
                        .$h2('A Tkinter window')
                        .$pre("import tkinter as tk\n\nwindow = tk.Tk()\nwindow.title(\"Hello\")\n\nlabel = tk.Label(window, text=\"Click the button\")\nlabel.pack()\n\ndef on_click():\n    label.config(text=\"You clicked\")\n\nbutton = tk.Button(window, text=\"Click me\", command=on_click)\nbutton.pack()\n\nwindow.mainloop()")
                        .$p('<code>mainloop()</code> keeps the window open and waits for clicks. A click is an <strong>event</strong>. <code>pack()</code> places the widget in the window. <code>grid()</code> is the other common way, using rows and columns.')
                        .$table(
                            ['Widget', 'What the user sees'],
                            [
                                ['Label', 'Text'],
                                ['Button', 'Something to click'],
                                ['Entry', 'A one-line text box'],
                            ]
                        )
                        .$box('tip', 'How this helps with Django', '<p>Django is a website, not a desktop window. The idea is the same: a control (button or link) runs your function. Tkinter’s button calls <code>on_click</code>. Django’s URL calls a view.</p>')
                        .$check([
                            'Say what GUI stands for',
                            'Name Tkinter and PySide6',
                            'Explain mainloop',
                            'Connect a button to a function',
                        ]),
                ],
                [
                    'title' => 'Multithreading and Async',
                    'summary' => 'Run work at the same time with threads, and pause politely with asyncio.',
                    'question_of_day' => 'How can a program wait for the network without freezing everything?',
                    'objectives' => "Explain concurrent execution.\nStart one extra thread.\nWrite a tiny async function with async and await.",
                    'guidance' => 'Do not go into the GIL beyond one sentence. Show that time.sleep blocks, and that asyncio is the usual choice for waiting on the network.',
                    'difficulty' => 'intermediate',
                    'minutes' => 45,
                    'content' => $hero('Lesson 10', 'Multithreading and Async', 'Some jobs can be in progress at the same time.')
                        .$p('<strong>Concurrent</strong> means more than one task is underway. You do not have to finish the first wait before starting the second.')
                        .$h2('Threads')
                        .$p('A <strong>thread</strong> is a worker inside your program. The <code>threading</code> module starts one.')
                        .$pre("import threading\nimport time\n\ndef say_hi():\n    time.sleep(1)\n    print(\"hi from a thread\")\n\nworker = threading.Thread(target=say_hi)\nworker.start()\nprint(\"main keeps going\")\nworker.join()")
                        .$p('<code>start()</code> begins the thread. <code>join()</code> waits until it finishes. <code>time.sleep</code> blocks that thread: it just sits there.')
                        .$box('key', 'One sentence on the GIL', '<p>Normal Python threads do not speed up heavy maths, because only one thread runs Python code at a time. Threads are still useful while you wait for a file, a sleep, or the network.</p>')
                        .$h2('asyncio')
                        .$p('<strong>asyncio</strong> uses one thread and switches tasks at each <code>await</code>. You mark the function with <code>async def</code>.')
                        .$pre("import asyncio\n\nasync def greet():\n    await asyncio.sleep(1)\n    print(\"hi from asyncio\")\n\nasyncio.run(greet())")
                        .$p('<code>await</code> means “pause here, and let other async tasks run until this wait is over.” Use asyncio for lots of network waiting. Use a thread when a library blocks and has no async version.')
                        .$box('tip', 'How this helps with Django', '<p>Django can serve a normal view, or an <code>async def</code> view when you are waiting on a database or another API. You rarely start raw threads inside a Django request.</p>')
                        .$check([
                            'Say what concurrent means',
                            'Start a Thread and join it',
                            'Write async def and await',
                            'Choose asyncio when the job is mostly waiting',
                        ]),
                ],
            ],
        ],
    ],
];
