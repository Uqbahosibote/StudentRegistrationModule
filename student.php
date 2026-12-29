<?php
// Details page for one student, chosen by the id in the address.

require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

$id = (int) ($_GET['id'] ?? 0); // (int) forces the id to be a number
$student = getStudent(getConnection(), $id);

if (!$student) {
    http_response_code(404); // tells the browser nothing was found
}

$labels = [
    'admission_number' => 'Admission number',
    'first_name' => 'First name',
    'last_name' => 'Last name',
    'date_of_birth' => 'Date of birth',
    'gender' => 'Gender',
    'course' => 'Course',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <h1>Student Details</h1>

    <?php if (!$student): ?>
        <p>Student not found.</p>
    <?php else: ?>
        <?php foreach ($labels as $field => $label): ?>
            <p>
                <strong><?= $label ?>:</strong>
                <?= htmlspecialchars($student[$field]) ?>
            </p>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($student): ?>
        <p><a href="edit.php?id=<?= (int) $student['id'] ?>">Edit student</a></p>
    <?php endif; ?>
    <p><a href="students.php">Back to students</a></p>
</body>
</html>