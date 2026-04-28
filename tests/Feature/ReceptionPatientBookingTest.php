<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReceptionPatientBookingTest extends TestCase
{
    use RefreshDatabase;

    protected function receptionistUser(): User
    {
        $this->seed();

        return User::query()->where('login_id', 'reception')->firstOrFail();
    }

    public function test_receptionist_can_verify_and_book(): void
    {
        $user = $this->receptionistUser();

        $response = $this->actingAs($user)->post('/receptionist/patient', [
            'decision' => 'book',
            'name' => 'Jane Walk-in',
            'health_problem' => 'Fever and sore throat',
        ]);

        $response->assertRedirect(route('receptionist.dashboard'));
        $this->assertDatabaseHas('patients', [
            'name' => 'Jane Walk-in',
            'booking_status' => Patient::STATUS_BOOKED,
        ]);
    }

    public function test_cancel_requires_call_acknowledgment(): void
    {
        $user = $this->receptionistUser();

        $response = $this->actingAs($user)->from(route('receptionist.dashboard'))->post('/receptionist/patient', [
            'decision' => 'cancel',
            'name' => 'John Walk-in',
            'health_problem' => 'Headache',
        ]);

        $response->assertSessionHasErrors('notified_patient_on_cancel');
        $this->assertDatabaseCount('patients', 0);
    }

    public function test_receptionist_can_cancel_with_acknowledgment(): void
    {
        $user = $this->receptionistUser();

        $response = $this->actingAs($user)->post('/receptionist/patient', [
            'decision' => 'cancel',
            'name' => 'John Walk-in',
            'health_problem' => 'Headache',
            'notified_patient_on_cancel' => '1',
        ]);

        $response->assertRedirect(route('receptionist.dashboard'));
        $this->assertDatabaseHas('patients', [
            'name' => 'John Walk-in',
            'booking_status' => Patient::STATUS_CANCELLED,
            'notified_patient_on_cancel' => true,
        ]);
    }
}
