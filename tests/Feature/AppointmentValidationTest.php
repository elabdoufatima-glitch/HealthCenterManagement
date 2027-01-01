<?php

namespace Tests\Feature;

use Tests\TestCase;

class AppointmentValidationTest extends TestCase
{
    public function test_reason_is_required(): void
    {
        $response = $this->postJson('/appointments', [
            'doctor_id' => 5,
            'date' => '2027-01-15',
            'time' => '14:30',
            'reason' => '',
        ]);

        $response->assertUnprocessable();

        $response->assertJsonValidationErrors([
            'reason'
        ]);
    }
}