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