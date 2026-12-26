<?php

require_once __DIR__ . '/StudentValidator.php';

function registerStudent(PDO $pdo, array $data): array
{
    $errors = validateStudent($data);

    if ($errors) {
        return $errors;
    }

    $statement = $pdo->prepare(
        'INSERT INTO students
            (admission_number, first_name, last_name, date_of_birth, gender, course)
         VALUES (?, ?, ?, ?, ?, ?)'
    );

    try {
        $statement->execute([
            trim($data['admission_number']),
            trim($data['first_name']),
            trim($data['last_name']),
            trim($data['date_of_birth']),
            trim($data['gender']),
            trim($data['course']),
        ]);
    } catch (PDOException $e) {
        // 1062 is MySQL's code for a duplicate value
        if (($e->errorInfo[1] ?? null) === 1062) {
            return ['admission_number' => 'Admission number already exists.'];
        }

        throw $e;
    }

    return [];
}

function getStudents(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')
               ->fetchAll();
}

function getStudent(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $statement->execute([$id]);

    return $statement->fetch() ?: null;
}

function updateStudent(PDO $pdo, int $id, array $data): array
{
    $existing = getStudent($pdo, $id);

    if (!$existing) {
        return ['id' => 'Student not found.'];
    }

    // Always keep the original admission number
    $data['admission_number'] = $existing['admission_number'];

    $errors = validateStudent($data);

    if ($errors) {
        return $errors;
    }

    $statement = $pdo->prepare(
        'UPDATE students
         SET first_name = ?, last_name = ?, date_of_birth = ?, gender = ?, course = ?
         WHERE id = ?'
    );

    $statement->execute([
        trim($data['first_name']),
        trim($data['last_name']),
        trim($data['date_of_birth']),
        trim($data['gender']),
        trim($data['course']),
        $id,
    ]);

    return [];
}