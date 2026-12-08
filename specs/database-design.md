## GymGlow Database Design

## 1. Users
Purpose: Stores information about registered users.

Attributes: 
 - id: INT, Primary Key, Auto Increment
 - name: VARCHAR(100), NOT NULL
 - email: VARCHAR(255), NOT NULL, UNIQUE
 - password_hash: VARCHAR(255), NIT NULL
 - created_at: TIMESTAMP, DEFAULT CURRENT_TIMESTAMP


## 2. Categories
Purpose: Stores exercise categories. 
 
Attributes: 
- id: INT, Primery Key, Auto Increment
- name: VARCHAR(100), NOT NULL, UNIQUE

## 3. Exercises
Purpose: Stores information about avaliable exercises.

Attributes:
- id: INT, Primary Key, Auto Increment
- category_id: INT, Foreign Key, NOT NULL
- name: VARCHAR(100), NOT NULL
- description: TEXT

Relationship:
- Each exercise belongs to one category.
- One category can contain multiple exercises.

## 4. Workouts
Purpose: Stores personal workout sessions.

Attributes:
- id: INT, Primary Key, Auto Increment
- user_id: INT, Foreign Key, NOT NULL
- name: VARCHAR(100), NOT NULL
- workouts_date: DATE, NOT NULL
- notes: TEXT

Relationship:
- Each workout belongs to one user.
- One user can have multiple workouts.

## 5. Workout Exercises
Purpose: Stores exercises performed during a workout and their results.

Attributes: 
- id: INT, Primary Key, Auto Increment
- workout_id: INT, Foreign Key, NOT NULL,
- exercise_id: INT, Foreign Key, NOT NULL,
- sets: INT, NOT NULL
- weight: DECIMAL(6,2), NOT NULL

## Relationship
- Each workout can contain multiple exercises. 
- Each exercise can appear in multiple workouts.

## Database Relationships 
- Users -> Workouts (One-to-Many)
- Categories -> Exercises (One-to-Many)
- Workouts -> Workout Exercises (One-to-Many)
- Exercises -> Workout Exercises (One-to-Many)
- Workouts <-> Exercises (Many-to-Many)
through Workout Exercises.

## Normalization
- User information is stored separately from workouts.
- Exercise categories are stored in a separate field. 
- Exercise can be reused in multiple workouts.
- Foreign keys connect related tables and reduce data dublication.

## Indexing 

Indexes are used to improve database searches.

Indexed attributes:
- users.email
- workouts.user_id
- exercises.category_id
- workout_exercises.workouts_id
- workout_exercises.exercise_id