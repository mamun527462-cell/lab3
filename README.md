Routine Management System

A Routine Management System built with Laravel 10 that allows teachers to manage and maintain their own class routines efficiently. The system focuses on simplicity, role-based access (teachers only), and easy routine management.

📌 Project Overview

The Routine Management System is designed to help teachers:

Create and manage class routines

View and update their own class schedules

Maintain routines securely with teacher-only access

Each teacher can only manage their own classes, ensuring data privacy and clarity.

🛠️ Tech Stack

Backend Framework: Laravel 10 (PHP)

Database: MySQL (or any Laravel-supported database)

Frontend: Blade Templates (HTML, CSS, Bootstrap)

Authentication: Laravel Auth (Teacher-based access)

✨ Features

Teacher authentication (login/logout)

Teacher-specific class routine management

Create, update, and delete routines

Clean and simple user interface

Secure access (teachers can manage only their own classes)

⚙️ System Requirements

Before running the project, make sure you have the following installed:

PHP >= 8.1

Composer

Laravel 10

MySQL

Node.js & NPM (optional, for frontend assets)

XAMPP / WAMP / Laragon (for local server)

🚀 How to Run This Project

Follow the steps below to set up and run the project locally:
git clone https://github.com/mamun527462-cell/lab3/tree/main
cd Routine-Management-System
composer install
cp .env.example .env
DB_DATABASE=routine_management
DB_USERNAME=root
DB_PASSWORD=
php artisan key:generate


7️⃣ Run Migrations
php artisan migrate
 8.Start the Development Server\
 php artisan serve


 

php artisan serve

Open your browser and visit:
http://127.0.0.1:8000


User Roles
Teacher

Can log in

Can create, update, and manage their own class routines

Cannot access other teachers' routines

 Project Structure (Basic)
 Routine Management System/
├── app/
├── database/
├── resources/
│   └── views/
├── routes/
├── public/
├── .env
├── composer.json
└── README.md

Testing

To run tests (if available):

php artisan test
