<?php

namespace Tests\Unit;

use App\Services\Data;
use PHPUnit\Framework\TestCase;

class DataTest extends TestCase
{
    public function test_students_data_can_be_loaded(): void
    {
        $students = Data::students();

        $this->assertNotEmpty($students);
        $this->assertSame('Sok Dara', $students[0]['name']);
    }

    public function test_find_student_returns_matching_record(): void
    {
        $student = Data::findStudent(2);

        $this->assertNotNull($student);
        $this->assertSame('Sok Pisey', $student['name']);
    }
}
