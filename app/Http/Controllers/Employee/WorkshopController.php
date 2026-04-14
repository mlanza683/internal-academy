<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workshop;
use App\Services\WorkshopRegistrationService;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WorkshopController extends Controller
{
    public function __construct(
        protected WorkshopRegistrationService $registrationService
    ) {}

    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        $registrations = $user->registrations()
            ->with('workshop')
            ->get();

        $totalRegistrations = $registrations->count();
        $confirmedRegistrations = $registrations->where('status', 'registered')->count();
        $waitingListRegistrations = $registrations->where('status', 'waiting_list')->count();

        $nextWorkshopRegistration = $registrations
            ->where('status', 'registered')
            ->filter(fn($registration) => $registration->workshop && $registration->workshop->starts_at > now())
            ->sortBy(fn($registration) => $registration->workshop->starts_at)
            ->first();

        return \Inertia\Inertia::render('Employee/Dashboard/Index', [
            'stats' => [
                'total_registrations' => $totalRegistrations,
                'confirmed_registrations' => $confirmedRegistrations,
                'waiting_list_registrations' => $waitingListRegistrations,
                'next_workshop' => $nextWorkshopRegistration ? [
                    'title' => $nextWorkshopRegistration->workshop->title,
                    'description' => $nextWorkshopRegistration->workshop->description,
                    'starts_at' => $nextWorkshopRegistration->workshop->starts_at?->format('Y-m-d H:i:s'),
                    'duration_minutes' => $nextWorkshopRegistration->workshop->duration_minutes,
                    'status' => $nextWorkshopRegistration->status,
                ] : null,
            ],
        ]);
    }

    public function index(): Response
    {
        /** @var User $user */
        $user = Auth::user();

        $workshops = Workshop::query()
            ->where('starts_at', '>', now())
            ->with(['registrations' => fn($query) => $query->where('user_id', $user->id)])
            ->withCount([
                'confirmedRegistrations as confirmed_count',
                'waitingListRegistrations as waiting_count',
            ])
            ->orderBy('starts_at')
            ->get()
            ->map(function (Workshop $workshop) use ($user) {
                $userRegistration = $workshop->registrations->first();
                $status = $userRegistration?->status ?? 'not_registered';

                return [
                    'id' => $workshop->id,
                    'title' => $workshop->title,
                    'description' => $workshop->description,
                    'starts_at' => $workshop->starts_at?->format('Y-m-d H:i:s'),
                    'duration_minutes' => $workshop->duration_minutes,
                    'capacity' => $workshop->capacity,
                    'confirmed_count' => $workshop->confirmed_count,
                    'waiting_count' => $workshop->waiting_count,
                    'available_seats' => max(0, $workshop->capacity - $workshop->confirmed_count),
                    'is_full' => $workshop->confirmed_count >= $workshop->capacity,
                    'is_overlapping' => $status === 'not_registered'
                        ? $this->registrationService->hasOverlap($user, $workshop)
                        : false,
                    'status' => $status,
                ];
            });

        return Inertia::render('Employee/Workshops/Index', [
            'workshops' => $workshops,
        ]);
    }
}
