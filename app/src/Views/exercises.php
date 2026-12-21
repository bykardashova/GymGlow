<?php
$categoryNames = [];

foreach ($categories as $category) {
    $categoryNames[$category->id] = $category->name;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercises - GymGlow</title>
</head>
<body>

    <h1>Exercise Library</h1>

    <a href="/dashboard">Back to Dashboard</a>

    <form method="GET" action="/exercises">

        <label for="search">Search:</label>
        <input type="search" id="search" name="search"
               value="<?= htmlspecialchars($search) ?>">

        <label for="category">Category:</label>
        <select id="category" name="category">

            <option value="0">All Categories</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>"
                    <?= $categoryId === $category->id ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category->name) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit">Filter</button>

    </form>

    <?php if (empty($exercises)): ?>
        <p>No exercises found.</p>
    <?php endif; ?>

    <?php foreach ($exercises as $exercise): ?>

        <h2><?= htmlspecialchars($exercise->name) ?></h2>
        <p>Category: <?= htmlspecialchars($categoryNames[$exercise->category_id]) ?></p>
        <p><?= htmlspecialchars($exercise->description ?? '') ?></p>

        <hr>

    <?php endforeach; ?>

</body>
</html>