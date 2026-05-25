<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

/**
 * Default partners previously hardcoded in the public site (impact section).
 * Logo path points to the site’s public asset; replace with real logos via the dashboard if needed.
 */
class PartnersSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'name_en' => 'Uplift Palestine Movement',
                'name_ar' => 'حركة نهضة فلسطين',
                'website_url' => null,
                'logo_path' => '/images/logo.png',
                'images' => [],
                'order' => 0,
                'is_active' => true,
            ],
            [
                'name_en' => 'Tahreek-e-Azadi Palestine',
                'name_ar' => 'تحريك آزادي فلسطين',
                'website_url' => null,
                'logo_path' => '/images/logo.png',
                'images' => [],
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name_en' => 'World Central Kitchen',
                'name_ar' => 'مطبخ العالم المركزي',
                'website_url' => 'https://wck.org',
                'logo_path' => '/images/logo.png',
                'images' => [],
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name_en' => 'Kaar E Falah',
                'name_ar' => 'كار إي فالاح',
                'website_url' => null,
                'logo_path' => '/images/logo.png',
                'images' => [],
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name_en' => 'Sobia Mumtaz Welfare Foundation',
                'name_ar' => 'مؤسسة صوبيا ممتاز الخيرية',
                'website_url' => null,
                'logo_path' => '/images/logo.png',
                'images' => [],
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($rows as $data) {
            Partner::updateOrCreate(
                [
                    'name_en' => $data['name_en'],
                ],
                [
                    'name_ar' => $data['name_ar'],
                    'website_url' => $data['website_url'],
                    'logo_path' => $data['logo_path'],
                    'images' => $data['images'],
                    'order' => $data['order'],
                    'is_active' => $data['is_active'],
                ]
            );
        }
    }
}
