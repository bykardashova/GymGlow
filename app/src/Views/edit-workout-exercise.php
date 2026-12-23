<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Exercise - GymGlow</title>
</head>

<body>

    <h1>Edit Exercise</h1>

    <?php if ($error !== null): ?>
        <p role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="/workouts/exercises/edit">

        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="hidden" name="id" value="<?= $exercise->id ?>"> <!-- value attribute is there for displaying saved values, so the user doesnt have to enter everything again. -->

        <input type="hidden" name="workout_id" value="<?= $exercise->workout_id ?>">

        <label for="sets">Sets:</label>
        <input type="number" id="sets" name="sets"
            min="1" value="<?= $exercise->sets ?>" required>
        <br>

        <label for="reps">Repetitions:</label>
        <input type="number" id="reps" name="reps"
            min="1" value="<?= $exercise->reps ?>" required>
        <br>

        <label for="weight">Weight (kg):</label>
        <input type="number" id="weight" name="weight"
            min="0" max="9999.99" step="0.01"
            value="<?= $exercise->weight ?>" required>
        <br>

        <button type="submit">Save Changes</button>

    </form>

    <a href="/workouts/details?id=<?= $exercise->workout_id ?>">Cancel</a>

</body>

</html>