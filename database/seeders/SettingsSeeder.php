<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        Setting::updateOrCreate(['id' => 1], [
            'banner_title'          => 'New Season. New You.',
            'banner_subtitle'       => 'Explore premium fashion in Men, Women & Accessories.',
            'site_discount_percent' => 0,
        ]);
    }
}
