# GymGlow
  GymGlow is a personal workout tracking web application developed for the Web Development 1 course.

  ## Purpose
  The application helps users organize their gym workouts, record exercises and track their fitness progress.

  ## Technologies
  - PHP
  - MariaDB
  - HTML and CSS
  - Bootstrap 
  - JavaScript
  - Docker
  - Contentful

  ## Running the Application
  1. Open Docker Desktop.
  2. Run 'docker compose up -d'.
  3. Open http://localhost:8081.

  phpMyAdmin: http://localhost:8082

## Database Setup
The database structure is created using SQL migration. 
All migration files are located in app/migrations.

  To set up an empty database:
  1. Start Docker.
  2. Open phpMyAdmin at http://localhost:8082
  3. Select the gymglow database.
  4. Import the SQL files in numerical order (001-007).

Files 001-005 created the database tables.
Files 006-007 insert the initial categories and exercises.

Each file should only be imported once.