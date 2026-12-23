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

        <a href="/workouts/details?id=<?= $workout->id ?>">View Workout</a>

        <a href="/workouts/edit?id=<?= $workout->id ?>">Edit</a>

        <form method="POST" action="/workouts/delete">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <input type="hidden" name="id" value="<?= $workout->id ?>">

            <button type="submit">Delete</button>

        </form>

        <hr>

    <?php endforeach; ?>

</body>

</html>