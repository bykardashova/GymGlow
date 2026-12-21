<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - GymGlow</title>
</head>
<body>

    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>

    <p>This is your personal GymGlow dashboard.</p>
<a href="/exercises">Exercise Library</a>
<a href="/workouts">My Workouts</a>
    <form method="POST" action="/logout">

    <input type="hidden" name="csrf_token"
           value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

    <button type="submit">Logout</button>
</form>
</body>
</html>