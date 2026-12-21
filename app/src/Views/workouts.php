<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Workouts - GymGlow</title>
</head>
<body>

    <h1>My Workouts</h1>

    <a href="/dashboard">Back to Dashboard</a>
    <a href="/workouts/create">Create Workout</a>

    <?php if (empty($workouts)): ?>
        <p>You haven't created any workouts yet.</p>
    <?php endif; ?>

    <?php foreach ($workouts as $workout): ?>

        <h2><?= htmlspecialchars($workout->name) ?></h2>

        <p>Date: <?= htmlspecialchars($workout->workout_date) ?></p>

        <p>Notes: <?= htmlspecialchars($workout->notes ?? '') ?></p>

        <hr>

    <?php endforeach; ?>

</body>
</html>