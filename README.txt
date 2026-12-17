DRIVEPASS — CAR REGISTRATION WEB APPLICATION
=============================================

WHAT IS INCLUDED
----------------
index.php       Registration form, server-side validation and printable receipt
db.php          PDO database connection settings
database.sql    Creates car_registration_db and car_registrations table
style.css       Responsive glassmorphism UI and colour-preserving print styles
script.js       jQuery validation feedback, animation and print button
README.txt      Setup instructions

REQUIREMENTS
------------
- Windows 11
- PHP installed at C:\php with PDO and pdo_mysql enabled
- MySQL Server running
- A modern browser
- No XAMPP required

STEP 1 — CHECK PHP EXTENSIONS
-----------------------------
Open Command Prompt and run:

    C:\php\php.exe -m

Check that both "PDO" and "pdo_mysql" appear. If pdo_mysql is missing,
edit C:\php\php.ini and enable the appropriate extension line (usually
extension=pdo_mysql), then close and reopen Command Prompt.

STEP 2 — CREATE THE DATABASE
----------------------------
1. Ensure the MySQL Server service is running.
2. Open Command Prompt and go to the folder where database.sql is saved.
3. Run this command (it may ask for your MySQL password):

    mysql -u root -p < database.sql

If the mysql command is not on PATH, use the full path to mysql.exe, for
example:

    "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe" -u root -p < database.sql

Use the actual folder/version installed on your computer.

STEP 3 — CONFIGURE THE DATABASE CONNECTION
------------------------------------------
Open db.php and edit these constants to match your MySQL setup:

    const DB_HOST = '127.0.0.1';
    const DB_NAME = 'car_registration_db';
    const DB_USER = 'root';
    const DB_PASS = '';

If your MySQL root account has a password, put it between the quotes for
DB_PASS. For better security, use a dedicated MySQL user rather than root
for projects beyond local coursework.

STEP 4 — START THE WEBSITE
--------------------------
1. Put all project files in one folder, for example:
   C:\projects\car_registration_project
2. Open Command Prompt and run:

    cd C:\projects\car_registration_project
    C:\php\php.exe -S localhost:8000

3. Keep that Command Prompt window open.
4. Open this address in your browser:

    http://localhost:8000

Do not open index.php by double-clicking it. PHP must run through the
built-in web server.

STEP 5 — TEST A SUBMISSION
--------------------------
1. Fill in all fields in the four coloured sections.
2. Tick the declaration.
3. Click Submit Application.
4. The app validates the data and inserts it into MySQL.
5. A unique application reference and formatted receipt will appear.
6. Click Print Application to print or choose "Save as PDF" in the print
   dialog. For the best colour result, enable "Background graphics" in the
   browser print settings.

To confirm records in MySQL, run:

    USE car_registration_db;
    SELECT id, application_reference, full_name, email_address, created_at
    FROM car_registrations
    ORDER BY id DESC;

IMPORTANT NOTES
---------------
- The app stores all 26 form fields plus application reference and timestamp.
- PHP validates the submission and uses PDO prepared statements.
- The reference is generated on the server.
- Print styles use @media print, @page A4, print-color-adjust: exact and
  -webkit-print-color-adjust: exact. Browser print settings can still
  override background printing; turn on "Background graphics" if needed.
- The receipt is shown after successful database insertion, not just a
  client-side success message.
- This is a local coursework/demo application. Before public deployment,
  add CSRF protection, authentication/authorization for record viewing,
  privacy controls, HTTPS and a production-grade secrets configuration.
