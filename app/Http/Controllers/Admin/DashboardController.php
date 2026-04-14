<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\Workshop;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $totalWorkshops = Workshop::count();

        $totalConfirmedRegistrations = Registration::query()
            ->where('status', 'registered')
            ->count();

        $totalWaitingListRegistrations = Registration::query()
            ->where('status', 'waiting_list')
            ->count();

        $mostPopularWorkshop = Workshop::query()
            ->withCount([
                'confirmedRegistrations as confirmed_count',
                'waitingListRegistrations as waiting_count',
            ])
            ->orderByDesc('confirmed_count')
            ->orderByDesc('waiting_count')
            ->first();

        return Inertia::render('Admin/Dashboard/Index', [
            'stats' => [
                'total_workshops' => $totalWorkshops,
                'total_confirmed_registrations' => $totalConfirmedRegistrations,
                'total_waiting_list_registrations' => $totalWaitingListRegistrations,
                'most_popular_workshop' => $mostPopularWorkshop ? [
                    'id' => $mostPopularWorkshop->id,
                    'title' => $mostPopularWorkshop->title,
                    'description' => $mostPopularWorkshop->description,
                    'starts_at' => $mostPopularWorkshop->starts_at?->format('Y-m-d H:i:s'),
                    'duration_minutes' => $mostPopularWorkshop->duration_minutes,
                    'capacity' => $mostPopularWorkshop->capacity,
                    'confirmed_count' => $mostPopularWorkshop->confirmed_count,
                    'waiting_count' => $mostPopularWorkshop->waiting_count,
                ] : null,
            ],
        ]);
    }
}