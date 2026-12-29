<?php // Welcome page: introduces the portal and links to the main actions. ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome | Student Portal</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>

    <header class="hero">
        <h1>Every student, on record 🎓</h1>
        <p>Register new students, find their details and keep them up to date.</p>
        <a class="button" href="register.php">Register a student</a>
        <a class="button secondary" href="students.php">View students</a>
    </header>

    <div class="tiles">
        <div class="tile"><h2>📝 Register</h2><p>Add a student in one simple form.</p></div>
        <div class="tile"><h2>🔍 View</h2><p>See the list and open any record.</p></div>
        <div class="tile"><h2>✏️ Update</h2><p>Correct or change details anytime.</p></div>
    </div>
</body>
</html>