<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workshop;
use App\Services\WorkshopRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class WorkshopRegistrationController extends Controller
{
    public function __construct(
        protected WorkshopRegistrationService $registrationService
    ) {
    }

    public function store(Workshop $workshop): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $result = $this->registrationService->register($user, $workshop);

        return back()->with($result['type'], $result['message']);
    }

    public function destroy(Workshop $workshop): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $result = $this->registrationService->cancel($user, $workshop);

        return back()->with($result['type'], $result['message']);
    }
}