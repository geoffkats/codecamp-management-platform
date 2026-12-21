<?php

/*
 * Ten straightforward questions per lesson for "Python Advanced for Django".
 * No hard items. One correct answer each.
 *
 * ['mc', difficulty, text, ['*correct', 'wrong', ...], explanation]
 * ['tf', difficulty, text, true|false, explanation]
 */

return [
    1 => [
        ['mc', 'easy', 'What is a class?', ['*A blueprint for making objects', 'A single saved file', 'A type of loop', 'A database table name'], 'A class describes how objects of that kind are built.'],
        ['mc', 'easy', 'What is an object?', ['*One thing created from a class', 'The keyword that starts a loop', 'A JSON file', 'A comment in the code'], 'You can create many objects from one class.'],
        ['mc', 'easy', 'When does __init__ run?', ['*When a new object is created', 'Only when the program ends', 'Every time you print', 'Only if there is an error'], '__init__ sets up the new object.'],
        ['mc', 'easy', 'What does self mean inside a method?', ['*This object', 'The parent class only', 'The whole program', 'The next object in a list'], 'self is how the object talks about its own data.'],
        ['mc', 'easy', 'What does class Dog(Animal) mean?', ['*Dog inherits from Animal', 'Dog and Animal are the same object', 'Animal is a method of Dog', 'Dog cannot have methods'], 'The name in brackets is the parent class.'],
        ['mc', 'medium', 'What is polymorphism?', ['*The same method name can behave differently in different classes', 'A class with no methods', 'Saving an object to a file', 'A function that never returns'], 'dog.speak() and cat.speak() can return different words.'],
        ['mc', 'easy', 'What is encapsulation?', ['*Keeping data inside the object and changing it through methods', 'Copying a class into another file', 'Making every variable global', 'Deleting a parent class'], 'Other code uses methods such as add() instead of changing the data directly.'],
        ['mc', 'easy', 'Which line creates an object?', ['*ada = Student("Ada")', 'class Student:', 'def greet(self):', 'import student'], 'Calling the class makes an object.'],
        ['tf', 'easy', 'One class can be used to create many objects.', true, 'Each call makes another object from the same blueprint.'],
        ['tf', 'easy', 'A child class is not allowed to have its own methods.', false, 'A child class can add methods and replace parent methods.'],
    ],

    2 => [
        ['mc', 'easy', 'What is a lambda?', ['*A small one-line function', 'A kind of class', 'A file mode', 'An error type'], 'lambda n: n * 2 is a function with no name.'],
        ['mc', 'easy', 'What does a decorator do?', ['*It wraps a function and adds extra behaviour', 'It deletes a function', 'It sorts a list', 'It opens a database'], 'You write @name above the function.'],
        ['mc', 'medium', 'What is a closure?', ['*An inner function that remembers variables from the function that made it', 'A class that has no parent', 'A file that is already closed', 'A loop that never stops'], 'make_adder(5) returns a function that still knows about 5.'],
        ['mc', 'easy', 'What is recursion?', ['*A function that calls itself', 'A function that takes no arguments', 'A way to open a file', 'A type of dictionary'], 'It needs a base case so it can stop.'],
        ['mc', 'easy', 'Which keyword makes a generator?', ['*yield', 'return only', 'class', 'import'], 'yield pauses the function and gives back one value.'],
        ['mc', 'medium', 'What does a generator do?', ['*It gives one value at a time and then continues', 'It always returns a whole list immediately', 'It can only be used inside a class', 'It closes every open file'], 'The function resumes after each yield.'],
        ['mc', 'easy', 'Which symbol starts a decorator?', ['*The @ sign', 'A hash sign', 'An ampersand', 'A dollar sign'], 'You write @shout above the function.'],
        ['mc', 'medium', 'Why does a recursive countdown pass n - 1?', ['*So the problem gets smaller and can reach the stop', 'So the number gets larger forever', 'Because recursion cannot use the same number', 'Because Python requires subtraction'], 'The base case is when n is small enough to stop.'],
        ['tf', 'easy', 'A lambda function is written on one line.', true, 'lambda arguments: expression'],
        ['tf', 'easy', 'Every function must call itself.', false, 'Recursion is optional. Most functions do not call themselves.'],
    ],

    3 => [
        ['mc', 'easy', 'Which function opens a file?', ['*open()', 'start()', 'file()', 'read_all()'], 'open("notes.txt", "r") opens a file.'],
        ['mc', 'easy', 'Why do we use with open(...)?', ['*Python closes the file for you', 'It makes the file bigger', 'It only works for JSON', 'It deletes the file'], 'The file is closed when the with block ends.'],
        ['mc', 'easy', 'What does mode "w" do?', ['*Write, replacing what is already in the file', 'Read only', 'Add to the end only', 'Run the file as a program'], '"w" creates the file or replaces its contents.'],
        ['mc', 'easy', 'What does mode "r" do?', ['*Read an existing file', 'Rename the file', 'Remove the file', 'Write a new file'], 'The file must already exist.'],
        ['mc', 'easy', 'What does CSV stand for?', ['*Comma-separated values', 'Computer system variables', 'Coded string version', 'Class saved values'], 'Each column is separated by a comma.'],
        ['mc', 'medium', 'Which call reads JSON from an open file?', ['*json.load(file)', 'json.dumps(file)', 'csv.load(file)', 'open.json()'], 'load reads a file. loads reads a string.'],
        ['mc', 'medium', 'What does json.dumps do?', ['*Turns a Python value into a JSON string', 'Deletes a JSON file', 'Opens a database', 'Sorts a CSV file'], 'dump writes a file. dumps returns a string.'],
        ['mc', 'easy', 'Which module helps you read and write CSV?', ['*csv', 'json', 'sqlite3', 'tkinter'], 'import csv, then use csv.writer or csv.reader.'],
        ['tf', 'easy', 'JSON looks like dictionaries and lists written as text.', true, 'APIs and Django fixtures often use JSON.'],
        ['tf', 'easy', 'CSV and JSON are the same format.', false, 'CSV is rows of commas. JSON is structured text like dictionaries and lists.'],
    ],

    4 => [
        ['mc', 'easy', 'What is the try block for?', ['*Code that might fail', 'Code that always deletes files', 'A place to import modules', 'The name of an exception'], 'You put the risky lines in try.'],
        ['mc', 'easy', 'When does except run?', ['*When the matching error happens', 'Every time, even if nothing fails', 'Only when the program starts', 'Only after finally is skipped'], 'except ValueError runs for a ValueError.'],
        ['mc', 'medium', 'When does finally run?', ['*Always, whether there was an error or not', 'Only when there was an error', 'Only when there was no error', 'Never, it is only a comment'], 'finally is the cleanup step.'],
        ['mc', 'medium', 'How do you make a custom exception?', ['*A class that inherits from Exception', 'A lambda', 'A CSV file', 'A decorator'], 'class LevelError(Exception): pass'],
        ['mc', 'easy', 'Which error happens when you divide by zero?', ['*ZeroDivisionError', 'FileNotFoundError', 'KeyError', 'ImportError'], '100 / 0 raises ZeroDivisionError.'],
        ['mc', 'easy', 'Which error happens when a file is missing?', ['*FileNotFoundError', 'ZeroDivisionError', 'StopIteration', 'NameError only'], 'Opening a path that is not there raises FileNotFoundError.'],
        ['mc', 'medium', 'What does int("abc") raise?', ['*ValueError', 'ZeroDivisionError', 'FileNotFoundError', 'No error'], 'The text is not a whole number.'],
        ['mc', 'easy', 'Which keyword causes an exception on purpose?', ['*raise', 'yield', 'lambda', 'with'], 'raise LevelError("too small")'],
        ['tf', 'easy', 'The else part of try runs when no exception happened.', true, 'else is the success path. finally still runs too.'],
        ['tf', 'medium', 'A bare except: is the best way to catch errors.', false, 'Catch the error you expect so other bugs stay visible.'],
    ],

    5 => [
        ['mc', 'easy', 'A stack is…', ['*Last in, first out', 'First in, first out', 'A type of database server', 'A JSON file'], 'You take the item that was added most recently.'],
        ['mc', 'easy', 'A queue is…', ['*First in, first out', 'Last in, first out', 'A class with no objects', 'A sorting algorithm'], 'The first person in line is served first.'],
        ['mc', 'easy', 'Which pair is used for a stack made from a list?', ['*append and pop', 'append and popleft', 'keys and values', 'open and close'], 'append puts an item on top. pop takes the top item off.'],
        ['mc', 'easy', 'What does a dictionary store?', ['*Keys and values', 'Only numbers in order', 'Only threads', 'SQL tables'], 'student["name"] uses the key name.'],
        ['mc', 'medium', 'What is a linked list made of?', ['*Nodes that point to the next node', 'One dictionary only', 'Sorted numbers only', 'Open files'], 'Each node has a value and a link called next.'],
        ['mc', 'medium', 'What is the top of a tree called?', ['*The root', 'The queue', 'The lambda', 'The cursor'], 'Children branch out from the root.'],
        ['mc', 'medium', 'Which tool is a good queue?', ['*collections.deque', 'A single integer', 'json.dumps', 'tkinter.Tk'], 'popleft removes the item that has been waiting longest.'],
        ['mc', 'easy', 'Which brackets make a dictionary?', ['*{ }', '( )', '[ ] only for dicts', '< >'], '{ "name": "Ada" } is a dictionary.'],
        ['tf', 'easy', 'On a stack, the newest item is the first one you take off.', true, 'That is last in, first out.'],
        ['tf', 'easy', 'Every dictionary key must equal its value.', false, 'The key and the value can be different, such as "level" and 2.'],
    ],

    6 => [
        ['mc', 'easy', 'What does linear search do?', ['*Checks items one by one', 'Jumps to the middle of a sorted list only', 'Always sorts the list first', 'Deletes the target'], 'It works even when the list is not sorted.'],
        ['mc', 'medium', 'What does binary search need?', ['*A sorted list', 'An empty list', 'A dictionary only', 'Two threads'], 'It looks at the middle, then keeps the half that could hold the value.'],
        ['mc', 'easy', 'What does sorting do?', ['*Puts items in order', 'Sends an HTTP request', 'Opens a window', 'Creates a class'], 'sorted(names) returns names in order.'],
        ['mc', 'medium', 'What does bubble sort compare?', ['*Neighbouring items, and swaps them if needed', 'Only the first and last item', 'Files on disk', 'Status codes'], 'It repeats those neighbour checks until the list is in order.'],
        ['mc', 'medium', 'What does Big O describe?', ['*How the amount of work grows as the data grows', 'The name of a Python file', 'A type of button', 'The colour of a window'], 'It is a plain way to compare algorithms.'],
        ['mc', 'medium', 'What does O(1) mean?', ['*The time stays about the same as the list gets longer', 'The time doubles for every extra item', 'The algorithm always fails', 'The list must be sorted'], 'Reading a dictionary by key is an example.'],
        ['mc', 'medium', 'What does O(n) mean?', ['*The work grows with the number of items', 'The work never changes', 'The work is always one step', 'The list cannot be searched'], 'Linear search is O(n).'],
        ['mc', 'easy', 'Which built-in sorts a list for you?', ['*sorted()', 'open()', 'yield', 'except'], 'Use sorted() in real programs instead of writing bubble sort.'],
        ['tf', 'easy', 'Binary search works correctly on an unsorted list.', false, 'If the list is not in order, binary search can miss the value.'],
        ['tf', 'easy', 'Searching means looking for a value.', true, 'Linear search and binary search are two ways to look.'],
    ],

    7 => [
        ['mc', 'easy', 'In a database, a table is most like…', ['*A spreadsheet of rows and columns', 'A single number', 'A Tkinter button', 'A decorator'], 'Each column is a field. Each row is one record.'],
        ['mc', 'easy', 'What is a row?', ['*One record in a table', 'The name of the database file only', 'A Python keyword', 'An HTTP status code'], 'One student in a students table is one row.'],
        ['mc', 'easy', 'What is SQL?', ['*The language used to ask a database questions', 'A Python GUI toolkit', 'A type of exception', 'A way to write lambdas'], 'SELECT and INSERT are SQL.'],
        ['mc', 'easy', 'What does SELECT do?', ['*Reads rows', 'Adds a row', 'Deletes the database file', 'Starts a thread'], 'SELECT name FROM students reads names.'],
        ['mc', 'easy', 'What does INSERT do?', ['*Adds a row', 'Reads every table name only', 'Closes the window', 'Sorts a list in memory'], 'INSERT INTO students ... adds one record.'],
        ['mc', 'easy', 'What is SQLite?', ['*A database stored in a file, included with Python', 'A website framework', 'A sorting algorithm', 'A JSON type'], 'sqlite3.connect("school.db") opens it.'],
        ['mc', 'medium', 'What do you use to run SQL in sqlite3?', ['*A cursor', 'A lambda', 'A label', 'yield'], 'cursor.execute("SELECT ...") runs the query.'],
        ['mc', 'medium', 'Why does Django’s ORM help?', ['*You can use Python instead of writing every SQL query yourself', 'It removes the need for a database', 'It only works with CSV files', 'It replaces classes'], 'Student.objects.filter(level=2) becomes SQL.'],
        ['tf', 'easy', 'MySQL and SQLite both understand SQL.', true, 'The connection code changes. SELECT and INSERT stay familiar.'],
        ['tf', 'easy', 'You should glue user input straight into an SQL string.', false, 'Use ? placeholders and pass the values separately.'],
    ],

    8 => [
        ['mc', 'easy', 'What is an API?', ['*A way for programs to talk to each other', 'A Python class method only', 'A desktop button', 'A sorting algorithm'], 'Your program asks. Another program answers.'],
        ['mc', 'easy', 'What is HTTP?', ['*The usual language of web requests and responses', 'A database file', 'A GUI toolkit', 'An exception type'], 'GET and status codes are part of HTTP.'],
        ['mc', 'easy', 'What is a GET request for?', ['*Reading data', 'Deleting a database file', 'Starting a thread', 'Creating a class'], 'requests.get(url) sends a GET.'],
        ['mc', 'easy', 'What does status code 200 mean?', ['*OK', 'Not found', 'The server crashed', 'The file was deleted'], '200 means the request succeeded.'],
        ['mc', 'easy', 'What does status code 404 mean?', ['*Not found', 'OK', 'Created', 'The quiz was passed'], 'That address does not exist.'],
        ['mc', 'easy', 'What format do many APIs send back?', ['*JSON', 'A Tkinter window', 'A Python class file only', 'Bubble sort steps'], 'JSON is text that becomes a dictionary or list.'],
        ['mc', 'medium', 'What does response.json() do?', ['*Turns the JSON body into a Python dictionary or list', 'Sends a DELETE request', 'Opens a desktop window', 'Creates a database table'], 'Call it after a successful requests.get.'],
        ['mc', 'medium', 'In a REST API, what does a URL usually name?', ['*A resource, such as a student', 'A thread', 'A lambda', 'A stack'], 'GET /students/3 asks for one student.'],
        ['tf', 'easy', 'Status code 500 means the server had an error.', true, '500 is not a successful response.'],
        ['tf', 'easy', 'POST is the method usually used to read data without changing it.', false, 'GET reads. POST usually creates something.'],
    ],

    9 => [
        ['mc', 'easy', 'What does GUI stand for?', ['*Graphical user interface', 'General user import', 'Generated unique index', 'Global update instruction'], 'A GUI is a window with controls the user can see.'],
        ['mc', 'easy', 'Which GUI toolkit comes with Python?', ['*Tkinter', 'PySide6', 'Django', 'requests'], 'import tkinter as tk needs no extra install.'],
        ['mc', 'easy', 'What is PySide6?', ['*Another toolkit for desktop windows', 'A database', 'A JSON module', 'A type of exception'], 'Install it with pip if you want that toolkit.'],
        ['mc', 'easy', 'What does a Button do?', ['*Runs a function when it is clicked', 'Saves SQL automatically', 'Sorts a list', 'Sends email by itself'], 'command=on_click connects the button to a function.'],
        ['mc', 'medium', 'What does mainloop() do?', ['*Keeps the window open and waits for clicks', 'Closes the window immediately', 'Runs SQL', 'Creates a thread pool'], 'Without it, the window would not stay up.'],
        ['mc', 'easy', 'A click is an example of…', ['*An event', 'A table', 'A status code', 'A generator'], 'The GUI waits for events such as clicks.'],
        ['mc', 'medium', 'What does pack() do?', ['*Places a widget in the window', 'Deletes the widget', 'Sorts widgets by name', 'Opens a JSON file'], 'grid() is another way, using rows and columns.'],
        ['mc', 'easy', 'What does a Label show?', ['*Text', 'A database cursor', 'An SQL query', 'A thread'], 'tk.Label(window, text="Hello") shows Hello.'],
        ['tf', 'easy', 'A Django website and a Tkinter window are the same kind of program.', false, 'Django serves web pages. Tkinter draws a desktop window. Both connect an action to your function.'],
        ['tf', 'easy', 'Tkinter needs a separate pip install before import tkinter.', false, 'Tkinter is included with a normal Python install.'],
    ],

    10 => [
        ['mc', 'easy', 'What does concurrent mean?', ['*More than one task is in progress', 'Only one line of code exists', 'The program has no functions', 'The database is empty'], 'The tasks overlap instead of strictly waiting in a single line.'],
        ['mc', 'easy', 'Which module starts a thread?', ['*threading', 'json', 'csv', 'tkinter'], 'threading.Thread(target=say_hi) makes a worker.'],
        ['mc', 'easy', 'What does start() do on a thread?', ['*Begins the thread’s work', 'Deletes the thread', 'Sorts a list', 'Opens a window'], 'The target function starts running.'],
        ['mc', 'easy', 'What does join() do?', ['*Waits until the thread finishes', 'Starts a second database', 'Cancels the whole program immediately', 'Turns JSON into a class'], 'The main program pauses at join until the worker is done.'],
        ['mc', 'easy', 'Which module is used for async and await?', ['*asyncio', 'sqlite3', 'csv', 'tkinter'], 'async def and await belong with asyncio.'],
        ['mc', 'medium', 'What does await mean?', ['*Pause here so other async tasks can run', 'Stop the program forever', 'Create a new class', 'Write a CSV file'], 'await asyncio.sleep(1) waits without freezing every async task.'],
        ['mc', 'medium', 'What does time.sleep do in a normal function?', ['*It blocks, and that part of the program just waits', 'It runs many threads automatically', 'It sends an HTTP request', 'It opens a GUI'], 'Nothing else in that thread runs during the sleep.'],
        ['mc', 'medium', 'When is asyncio a good choice?', ['*When the program spends time waiting, such as on the network', 'When you want to draw a Tkinter button', 'When you want to replace every dictionary', 'When you need to delete a database'], 'Async fits waiting. A thread fits a library that blocks.'],
        ['tf', 'easy', 'async def marks a function that can use await.', true, 'You then run it with asyncio.run.'],
        ['tf', 'easy', 'Every Python program must start extra threads.', false, 'Threads and asyncio are tools for some jobs, not a requirement.'],
    ],
];
