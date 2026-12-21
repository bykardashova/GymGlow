# Workout Management

## Functional Requirements
- Users can create and view their workouts.
- Each workout has a name, date and optional notes.
- Users can edit and delete their workouts.

## Security Requirements
- Users must be logged in.
- Users can only manage their own workouts.
- User input must be validated.
- Prepared statements and CSRF protection must be used.

## Acceptance Criteria
- Workouts are saved and displayed correctly.
- Invalid input is rejected.
- Users can edit and delete their own workouts.
- Other users' workouts are inaccessible.