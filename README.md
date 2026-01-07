Task Management Application


This is a simple Task Management web application built using Laravel with Blade and Bootstrap.
I developed this project as part of a technical assignment to showcase my understanding of Laravel fundamentals, authentication, CRUD functionality, and clean application structure.
The focus of this project was to build a reliable, easy-to-understand solution while following Laravel best practices and avoiding unnecessary complexity.

Core Features-

User authentication (Register, Login, Logout)
Only authenticated users can manage tasks

Task management:
            Create a new task
            View a paginated list of own tasks
            Edit and update a task
            Delete a task

Task fields:

  Title (required)
  Description
  Status (Pending / In Progress / Completed)
  Due date 
  
 - Validation errors displayed in the UI
 - Success messages shown after create, update, and delete actions

Bonus Features:-

    Filter tasks by status using a dropdown
    
    Color-coded status badges for better visibility
    
    Responsive UI using Bootstrap

Tech Stack:-

        - Backend: Laravel
        - Frontend: Blade templates + Bootstrap
        - Database: SQLite
        - Authentication: Laravel Breeze

Setup Instructions

Follow the steps below to run the project locally:-

Clone the repository

      -  git clone https://github.com/ARJUNK7107/task-manager-laravel.git
      -  cd task-manager-laravel
      
 Install dependencies:-


       - composer install
       - npm install
       - npm run build

 Environment setup
 
            cp .env.example .env

Configure database

   This project uses SQLite for simplicity.
Create a database file:

            touch database/database.sqlite

Then update the .env file:

            DB_CONNECTION=sqlite
Generate application key

            php artisan key:generate
            
 Run migrations
 
        php artisan migrate

 Serve the application
   
     php artisan serve
     Update the .env file with your database credentials.

 Design Decisions

Each task is linked to a user using Eloquent relationships so that tasks belong to the logged-in user.

All task operations (view, edit, update, delete) are restricted to the authenticated user to avoid unauthorized access.

Laravel’s built-in validation was used in controllers to keep the logic simple and readable.

Bootstrap was chosen for the UI to quickly build a clean and responsive interface without spending too much time on custom styling.

Filtering and searching were handled using normal form submissions instead of AJAX to keep the implementation simple and stable.




 Versions Used:-
 
        - Laravel: 12.x
        - SQLite: Default Laravel SQLite driver
