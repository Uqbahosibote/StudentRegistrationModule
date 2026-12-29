<?php // Welcome page with links to the main actions. ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome | Student Registration</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <p class="date"><?= date('l, d F Y') ?></p>
    <h1>Welcome to Student Registration</h1>
    <p>Keep every student record accurate and easy to find.</p>

    <div class="actions">
        <a class="button" href="register.php">Register a student</a>
        <a class="button secondary" href="students.php">View students</a>
    </div>

    <h2>How it works</h2>
    <ol class="steps">
        <li><strong>Register</strong> a student with their admission number and details.</li>
        <li><strong>Find</strong> the student in the list and open their record.</li>
        <li><strong>Update</strong> their details when something changes.</li>
    </ol>
</body>
</html>