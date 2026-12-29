<?php
// Student list page: shows every registered student.

require __DIR__ . '/config/database.php';
require __DIR__ . '/src/StudentRepository.php';

$students = getStudents(getConnection());
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <h1>Students</h1>

    <?php if (!$students): ?>
        <p>No students registered yet.</p>
    <?php else: ?>
        <table border="1" cellpadding="6">
            <tr>
                <th>Admission number</th>
                <th>Name</th>
                <th>Course</th>
                <th>Action</th>
            </tr>
            <?php // htmlspecialchars() stops typed text running as code ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['admission_number']) ?></td>
                    <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                    <td><?= htmlspecialchars($student['course']) ?></td>
                    <td><a href="student.php?id=<?= (int) $student['id'] ?>">View</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <p><a href="register.php">Register a student</a> | <a href="index.php">Home</a></p>
</body>
</html>