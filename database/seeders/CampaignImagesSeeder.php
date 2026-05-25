<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\CampaignImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CampaignImagesSeeder extends Seeder
{
    public function run()
    {
        if (CampaignImage::count() > 0) {
            return;
        }

        $mapping = [
            'Home Restoration Campaign (Gaza-Made Caravans)' => [
                '/images/campaigns/home-restoration-1.jpg',
                '/images/campaigns/home-restoration-2.jpg',
            ],
            'Gaza Generations Campaign (Ajeal Gaza)' => [
                '/images/campaigns/gaza-generations-1.jpg',
                '/images/campaigns/gaza-generations-2.jpg',
            ],
            'Support for People with Disabilities Campaign' => [
                '/images/campaigns/disabilities-support-1.jpg',
                '/images/campaigns/disabilities-support-2.jpg',
            ],
            'Team Development Campaign' => [
                '/images/campaigns/team-development-1.jpg',
            ],
            'Food Parcels Campaign' => [
                '/images/campaigns/food-parcels-1.jpg',
                '/images/campaigns/food-parcels-2.jpg',
            ],
            'Iftar for Fasting People (in Ramadan)' => [
                '/images/campaigns/iftar-ramadan-1.jpg',
            ],
            'Nesmat Khair Project (Clothing Support)' => [
                '/images/campaigns/nesmat-khair-1.jpg',
            ],
            'Dignity Meal Campaign (Bread/Hot Meals)' => [
                '/images/campaigns/dignity-meal-1.jpg',
            ],
            '"Their Smile Is Our Duty" Campaign' => [
                '/images/campaigns/their-smile-1.jpg',
            ],
            'Orphan Sponsorship Program' => [
                '/images/campaigns/orphan-sponsorship-1.jpg',
            ],
            '"They Have the Right to Learn" Campaign' => [
                '/images/campaigns/right-to-learn-1.jpg',
            ],
            'A Sign of Hope (Isharat Amal) Campaign' => [
                '/images/campaigns/isharat-amal-1.jpg',
            ],
            'Water Access Campaign (Emergency Water & Well Rehabilitation)' => [
                '/images/campaigns/water-access-1.jpg',
            ],
        ];

        foreach ($mapping as $titleEn => $images) {
            $campaign = Campaign::where('title_en', $titleEn)->first();
            if (!$campaign) {
                continue;
            }

            foreach ($images as $index => $imagePath) {
                CampaignImage::create([
                    'id' => (string) Str::uuid(),
                    'campaign_id' => $campaign->id,
                    'image_path' => $imagePath,
                    'order' => $index,
                ]);
            }
        }
    }
}
