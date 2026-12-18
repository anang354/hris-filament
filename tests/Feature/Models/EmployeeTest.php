<?php

namespace Tests\Feature\Models;

use App\Models\Employee;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    public function test_phone_fields_with_leading_zero_are_normalized_before_persistence(): void
    {
        $employee = new Employee([
            'phone' => '0813',
            'emergency_contact_phone' => '0813',
        ]);

        $this->assertSame('62813', $employee->getAttributes()['phone']);
        $this->assertSame('62813', $employee->getAttributes()['emergency_contact_phone']);
    }
}
