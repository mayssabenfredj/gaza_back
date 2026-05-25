<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            PermissionsSeeder::class,
            RolesSeeder::class,
            AdminSeeder::class,
            SettingsSeeder::class,
            TeamMembersSeeder::class,
            GallerySeeder::class,
            CampaignSeeder::class,
            CampaignImagesSeeder::class,
            PartnersSeeder::class,
        ]);
    }
}
