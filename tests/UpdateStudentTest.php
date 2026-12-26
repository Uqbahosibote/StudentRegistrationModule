<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/StudentRepository.php';

final class UpdateStudentTest extends TestCase
{
    private PDO $pdo;
    private int $id;

    private array $student = [
        'admission_number' => 'TEST-ONLY-001',
        'first_name' => 'Ada',
        'last_name' => 'Obi',
        'date_of_birth' => '2005-03-14',
        'gender' => 'Female',
        'course' => 'Computer Science',
    ];

    // Runs before each test: save a practice student
    protected function setUp(): void
    {
        $this->pdo = getConnection();
        $this->pdo->beginTransaction();
        registerStudent($this->pdo, $this->student);
        $this->id = (int) $this->pdo->lastInsertId();
    }

    // Runs after each test: undo everything
    protected function tearDown(): void
    {
        $this->pdo->rollBack();
    }

    public function testStudentDetailsCanBeUpdated(): void
    {
        $this->student['course'] = 'Economics';

        $this->assertSame([], updateStudent($this->pdo, $this->id, $this->student));
        $this->assertSame('Economics', getStudent($this->pdo, $this->id)['course']);
    }

    public function testAdmissionNumberCannotBeChanged(): void
    {
        $this->student['admission_number'] = 'CHANGED-999';

        $this->assertSame([], updateStudent($this->pdo, $this->id, $this->student));
        $this->assertSame('TEST-ONLY-001', getStudent($this->pdo, $this->id)['admission_number']);
    }

    public function testInvalidUpdateIsNotSaved(): void
    {
        $this->student['first_name'] = '';

        $this->assertArrayHasKey('first_name', updateStudent($this->pdo, $this->id, $this->student));
        $this->assertSame('Ada', getStudent($this->pdo, $this->id)['first_name']);
    }

    public function testUpdatingUnknownStudentFails(): void
    {
        $this->assertArrayHasKey('id', updateStudent($this->pdo, 0, $this->student));
    }
}