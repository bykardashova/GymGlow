<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workout Details - GymGlow</title>
</head>

<body>

    <a href="/workouts">Back to My Workouts</a>

    <h1><?= htmlspecialchars($workout->name) ?></h1>

    <h2>Workout Exercises</h2>

    <?php if (empty($workoutExercises)): ?>
        <p>No exercises added yet.</p>
    <?php endif; ?>

    <?php foreach ($workoutExercises as $exercise): ?>
        <h3><?= htmlspecialchars($exercise->exercise_name) ?></h3>
        <p>Sets: <?= $exercise->sets ?></p>
        <p>Reps: <?= $exercise->reps ?></p>
        <p>Weight: <?= $exercise->weight ?> kg</p>
        <a href="/workouts/exercises/edit?id=<?= $exercise->id ?>&amp;workout_id=<?= $exercise->workout_id ?>">
            Edit
        </a>

        <form method="POST" action="/workouts/exercises/delete">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">


            <input type="hidden" name="id" value="<?= $exercise->id ?>">

            <input type="hidden" name="workout_id" value="<?= $exercise->workout_id ?>">

            <button type="submit">Delete</button>

        </form>
        <hr>
    <?php endforeach; ?>

    <h2>Add Exercise</h2>

    <?php if ($error !== null): ?>
        <p role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="/workouts/exercises/add">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="hidden" name="workout_id" value="<?= $workout->id ?>">

        <label for="exercise_id">Exercise:</label>
        <select id="exercise_id" name="exercise_id" required> //select creates a dropdown containing exercises from our database
            <option value="">Select an exercise</option> //represents each selectable exercise

            <?php foreach ($exercises as $exercise): ?>
                <option value="<?= $exercise->id ?>">
                    <?= htmlspecialchars($exercise->name) ?>
                </option>
            <?php endforeach; ?>

        </select>
        <br>

        <label for="sets">Sets:</label>
        <input type="number" id="sets" name="sets" min="1" required>
        <br>

        <label for="reps">Repetitions:</label>
        <input type="number" id="reps" name="reps" min="1" required>
        <br>

        <label for="weight">Weight (kg):</label>
        <input type="number" id="weight" name="weight"
            min="0" max="9999.99" step="0.01" required> <!-- step="0.01" - allows decimal weights -->
        <br>

        <button type="submit">Add Exercise</button>

    </form>

</body>

</html>