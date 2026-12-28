<?php

/**
 * All database work for students: register, list, view and update.
 * Values are sent through prepared statements (?) to prevent SQL injection.
 */

require_once __DIR__ . '/StudentValidator.php';

/**
 * Saves a new student. Returns an empty list on success, otherwise the errors.
 */
function registerStudent(PDO $pdo, array $data): array
{
    $errors = validateStudent($data);

    // Stop before touching the database if the input is invalid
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

        // Any other database problem should not be hidden
        throw $e;
    }

    return [];
}

/**
 * Returns all students, sorted by last name and then first name.
 */
function getStudents(PDO $pdo): array
{
    return $pdo->query('SELECT * FROM students ORDER BY last_name, first_name')
               ->fetchAll();
}

/**
 * Returns one student by id, or null if there is no match.
 */
function getStudent(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare('SELECT * FROM students WHERE id = ?');
    $statement->execute([$id]);

    return $statement->fetch() ?: null;
}

/**
 * Updates a student. Returns an empty list on success, otherwise the errors.
 */
function updateStudent(PDO $pdo, int $id, array $data): array
{
    $existing = getStudent($pdo, $id);

    if (!$existing) {
        return ['id' => 'Student not found.'];
    }

    // Business rule: the admission number never changes after registration
    $data['admission_number'] = $existing['admission_number'];

    // Same rules as registration
    $errors = validateStudent($data);

    if ($errors) {
        return $errors;
    }

    // admission_number is deliberately left out of this query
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