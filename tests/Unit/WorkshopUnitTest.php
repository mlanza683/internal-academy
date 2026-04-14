<?php

namespace Tests\Unit;

use App\Models\Registration;
use App\Models\User;
use App\Models\Workshop;
use App\Services\WorkshopRegistrationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkshopUnitTest extends TestCase
{
    use RefreshDatabase;

    public function test_workshop_is_full(): void
    {
        $workshop = Workshop::factory()->create([
            'capacity' => 1,
        ]);

        Registration::factory()->create([
            'workshop_id' => $workshop->id,
            'status' => 'registered',
        ]);

        $this->assertTrue($workshop->isFull());
    }

    public function test_workshop_end_time_is_correct(): void
    {
        $workshop = Workshop::factory()->create([
            'starts_at' => now()->setTime(10, 0),
            'duration_minutes' => 90,
        ]);

        $this->assertEquals(
            now()->setTime(11, 30)->format('Y-m-d H:i'),
            $workshop->endsAt()->format('Y-m-d H:i')
        );
    }

    public function test_overlap_detection(): void
    {
        $service = new WorkshopRegistrationService();

        $user = User::factory()->employee()->create();

        $workshopA = Workshop::factory()->create([
            'starts_at' => now()->addDay()->setTime(10, 0),
            'duration_minutes' => 120,
        ]);

        $workshopB = Workshop::factory()->create([
            'starts_at' => now()->addDay()->setTime(11, 0),
            'duration_minutes' => 60,
        ]);

        Registration::factory()->create([
            'user_id' => $user->id,
            'workshop_id' => $workshopA->id,
            'status' => 'registered',
        ]);

        $this->assertTrue(
            $service->hasOverlap($user, $workshopB)
        );
    }
}