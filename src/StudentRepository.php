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

    $statement->execute([
        trim($data['admission_number']),
        trim($data['first_name']),
        trim($data['last_name']),
        trim($data['date_of_birth']),
        trim($data['gender']),
        trim($data['course']),
    ]);

    return [];
}