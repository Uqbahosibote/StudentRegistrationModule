<?php

require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

$fields = [
    'admission_number' => 'Admission number',
    'first_name' => 'First name',
    'last_name' => 'Last name',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'course' => 'Course',
];
$old = array_fill_keys(array_keys($fields), '');
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $value) {
        $input = $_POST[$field] ?? '';
        $old[$field] = is_string($input) ? $input : '';
    }

    $errors = registerStudent(getConnection(), $old);

    if (!$errors) {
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
</head>
<body>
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