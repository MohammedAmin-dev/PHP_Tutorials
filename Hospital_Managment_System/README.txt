DESSEI GENERAL HOSPITAL MANAGEMENT SYSTEM
==========================================

SETUP
-----
1. Import your own Dessei_General_Hospital.sql into phpMyAdmin / MySQL
   (it already has your Admins, Patients, Doctors, Employees,
   Appointments tables and data - nothing new to create).
2. Copy every file in this folder into your project folder
   (e.g. htdocs/hospital/), overwriting the old files.
3. Open index.php in your browser. Login with your existing
   admin account (Username: aminu).

LOGIN FLOW
----------
index.php  -> Staff button goes to preg.php (register a patient)
           -> Admin button goes to admin.php (admin login)
admin.php  -> after login goes to display.php (dashboard)
display.php has links to all 5 modules below.

MODULES (each has List + Search + Add + Update + Delete)
----------------------------------------------------------
Patients      patients.php   / preg.php          / update.php          / delete.php
Doctors       doctors.php    / doctor_add.php     / doctor_update.php   / doctor_delete.php
Employees     employees.php  / employee_add.php   / employee_update.php / employee_delete.php
Admins        admins.php     / admin_add.php      / admin_update.php    / admin_delete.php
Appointments  appointments.php (view + delete only - patients create these from index.php)

WHAT WAS FIXED
--------------
- update.php: this was your main problem. It had no <form> tag at all
  (so the Update button did nothing), the PHP that echoed the values
  into value="..." was broken (echo tag closed before the ";", causing
  a parse/blank-field error on Name, Email, Phone), and there was NO
  code to actually run the UPDATE query - it only displayed the row.
  All of that is fixed and it now saves changes for real.
- session_start() was missing in update.php, so the login check
  never actually ran - fixed.
- patients.php had a table loop bug: only the first row got a real
  <tr>...</tr>, every row after it was missing the opening <tr> -
  fixed (same bug existed and is fixed in doctors.php too).
- Every page now checks for duplicate Card No / Email / Phone No
  before inserting or updating (Patients, Doctors, Employees, Admins).
- Every page now escapes database output with htmlspecialchars()
  so patient/doctor names typed with <, >, or quotes can't break
  the page or inject script tags (basic XSS protection).
- All SQL still uses mysqli prepared statements with bind_param()
  (no raw string-built queries, no PDO - same style you were using).
- One shared style.css replaces the giant repeated <style> blocks -
  same look (dark navy nav, white rounded cards, blue buttons) but
  now the search boxes are a proper centered card, update = green
  button, delete = red button, add = blue button.
- Doctors page was missing Add/Update/Delete entirely - added
  doctor_add.php / doctor_update.php / doctor_delete.php.
- New Employees module and Admins management module added, using
  your real Employees table (Department column) and Admins table
  (Id column) exactly as they exist in your database.
- Appointments table has no ID column in your database, so its
  delete action matches on Reg_Date (practically unique per request).
  Appointments.P_CardNo is UNIQUE, so a walk-in with no card number
  is stored as NULL (not the text "New") - MySQL allows many NULLs
  in a UNIQUE column but only one of any real value, so this lets
  multiple walk-ins register without blocking each other.
- admin_delete.php will not let an admin delete their own account or
  delete the very last remaining admin (so you can never get locked
  out of the system).

STILL YOUR CALL
----------------
- conn.php connects with user 'root' and an empty-looking setup
  (root/root) on 127.0.0.1 - update those 3 values if your XAMPP/
  WAMP MySQL uses different credentials.
- error.log will appear next to conn.php once any PHP warning
  happens - safe to delete any time.
