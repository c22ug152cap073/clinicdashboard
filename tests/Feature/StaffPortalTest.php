<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_receptionist_can_view_patient_records_route(): void
    {
        $this->seed();

        $user = User::query()->where('login_id', 'reception')->firstOrFail();

        $response = $this->actingAs($user)->get('/patients');

        $response->assertOk();
    }

    public function test_doctor_cannot_open_admin_dashboard(): void
    {
        $this->seed();

        $user = User::query()->where('login_id', 'doctor')->firstOrFail();

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_admin_can_open_doctor_dashboard(): void
    {
        $this->seed();

        $user = User::query()->where('login_id', 'admin')->firstOrFail();

        $response = $this->actingAs($user)->get('/doctor/dashboard');

        $response->assertOk();
    }

    public function test_each_staff_login_url_renders_the_correct_portal_form(): void
    {
        $this->get('/login/admin')
            ->assertOk()
            ->assertSee('Admin login ID')
            ->assertDontSee('Doctor login ID');

        $this->get('/login/doctor')
            ->assertOk()
            ->assertSee('Doctor login ID')
            ->assertDontSee('Admin login ID');

        $this->get('/login/receptionist')
            ->assertOk()
            ->assertSee('Receptionist login')
            ->assertSee('User ID');
    }

    public function test_logged_in_staff_can_open_another_portal_login_page(): void
    {
        $this->seed();

        $receptionist = User::query()->where('login_id', 'reception')->firstOrFail();

        $this->actingAs($receptionist)
            ->get('/login/admin')
            ->assertOk()
            ->assertSee('Administrator login', false);
    }
}
