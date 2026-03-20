<?php

namespace App\View\Components\header;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

class UserDropdown extends Component
{
    /** @var string|null */
    public $userName;

    /** @var string|null */
    public $userEmail;

    /** @var string|null */
    public $userAvatar;

    /** @var string */
    public $profileRoute;

    /** @var string */
    public $logoutRoute;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        // If both guards are authenticated (possible in same browser),
        // prefer the guard that matches the current section (admin vs patient).
        $guard = $this->resolveGuard();
        $user = $guard ? Auth::guard($guard)->user() : null;

        $this->userName = $user?->name ?? $user?->email ?? null;
        $this->userEmail = $user?->email ?? null;
        $this->userAvatar = $this->resolveAvatar($user);
        $this->profileRoute = $this->resolveProfileRoute($guard);
        $this->logoutRoute = $this->resolveLogoutRoute($guard);
    }

    protected function resolveGuard(): ?string
    {
        $isAdminPath = request()->is('admin', 'admin/*');
        $isPatientPath = request()->is('patient', 'patient/*');

        if ($isPatientPath && Auth::guard('patient')->check()) {
            return 'patient';
        }
        if ($isAdminPath && Auth::guard('admin')->check()) {
            return 'admin';
        }

        // Fallback (legacy behavior): prefer admin if present, else patient.
        if (Auth::guard('admin')->check()) {
            return 'admin';
        }
        if (Auth::guard('patient')->check()) {
            return 'patient';
        }
        return null;
    }

    protected function resolveAvatar($user): ?string
    {
        if (!$user) {
            return null;
        }
        if (isset($user->avatar_url) && $user->avatar_url) {
            return $user->avatar_url;
        }
        if (isset($user->profile->avatar_url) && $user->profile->avatar_url) {
            return $user->profile->avatar_url;
        }
        return null;
    }

    protected function resolveProfileRoute(?string $guard): string
    {
        if ($guard === 'admin' && Route::has('admin.profile.index')) {
            return route('admin.profile.index');
        }

        // Patient: profile edit route exists.
        if ($guard === 'patient' && Route::has('patient.profile.edit')) {
            return route('patient.profile.edit');
        }

        // Fallbacks
        if ($guard === 'admin' && Route::has('admin.system-settings.index')) {
            return route('admin.system-settings.index');
        }
        if ($guard === 'admin' && Route::has('admin.dashboard')) {
            return route('admin.dashboard');
        }
        if ($guard === 'patient' && Route::has('patient.dashboard')) {
            return route('patient.dashboard');
        }
        return url('/');
    }

    protected function resolveLogoutRoute(?string $guard): string
    {
        if ($guard === 'admin' && Route::has('admin.logout')) {
            return route('admin.logout');
        }
        if ($guard === 'patient' && Route::has('patient.logout')) {
            return route('patient.logout');
        }
        return url('/');
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render() // Keep PHP 7.2 compatibility
    {
        return view('components.header.user-dropdown');
    }
}
