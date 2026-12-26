<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/StudentValidator.php';

final class StudentValidatorTest extends TestCase
{
    private array $valid = [
        'admission_number' => 'ADM001',
        'first_name' => 'Ada',
        'last_name' => 'Obi',
        'date_of_birth' => '2005-03-14',
        'gender' => 'Female',
        'course' => 'Computer Science',
    ];

    // Checks that changing one field produces an error for that field
    private function assertRejected(string $field, string $value): void
    {
        $data = $this->valid;
        $data[$field] = $value;

        $this->assertArrayHasKey($field, validateStudent($data));
    }

    public function testValidStudentHasNoErrors(): void
    {
        $this->assertSame([], validateStudent($this->valid));
    }

    public function testEveryMandatoryFieldIsRequired(): void
    {
        foreach (array_keys($this->valid) as $field) {
            $this->assertRejected($field, '');
        }
    }

    public function testSpacesOnlyAreRejected(): void
    {
        $this->assertRejected('first_name', '   ');
    }

    public function testImpossibleDateIsRejected(): void
    {
        $this->assertRejected('date_of_birth', '2005-02-30');
    }

    public function testFutureDateIsRejected(): void
    {
        $this->assertRejected('date_of_birth', '2999-01-01');
    }

    public function testUnknownGenderIsRejected(): void
    {
        $this->assertRejected('gender', 'Unknown');
    }

    public function testLongAdmissionNumberIsRejected(): void
    {
        $this->assertRejected('admission_number', str_repeat('A', 21));
    }
}