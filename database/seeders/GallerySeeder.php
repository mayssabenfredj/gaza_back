<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GallerySeeder extends Seeder
{
    public function run()
    {
        if (Gallery::count() > 0) {
            return;
        }

        $items = [
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/m8gis8gcTIY', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 1],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/9BxqpVrFoYk', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 2],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/Gaormonh7l0', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 3],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/RG18JGMT_zY', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 4],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/mffsIHpQsoY', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 5],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/OdF8j2UJgzc', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 6],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/ZV8AYiXpVDU', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 7],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/a9qngKdXClg', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 8],
            ['media_type' => 'VIDEO', 'url' => 'https://youtu.be/LkQZ9qAuOBM', 'title_en' => null, 'title_ar' => null, 'description_en' => null, 'description_ar' => null, 'order' => 9],
            ['media_type' => 'IMAGE', 'url' => '/images/gallery/aid-distribution.jpg', 'title_en' => 'Aid Distribution', 'title_ar' => 'توزيع المساعدات', 'description_en' => null, 'description_ar' => null, 'order' => 10],
            ['media_type' => 'IMAGE', 'url' => '/images/gallery/food-packages.jpg', 'title_en' => 'Food Packages', 'title_ar' => 'طرود غذائية', 'description_en' => null, 'description_ar' => null, 'order' => 11],
            ['media_type' => 'IMAGE', 'url' => '/images/gallery/water-distribution.jpg', 'title_en' => 'Water Distribution', 'title_ar' => 'توزيع المياه', 'description_en' => null, 'description_ar' => null, 'order' => 12],
            ['media_type' => 'IMAGE', 'url' => '/images/gallery/medical-aid.jpg', 'title_en' => 'Medical Aid', 'title_ar' => 'المساعدات الطبية', 'description_en' => null, 'description_ar' => null, 'order' => 13],
            ['media_type' => 'IMAGE', 'url' => '/images/gallery/children-support.jpg', 'title_en' => 'Children Support', 'title_ar' => 'دعم الأطفال', 'description_en' => null, 'description_ar' => null, 'order' => 14],
            ['media_type' => 'IMAGE', 'url' => '/images/gallery/community-help.jpg', 'title_en' => 'Community Help', 'title_ar' => 'مساعدة المجتمع', 'description_en' => null, 'description_ar' => null, 'order' => 15],
        ];

        Gallery::insert(array_map(function ($item) {
            return $item + ['id' => (string) Str::uuid(), 'created_at' => now(), 'updated_at' => now()];
        }, $items));
    }
}
