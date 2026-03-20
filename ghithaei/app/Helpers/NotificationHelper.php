<?php

namespace App\Helpers;

use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class NotificationHelper
{
    /**
     * Get the SVG icon for a notification type
     */
    public static function getIcon($type): string
    {
        switch ($type) {
            case 'health_alert':
                return self::alertCircleIcon();
            case 'account_suspended':
                return self::xCircleIcon();
            case 'reading':
            case 'reading_alert':
                return self::clockIcon();
            case 'recommendation':
            case 'insight':
            case 'success':
                return self::checkCircleIcon();
            default:
                return self::bellIcon();
        }
    }

    /**
     * Get notification title translation key
     */
    public static function getTitleKey(string $type): string
    {
        return "notification_{$type}_title";
    }

    /**
     * Get notification description translation key
     */
    public static function getDescriptionKey(string $type): string
    {
        return "notification_{$type}_description";
    }

    /**
     * Resolved title: prefers translation; falls back to payload title.
     */
    public static function getTitle(string $type, $data = []): string
    {
        $data = self::normalizeData($data);
        $key = self::getTitleKey($type);
        $params = self::buildTitleParams($data);
        $title = translate($key, $params);

        if ($title === $key || strpos($title, 'notification_') === 0) {
            $fallback = trim((string) ($data['title'] ?? ''));
            return $fallback !== '' ? $fallback : translate('notification');
        }

        return $title;
    }

    /**
     * Format notification description with Laravel :replacements and legacy {placeholders}.
     */
    public static function formatDescription(string $type, $data): string
    {
        $data = self::normalizeData($data);
        $descriptionKey = self::getDescriptionKey($type);
        $params = self::buildDescriptionParams($data);
        $description = translate($descriptionKey, $params);

        if ($description === $descriptionKey || strpos($description, 'notification_') === 0) {
            return self::fallbackDescription($data);
        }

        foreach (self::legacyBracketReplacements($params) as $placeholder => $value) {
            $description = str_replace($placeholder, $value, $description);
        }

        return trim($description) !== '' ? $description : self::fallbackDescription($data);
    }

    /**
     * Link target for a database notification row.
     */
    public static function getRouteUrl(string $type, $data, $notification): string
    {
        $data = self::normalizeData($data);

        foreach (['url', 'action_url', 'link', 'href'] as $key) {
            if (! empty($data[$key]) && is_string($data[$key])) {
                return $data[$key];
            }
        }

        switch ($type) {
            case 'health_alert':
                return self::resolvePatientAlertsUrl();
            case 'account_suspended':
                return url('/');
            default:
                return self::resolveDefaultNotificationUrl();
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string>
     */
    private static function buildTitleParams(array $data): array
    {
        return [
            'title' => (string) ($data['title'] ?? ''),
            'status' => (string) ($data['status'] ?? ''),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string>
     */
    private static function buildDescriptionParams(array $data): array
    {
        $rawMessage = $data['message'] ?? $data['body'] ?? $data['description'] ?? '';
        $message = is_string($rawMessage)
            ? $rawMessage
            : (is_scalar($rawMessage) ? (string) $rawMessage : '');

        return [
            'message' => $message,
            'title' => (string) ($data['title'] ?? ''),
            'status' => (string) ($data['status'] ?? ''),
            'company_name' => (string) ($data['company_name'] ?? $data['client_company_name'] ?? $data['contractor_company_name'] ?? ''),
            'project_title' => (string) ($data['project_title'] ?? ''),
            'person_name' => (string) ($data['person_name'] ?? ''),
        ];
    }

    /**
     * @param  array<string, string>  $params
     * @return array<string, string>
     */
    private static function legacyBracketReplacements(array $params): array
    {
        return [
            '{message}' => $params['message'] ?? '',
            '{title}' => $params['title'] ?? '',
            '{status}' => $params['status'] ?? '',
            '{company_name}' => $params['company_name'] ?? '',
            '{project_title}' => $params['project_title'] ?? '',
            '{person_name}' => $params['person_name'] ?? '',
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private static function fallbackDescription(array $data): string
    {
        foreach (['message', 'body', 'description'] as $key) {
            if (! empty($data[$key]) && is_string($data[$key])) {
                return $data[$key];
            }
        }

        return translate('no_notifications');
    }

    private static function normalizeData($data): array
    {
        if ($data instanceof DatabaseNotification) {
            $data = $data->data;
        }

        if ($data instanceof \ArrayAccess || is_object($data)) {
            $decoded = json_decode(json_encode($data), true);

            return is_array($decoded) ? $decoded : [];
        }

        return is_array($data) ? $data : [];
    }

    private static function resolvePatientAlertsUrl(): string
    {
        if (Route::has('patient.alerts')) {
            return route('patient.alerts');
        }

        return self::resolveDefaultNotificationUrl();
    }

    private static function resolveDefaultNotificationUrl(): string
    {
        if (Auth::guard('patient')->check() && Route::has('patient.alerts')) {
            return route('patient.alerts');
        }

        if (Auth::guard('admin')->check() && Route::has('admin.dashboard')) {
            return route('admin.dashboard');
        }

        return url('/');
    }

    // Icon SVG definitions
    private static function checkCircleIcon()
    {
        return '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
    }

    private static function xCircleIcon()
    {
        return '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
    }

    private static function clockIcon()
    {
        return '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
    }

    private static function alertCircleIcon()
    {
        return '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
    }

    private static function bellIcon()
    {
        return '<svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>';
    }
}

