<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        Setting::firstOrCreate([], [
            'organization_name' => 'Hand of Goodness',
            'email' => 'handgoodness1@gmail.com',
            'phone' => '+972 56-709-0719',
            'whatsapp' => '+972 56-709-0719',
            'location' => 'Gaza, Palestine',
            'location_ar' => 'غزة، فلسطين',
            'website' => 'https://handofgoodness.org',
            'facebook' => 'https://facebook.com/handofgoodness',
            'instagram' => 'https://instagram.com/handofgoodness',
            'twitter' => null,
            'linkedin' => null,
            'youtube' => null,
            'tiktok' => null,
        ]);
    }
}
