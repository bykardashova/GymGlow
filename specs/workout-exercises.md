# Workout Exercises

## Functional Requirements
- Users can view exercises within their workouts.
- Users can select exercises from the exercise library.
- Users can record sets, repetitions and weight.
- Users can edit and remove recorded exercises.

## Security Requirements
- Users can only manage exercises in their own workouts.
- Input must be validated on the server.
- Prepared statements and CSRF protection must be used.

## Acceptance Criteria
- Exercises are connected to the correct workout.
- Sets and repetitions must be positive numbers.
- Weight cannot be negative.
- Users can add, edit and remove workout exercises.
- Other users cannot modify private workout data.