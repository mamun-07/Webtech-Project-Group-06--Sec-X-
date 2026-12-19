RECIPE BOOK & MEAL PLANNER
==========================

Requirements
------------
- PHP 8.0+ with PDO MySQL enabled
- MySQL 5.7+ or MariaDB 10.3+
- Apache (XAMPP is suitable)

Install with XAMPP
------------------
1. Copy the MealPlanner folder into htdocs.
2. Start Apache and MySQL.
3. In phpMyAdmin, import database/recipe_book.sql. It creates the recipe_book database,
   seven application tables, and the nine sample recipes.
4. The default local database configuration is localhost / root / empty password.
   For different credentials, copy database/local-config.example.php to
   database/local-config.php and edit the values. Do not publish local-config.php.
5. Visit http://localhost/MealPlanner/setup.php and create the first Admin account.
   This page locks itself after the first Admin exists. Remove setup.php after setup.
6. Open http://localhost/MealPlanner/ and register as Cook, Student, or Health.
   New accounts are active immediately. Public registration cannot create Admins.

Folder guide
------------
- Model/       PDO connection and database models (all SQL is here)
- Controller/  Request validation, role checks, and form handling
- View/        Existing project screens and forms
- css/, js/, images/  Preserved frontend assets plus AJAX search
- database/    SQL setup and local configuration example

Features
--------
- Login, registration, logout, username-only Remember Me cookie, hashed passwords,
  PHP sessions, CSRF tokens, server-side role and ownership checks.
- Admin dashboard, user activation/deactivation, user deletion, recipe moderation.
- Cook recipe CRUD, favorites, filtering, serving-size scaling, and live XMLHttpRequest
  search through a PHP JSON endpoint.
- Student weekly meal plan, saved templates, shopping list, and item check-off.
- Health goals/preferences, nutrition logging, daily progress, and diet-label filtering.
- Database-backed core data; browser storage is not used as the source of truth.

Notes
-----
Diet labels describe the sample recipe ingredients and are not medical advice. Nutrition
values are entered by users and are not calculated by the application. Change database
credentials only in the local-config file. The SQL script is intended for a fresh import;
back up an existing database before importing.

Testing status
--------------
This project was assembled in an environment without PHP or a MySQL client/server.
The source was checked for leftover MySQLi calls and the JavaScript was syntax-checked,
but PHP/MySQL runtime behavior must be verified locally in XAMPP before submission.

Setup-page note
---------------
The first Admin form is served by View/setup.php. Keep this view file in place
when copying or updating the project folder.
