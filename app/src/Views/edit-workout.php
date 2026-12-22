<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Workout - GymGlow</title>
</head>
<body>

    <h1>Edit Workout</h1>

    <a href="/workouts">Back to My Workouts</a>

    <?php if ($error !== null): ?>
        <p role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="/workouts/edit">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <input type="hidden" name="id" value="<?= $workout->id ?>">

        <label for="name">Workout Name:</label>
        <input type="text" id="name" name="name" maxlength="100"
               value="<?= htmlspecialchars($workout->name) ?>" required>

        <br><br>

        <label for="workout_date">Date:</label>
        <input type="date" id="workout_date" name="workout_date"
               value="<?= htmlspecialchars($workout->workout_date) ?>" required>

        <br><br>

        <label for="notes">Notes:</label>
        <textarea id="notes" name="notes" maxlength="2000"><?= htmlspecialchars($workout->notes ?? '') ?></textarea>

        <br><br>

        <button type="submit">Save Changes</button>

    </form>
</body>
</html>