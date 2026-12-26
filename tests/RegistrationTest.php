<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/StudentRepository.php';

final class RegistrationTest extends TestCase
{
    private PDO $pdo;

    private array $student = [
        'admission_number' => 'TEST-ONLY-001',
        'first_name' => 'Ada',
        'last_name' => 'Obi',
        'date_of_birth' => '2005-03-14',
        'gender' => 'Female',
        'course' => 'Computer Science',
    ];

    protected function setUp(): void
    {
        $this->pdo = getConnection();
        $this->pdo->beginTransaction();
    }

    protected function tearDown(): void
    {
        $this->pdo->rollBack(); // undo anything the test saved
    }

    private function countSaved(): int
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM students WHERE admission_number = ?'
        );
        $statement->execute([$this->student['admission_number']]);

        return (int) $statement->fetchColumn();
    }

    public function testValidStudentIsSaved(): void
    {
        $this->assertSame([], registerStudent($this->pdo, $this->student));
        $this->assertSame(1, $this->countSaved());
    }

    public function testInvalidStudentIsNotSaved(): void
    {
        $this->student['first_name'] = '';

        $this->assertArrayHasKey('first_name', registerStudent($this->pdo, $this->student));
        $this->assertSame(0, $this->countSaved());
    }

    public function testDuplicateAdmissionNumberIsRejected(): void
    {
        $this->assertSame([], registerStudent($this->pdo, $this->student));
        $this->assertArrayHasKey('admission_number', registerStudent($this->pdo, $this->student));
        $this->assertSame(1, $this->countSaved());
    }

    public function testDuplicateIsRejectedDespiteCaseAndSpaces(): void
    {
        registerStudent($this->pdo, $this->student);
        $this->student['admission_number'] = '  test-only-001  ';

        $this->assertArrayHasKey('admission_number', registerStudent($this->pdo, $this->student));
    }

    public function testRegisteredStudentCanBeRetrieved(): void
    {
        registerStudent($this->pdo, $this->student);
        $id = (int) $this->pdo->lastInsertId();

        $saved = getStudent($this->pdo, $id);

        $this->assertSame('TEST-ONLY-001', $saved['admission_number']);
        $this->assertSame('Ada', $saved['first_name']);
    }

    public function testUnknownStudentReturnsNull(): void
    {
        $this->assertNull(getStudent($this->pdo, 0));
    }

    public function testStudentListIncludesRegisteredStudent(): void
    {
        registerStudent($this->pdo, $this->student);

        $numbers = array_column(getStudents($this->pdo), 'admission_number');

        $this->assertContains('TEST-ONLY-001', $numbers);
    }
}