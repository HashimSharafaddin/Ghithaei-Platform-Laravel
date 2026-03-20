<?php

namespace App\View\Components\header;

use Closure;
use App\Models\Alert;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Component;

class NotificationDropdown extends Component
{
    /** @var string */
    public $alertsRoute;

    /** @var \Illuminate\Support\Collection */
    public $notifications;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->alertsRoute = $this->resolveAlertsRoute();
        $this->notifications = $this->resolveNotifications();
    }

    protected function resolveAlertsRoute(): string
    {
        if (Auth::guard('patient')->check()) {
            return Route::has('patient.alerts') ? route('patient.alerts') : url('/');
        }
        if (Auth::guard('admin')->check()) {
            return Route::has('admin.dashboard') ? route('admin.dashboard') : url('/');
        }
        return url('/');
    }

    protected function resolveNotifications(): Collection
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            if ($user && method_exists($user, 'notifications')) {
                return $user->unreadNotifications()->limit(20)->get();
            }
            return collect();
        }

        if (Auth::guard('patient')->check()) {
            return Alert::query()
                ->latest('id')
                ->limit(20)
                ->get()
                ->map(function (Alert $alert) {
                    return [
                        'type' => 'health_alert',
                        'title' => $alert->title ?: (translate('health_alerts') ?: 'Health Alerts'),
                        'description' => $alert->message ?: '',
                        'timeAgo' => optional($alert->created_at)->diffForHumans() ?? '',
                        'url' => Route::has('patient.alerts') ? route('patient.alerts') : url('/'),
                    ];
                });
        }

        return collect();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.header.notification-dropdown');
    }
}
