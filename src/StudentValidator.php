<?php

function validateStudent(array $data): array
{
    $errors = [];

    // Each mandatory field and its maximum length
    $fields = [
        'admission_number' => 20,
        'first_name' => 50,
        'last_name' => 50,
        'date_of_birth' => 10,
        'gender' => 6,
        'course' => 100,
    ];

    foreach ($fields as $field => $maxLength) {
        $value = trim($data[$field] ?? '');
        $label = ucfirst(str_replace('_', ' ', $field));

        if ($value === '') {
            $errors[$field] = "$label is required.";
        } elseif (mb_strlen($value) > $maxLength) {
            $errors[$field] = "$label is too long.";
        }
    }

    if (!isset($errors['date_of_birth'])) {
        $text = trim($data['date_of_birth']);
        $date = DateTime::createFromFormat('!Y-m-d', $text);

        if (!$date || $date->format('Y-m-d') !== $text) {
            $errors['date_of_birth'] = 'Date of birth is not a real date.';
        } elseif ($date >= new DateTime('today')) {
            $errors['date_of_birth'] = 'Date of birth must be in the past.';
        }
    }

    if (!isset($errors['gender'])
        && !in_array(trim($data['gender']), ['Male', 'Female'], true)) {
        $errors['gender'] = 'Gender must be Male or Female.';
    }

    return $errors;
}