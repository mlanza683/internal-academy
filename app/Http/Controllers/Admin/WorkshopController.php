<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkshopRequest;
use App\Http\Requests\UpdateWorkshopRequest;
use App\Models\Workshop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class WorkshopController extends Controller
{
    public function index(): Response
    {
        $workshops = Workshop::query()
            ->withCount([
                'confirmedRegistrations as confirmed_count',
                'waitingListRegistrations as waiting_count',
            ])
            ->latest('starts_at')
            ->get()
            ->map(fn (Workshop $workshop) => [
                'id' => $workshop->id,
                'title' => $workshop->title,
                'description' => $workshop->description,
                'starts_at' => $workshop->starts_at?->format('Y-m-d H:i:s'),
                'duration_minutes' => $workshop->duration_minutes,
                'capacity' => $workshop->capacity,
                'confirmed_count' => $workshop->confirmed_count,
                'waiting_count' => $workshop->waiting_count,
                'available_seats' => max(0, $workshop->capacity - $workshop->confirmed_count),
            ]);

        return Inertia::render('Admin/Workshops/Index', [
            'workshops' => $workshops,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Workshops/Create');
    }

    public function store(StoreWorkshopRequest $request): RedirectResponse
    {
        Workshop::create([
            'title' => $request->string('title')->toString(),
            'description' => $request->string('description')->toString(),
            'starts_at' => $request->date('starts_at'),
            'duration_minutes' => (int) $request->input('duration_minutes'),
            'capacity' => (int) $request->input('capacity'),
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('admin.workshops.index')
            ->with('success', 'Workshop created successfully.');
    }

    public function edit(Workshop $workshop): Response
    {
        return Inertia::render('Admin/Workshops/Edit', [
            'workshop' => [
                'id' => $workshop->id,
                'title' => $workshop->title,
                'description' => $workshop->description,
                'starts_at' => $workshop->starts_at?->format('Y-m-d\TH:i'),
                'duration_minutes' => $workshop->duration_minutes,
                'capacity' => $workshop->capacity,
            ],
        ]);
    }

    public function update(UpdateWorkshopRequest $request, Workshop $workshop): RedirectResponse
    {
        $workshop->update([
            'title' => $request->string('title')->toString(),
            'description' => $request->string('description')->toString(),
            'starts_at' => $request->date('starts_at'),
            'duration_minutes' => (int) $request->input('duration_minutes'),
            'capacity' => (int) $request->input('capacity'),
        ]);

        return redirect()
            ->route('admin.workshops.index')
            ->with('success', 'Workshop updated successfully.');
    }

    public function destroy(Workshop $workshop): RedirectResponse
    {
        $workshop->delete();

        return redirect()
            ->route('admin.workshops.index')
            ->with('success', 'Workshop deleted successfully.');
    }
}