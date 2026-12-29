<?php
// Registration page: shows the form and saves a new student.

require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

// Field names and the labels shown on the form
$fields = [
    'admission_number' => 'Admission number',
    'first_name' => 'First name',
    'last_name' => 'Last name',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'course' => 'Course',
];
$old = array_fill_keys(array_keys($fields), ''); // values to refill the form
$errors = [];

// Runs only when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $value) {
        $input = $_POST[$field] ?? '';
        $old[$field] = is_string($input) ? $input : ''; // accept text only
    }

    $errors = registerStudent(getConnection(), $old);

    if (!$errors) {
        // Redirect so refreshing the page doesn't submit the form again
        header('Location: register.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <h1>Register Student</h1>

    <?php if (isset($_GET['success'])): ?>
        <p style="color: green">Student registered.</p>
    <?php endif; ?>

    <?php foreach ($errors as $error): ?>
        <p style="color: red"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="register.php">
        <?php foreach ($fields as $name => $label): ?>
            <p>
                <label for="<?= $name ?>"><?= $label ?></label><br>
                <?php if ($name === 'gender'): ?>
                    <select id="gender" name="gender">
                        <option value="">Choose one</option>
                        <?php foreach (['Male', 'Female'] as $option): ?>
                            <option <?= $old['gender'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input id="<?= $name ?>" name="<?= $name ?>"
                           type="<?= $name === 'date_of_birth' ? 'date' : 'text' ?>"
                           value="<?= htmlspecialchars($old[$name]) ?>">
                <?php endif; ?>
            </p>
        <?php endforeach; ?>
        <button type="submit">Register</button>
    </form>

    <p><a href="index.php">Home</a></p>
</body>
</html>