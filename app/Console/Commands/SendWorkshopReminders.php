<?php

namespace App\Console\Commands;

use App\Models\Workshop;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendWorkshopReminders extends Command
{
    protected $signature = 'academy:remind';

    protected $description = 'Send reminders for tomorrow workshops';

    public function handle(): int
    {
        $tomorrowStart = now()->addDay()->startOfDay();
        $tomorrowEnd = now()->addDay()->endOfDay();

        $workshops = Workshop::query()
            ->whereBetween('starts_at', [$tomorrowStart, $tomorrowEnd])
            ->with(['registrations.user'])
            ->get();

        foreach ($workshops as $workshop) {
            foreach ($workshop->registrations->where('status', 'registered') as $registration) {

                $user = $registration->user;

                // Simulazione email
                Log::info("Reminder sent to {$user->email} for workshop {$workshop->title}");

                $this->info("Reminder sent to {$user->email}");
            }
        }

        $this->info('All reminders processed.');

        return self::SUCCESS;
    }
}