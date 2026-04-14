<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\User;
use App\Models\Workshop;

class WorkshopRegistrationService
{
    public function register(User $user, Workshop $workshop): array
    {
        $existing = Registration::query()
            ->where('user_id', $user->id)
            ->where('workshop_id', $workshop->id)
            ->first();

        if ($existing) {
            return [
                'type' => 'error',
                'message' => 'You are already registered for this workshop.',
            ];
        }

        if ($this->hasOverlap($user, $workshop)) {
            return [
                'type' => 'error',
                'message' => 'You cannot register for overlapping workshops.',
            ];
        }

        $isFull = $workshop->confirmedRegistrations()->count() >= $workshop->capacity;

        Registration::create([
            'user_id' => $user->id,
            'workshop_id' => $workshop->id,
            'status' => $isFull ? 'waiting_list' : 'registered',
            'registered_at' => now(),
        ]);

        return [
            'type' => 'success',
            'message' => $isFull
                ? 'You have been added to the waiting list.'
                : 'Workshop registration completed successfully.',
        ];
    }

    public function cancel(User $user, Workshop $workshop): array
    {
        $registration = Registration::query()
            ->where('user_id', $user->id)
            ->where('workshop_id', $workshop->id)
            ->first();

        if (! $registration) {
            return [
                'type' => 'error',
                'message' => 'You are not registered for this workshop.',
            ];
        }

        $wasRegistered = $registration->status === 'registered';

        $registration->delete();

        if ($wasRegistered) {
            $this->promoteNextFromWaitingList($workshop);
        }

        return [
            'type' => 'success',
            'message' => 'Registration cancelled successfully.',
        ];
    }

    public function hasOverlap(User $user, Workshop $workshop): bool
    {
        $registeredWorkshops = Workshop::query()
            ->whereHas('registrations', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->where('status', 'registered');
            })
            ->get();

        $newStart = $workshop->starts_at->copy();
        $newEnd = $workshop->starts_at->copy()->addMinutes((int) $workshop->duration_minutes);

        foreach ($registeredWorkshops as $registeredWorkshop) {
            if ($registeredWorkshop->id === $workshop->id) {
                continue;
            }

            $existingStart = $registeredWorkshop->starts_at->copy();
            $existingEnd = $registeredWorkshop->starts_at->copy()
                ->addMinutes((int) $registeredWorkshop->duration_minutes);

            if ($newStart->lt($existingEnd) && $newEnd->gt($existingStart)) {
                return true;
            }
        }

        return false;
    }

    protected function promoteNextFromWaitingList(Workshop $workshop): void
    {
        $next = Registration::query()
            ->where('workshop_id', $workshop->id)
            ->where('status', 'waiting_list')
            ->orderBy('registered_at')
            ->first();

        if ($next) {
            $next->update([
                'status' => 'registered',
            ]);
        }
    }
}