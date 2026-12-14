<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - GymGlow</title>
</head>
<body>
    <h1>Create an Account</h1>
  <?php if ($error !== null): ?>
    <p role="alert"><?= htmlspecialchars($error) ?></p>
    <!-- htmlspecialchars protects against XSS attacks. -->
<?php endif; ?>
    <form method="POST" action="/register"
        <input type="hidden" name="csrf_token" 
        value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
        <br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        <br>
        <label for="password">Password:</label>
       <input type="password" id="password" name="password" minlength="8" required>
        <br>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="/login">Login here</a>.</p>
</body>
</html>