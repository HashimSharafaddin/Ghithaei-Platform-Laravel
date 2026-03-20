<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    /** @var array Medical criteria keys used for health reading evaluation */
    protected array $medicalKeys = [
        'blood_sugar_min' => ['label_key' => 'blood_sugar_min', 'type' => 'number'],
        'blood_sugar_max' => ['label_key' => 'blood_sugar_max', 'type' => 'number'],
        'blood_pressure_systolic_max' => ['label_key' => 'blood_pressure_systolic_max', 'type' => 'number'],
        'blood_pressure_diastolic_max' => ['label_key' => 'blood_pressure_diastolic_max', 'type' => 'number'],
    ];

    /** @var array Platform / contact keys */
    protected array $platformKeys = [
        'platform_email' => ['label_key' => 'contact_email', 'type' => 'email'],
        'contact_phone' => ['label_key' => 'contact_phone', 'type' => 'text'],
        'platform_name' => ['label_key' => 'platform_name', 'type' => 'text'],
    ];

    public function index()
    {
        $allKeys = array_merge($this->medicalKeys, $this->platformKeys);
        $settings = SystemSetting::whereIn('setting_key', array_keys($allKeys))->pluck('setting_value', 'setting_key');
        foreach (array_keys($allKeys) as $key) {
            if (!isset($settings[$key])) {
                $settings[$key] = $this->getDefaultValue($key);
            }
        }
        return view('admin-views.pages.system-settings.index', [
            'title' => translate('system_settings') ?: 'System Settings',
            'settings' => $settings,
            'medicalKeys' => $this->medicalKeys,
            'platformKeys' => $this->platformKeys,
        ]);
    }

    protected function getDefaultValue(string $key): string
    {
        $defaults = [
            'blood_sugar_min' => '70',
            'blood_sugar_max' => '140',
            'blood_pressure_systolic_max' => '140',
            'blood_pressure_diastolic_max' => '90',
            'platform_email' => 'info@healthplatform.com',
            'contact_phone' => '',
            'platform_name' => 'Health Platform',
        ];
        return $defaults[$key] ?? '';
    }

    public function update(Request $request)
    {
        $allKeys = array_merge($this->medicalKeys, $this->platformKeys);
        foreach (array_keys($allKeys) as $key) {
            $value = $request->input('settings.' . $key);
            SystemSetting::updateOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $value !== null ? (string) $value : '']
            );
        }
        return redirect()->route('admin.system-settings.index')->with('success', translate('saved_successfully') ?: 'Saved successfully.');
    }
}
