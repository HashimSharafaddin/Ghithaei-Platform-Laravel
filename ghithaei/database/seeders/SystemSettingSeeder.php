<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Default system settings (medical + platform).
     */
    protected function defaults(): array
    {
        return [
            [
                'setting_key'   => 'blood_sugar_min',
                'setting_value' => '70',
                'description'   => 'Minimum blood sugar (mg/dL) - target range lower bound',
            ],
            [
                'setting_key'   => 'blood_sugar_max',
                'setting_value' => '140',
                'description'   => 'Maximum blood sugar (mg/dL) - target range upper bound',
            ],
            [
                'setting_key'   => 'blood_pressure_systolic_max',
                'setting_value' => '140',
                'description'   => 'Maximum systolic blood pressure (mmHg)',
            ],
            [
                'setting_key'   => 'blood_pressure_diastolic_max',
                'setting_value' => '90',
                'description'   => 'Maximum diastolic blood pressure (mmHg)',
            ],
            [
                'setting_key'   => 'platform_email',
                'setting_value' => 'info@healthplatform.com',
                'description'   => 'Platform contact email',
            ],
            [
                'setting_key'   => 'contact_phone',
                'setting_value' => '',
                'description'   => 'Platform contact phone',
            ],
            [
                'setting_key'   => 'platform_name',
                'setting_value' => 'Health Platform',
                'description'   => 'Platform display name',
            ],
        ];
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->defaults() as $row) {
            SystemSetting::updateOrCreate(
                ['setting_key' => $row['setting_key']],
                [
                    'setting_value' => $row['setting_value'],
                    'description'   => $row['description'],
                ]
            );
        }
    }
}
