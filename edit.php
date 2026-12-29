<?php
// Edit page: loads a student into a form and saves the changes.

require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

$pdo = getConnection();
$id = (int) ($_GET['id'] ?? 0);
$student = getStudent($pdo, $id);

// Nothing to edit if the student doesn't exist
if (!$student) {
    http_response_code(404);
    exit('Student not found.');
}

// Admission number is left out because it cannot be edited
$labels = [
    'first_name' => 'First name',
    'last_name' => 'Last name',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'course' => 'Course',
];
$errors = [];

// Runs only when the changes are submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($labels as $field => $label) {
        $input = $_POST[$field] ?? '';
        $student[$field] = is_string($input) ? $input : '';
    }

    $errors = updateStudent($pdo, $id, $student);

    if (!$errors) {
        header("Location: student.php?id=$id");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <h1>Edit Student</h1>
    <p>Admission number: <?= htmlspecialchars($student['admission_number']) ?></p>

    <?php foreach ($errors as $error): ?>
        <p style="color: red"><?= htmlspecialchars($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="edit.php?id=<?= $id ?>">
        <?php foreach ($labels as $name => $label): ?>
            <p>
                <label for="<?= $name ?>"><?= $label ?></label><br>
                <?php if ($name === 'gender'): ?>
                    <select id="gender" name="gender">
                        <?php foreach (['Male', 'Female'] as $option): ?>
                            <option <?= $student['gender'] === $option ? 'selected' : '' ?>><?= $option ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input id="<?= $name ?>" name="<?= $name ?>"
                           type="<?= $name === 'date_of_birth' ? 'date' : 'text' ?>"
                           value="<?= htmlspecialchars($student[$name]) ?>">
                <?php endif; ?>
            </p>
        <?php endforeach; ?>
        <button type="submit">Save changes</button>
    </form>

    <p><a href="student.php?id=<?= $id ?>">Cancel</a></p>
</body>
</html>