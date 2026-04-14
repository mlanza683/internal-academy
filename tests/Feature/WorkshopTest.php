<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopTest extends TestCase
{
    use RefreshDatabase;

    protected function createWorkshop(array $data = []): Workshop
    {
        return Workshop::factory()->create(array_merge([
            'starts_at' => now()->addDay(),
            'duration_minutes' => 60,
            'capacity' => 1,
        ], $data));
    }

    public function test_admin_can_create_workshop(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.workshops.store'), [
            'title' => 'Test Workshop',
            'description' => 'Test description',
            'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'duration_minutes' => 60,
            'capacity' => 10,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('workshops', [
            'title' => 'Test Workshop',
        ]);
    }

    public function test_employee_can_register_to_workshop(): void
    {
        $employee = User::factory()->employee()->create();
        $workshop = $this->createWorkshop();

        $this->actingAs($employee)
            ->post(route('employee.workshops.register', $workshop));

        $this->assertDatabaseHas('registrations', [
            'user_id' => $employee->id,
            'workshop_id' => $workshop->id,
            'status' => 'registered',
        ]);
    }

    public function test_full_workshop_goes_to_waiting_list(): void
    {
        $user1 = User::factory()->employee()->create();
        $user2 = User::factory()->employee()->create();

        $workshop = $this->createWorkshop([
            'capacity' => 1,
        ]);

        $this->actingAs($user1)
            ->post(route('employee.workshops.register', $workshop));

        $this->actingAs($user2)
            ->post(route('employee.workshops.register', $workshop));

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user2->id,
            'status' => 'waiting_list',
        ]);
    }

    public function test_cancelling_promotes_waiting_list_user(): void
    {
        $user1 = User::factory()->employee()->create();
        $user2 = User::factory()->employee()->create();

        $workshop = $this->createWorkshop([
            'capacity' => 1,
        ]);

        $this->actingAs($user1)
            ->post(route('employee.workshops.register', $workshop));

        $this->actingAs($user2)
            ->post(route('employee.workshops.register', $workshop));

        $this->actingAs($user1)
            ->delete(route('employee.workshops.cancel', $workshop));

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user2->id,
            'status' => 'registered',
        ]);
    }

    public function test_employee_cannot_register_to_overlapping_workshop(): void
    {
        $user = User::factory()->employee()->create();

        $workshopA = $this->createWorkshop([
            'starts_at' => now()->addDay()->setTime(10, 0),
            'duration_minutes' => 120,
        ]);

        $workshopB = $this->createWorkshop([
            'starts_at' => now()->addDay()->setTime(11, 0),
            'duration_minutes' => 60,
        ]);

        $this->actingAs($user)
            ->post(route('employee.workshops.register', $workshopA));

        $this->actingAs($user)
            ->post(route('employee.workshops.register', $workshopB));

        $this->assertDatabaseMissing('registrations', [
            'user_id' => $user->id,
            'workshop_id' => $workshopB->id,
        ]);
    }

    public function test_employee_cannot_access_admin_workshops(): void
    {
        $employee = User::factory()->employee()->create();

        $response = $this->actingAs($employee)
            ->get(route('admin.workshops.index'));

        $response->assertForbidden();
    }

    public function test_admin_cannot_access_employee_workshops(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)
            ->get(route('employee.workshops.index'));

        $response->assertForbidden();
    }

    public function test_admin_can_update_workshop(): void
    {
        $admin = User::factory()->admin()->create();

        $workshop = $this->createWorkshop([
            'title' => 'Old title',
            'description' => 'Old description',
            'duration_minutes' => 60,
            'capacity' => 10,
        ]);

        $response = $this->actingAs($admin)
            ->put(route('admin.workshops.update', $workshop), [
                'title' => 'Updated title',
                'description' => 'Updated description',
                'starts_at' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'duration_minutes' => 90,
                'capacity' => 20,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('workshops', [
            'id' => $workshop->id,
            'title' => 'Updated title',
            'description' => 'Updated description',
            'duration_minutes' => 90,
            'capacity' => 20,
        ]);
    }

    public function test_admin_can_delete_workshop(): void
    {
        $admin = User::factory()->admin()->create();

        $workshop = $this->createWorkshop();

        $response = $this->actingAs($admin)
            ->delete(route('admin.workshops.destroy', $workshop));

        $response->assertRedirect();

        $this->assertDatabaseMissing('workshops', [
            'id' => $workshop->id,
        ]);
    }

    public function test_employee_cannot_register_twice_to_the_same_workshop(): void
    {
        $employee = User::factory()->employee()->create();

        $workshop = $this->createWorkshop([
            'capacity' => 10,
        ]);

        $this->actingAs($employee)
            ->post(route('employee.workshops.register', $workshop));

        $this->actingAs($employee)
            ->post(route('employee.workshops.register', $workshop));

        $this->assertEquals(
            1,
            Registration::query()
                ->where('user_id', $employee->id)
                ->where('workshop_id', $workshop->id)
                ->count()
        );
    }
    public function test_waiting_list_is_fifo(): void
    {
        $user1 = User::factory()->employee()->create();
        $user2 = User::factory()->employee()->create();
        $user3 = User::factory()->employee()->create();

        $workshop = $this->createWorkshop([
            'capacity' => 1,
        ]);

        $this->actingAs($user1)
            ->post(route('employee.workshops.register', $workshop));

        $this->actingAs($user2)
            ->post(route('employee.workshops.register', $workshop));

        $this->actingAs($user3)
            ->post(route('employee.workshops.register', $workshop));

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user1->id,
            'workshop_id' => $workshop->id,
            'status' => 'registered',
        ]);

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user2->id,
            'workshop_id' => $workshop->id,
            'status' => 'waiting_list',
        ]);

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user3->id,
            'workshop_id' => $workshop->id,
            'status' => 'waiting_list',
        ]);

        $this->actingAs($user1)
            ->delete(route('employee.workshops.cancel', $workshop));

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user2->id,
            'workshop_id' => $workshop->id,
            'status' => 'registered',
        ]);

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user3->id,
            'workshop_id' => $workshop->id,
            'status' => 'waiting_list',
        ]);

        $this->actingAs($user2)
            ->delete(route('employee.workshops.cancel', $workshop));

        $this->assertDatabaseHas('registrations', [
            'user_id' => $user3->id,
            'workshop_id' => $workshop->id,
            'status' => 'registered',
        ]);
    }
}
