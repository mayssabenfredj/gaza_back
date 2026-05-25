<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function show()
    {
        return Setting::firstOrCreate([], [
            'organization_name' => 'Hand of Goodness',
            'email' => 'handgoodness1@gmail.com',
            'phone' => '+972 56-709-0719',
            'whatsapp' => '+972 56-709-0719',
            'location' => 'Gaza, Palestine',
            'location_ar' => 'غزة، فلسطين',
        ]);
    }

    public function update(Request $request)
    {
        $settings = $this->show();
        $settings->update($request->all());
        return $settings;
    }
}
