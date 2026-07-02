<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FeaturedArtisan;

class FeaturedArtisanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $artisans = [
            [
                'name' => 'Fadhila Mdachi',
                'slug' => 'fadhila-mdachi',
                'specialty' => 'Master Textile Weaver',
                'location' => 'Mwanza, Tanzania',
                'experience' => '20+ years',
                'description' => 'Renowned for her intricate kitenge weaving techniques and vibrant traditional patterns.',
                'product_count' => 65,
                'sort_order' => 1
            ],
            [
                'name' => 'Maximillian William',
                'slug' => 'maximillian-william',
                'specialty' => 'Makonde Wood Sculptor',
                'location' => 'Mtwara, Tanzania',
                'experience' => '30+ years',
                'description' => 'Traditional Makonde sculptor creating contemporary interpretations of ancestral art.',
                'product_count' => 42,
                'sort_order' => 2
            ],
            [
                'name' => 'Ambrose Julius',
                'slug' => 'ambrose-julius',
                'specialty' => 'Master Leather Craftsman',
                'location' => 'Arusha, Tanzania',
                'experience' => '25+ years',
                'description' => 'Expert in traditional leather working, creating durable sandals, shoes, and furniture.',
                'product_count' => 78,
                'sort_order' => 3
            ],
            [
                'name' => 'Heri Ngorinde',
                'slug' => 'heri-ngorinde',
                'specialty' => 'Traditional Potter & Jeweler',
                'location' => 'Dodoma, Tanzania',
                'experience' => '18+ years',
                'description' => 'Expert in traditional clay pottery and Maasai beadwork techniques from central Tanzania.',
                'product_count' => 56,
                'sort_order' => 4
            ]
        ];

        foreach ($artisans as $artisan) {
            FeaturedArtisan::updateOrCreate(
                ['slug' => $artisan['slug']],
                $artisan
            );
        }
    }
}
