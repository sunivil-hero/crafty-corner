<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\FeaturedArtisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class UpdateArtisanPhotos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'artisans:update-photos {--setup : Setup placeholder photos for testing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update artisan photos with actual uploaded images';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting artisan photo management...');

        if ($this->option('setup')) {
            return $this->setupPlaceholderPhotos();
        }

        return $this->updateWithRealPhotos();
    }

    /**
     * Update artisans with real uploaded photos
     */
    private function updateWithRealPhotos()
    {
        $this->info('Checking for uploaded artisan photos...');
        
        // Expected photo mappings based on the user's description
        $photoMappings = [
            'fadhila-mdachi' => [
                'name' => 'Fadhila Mdachi',
                'description' => 'Woman in pink hijab (Fadhila)',
                'expected_files' => ['fadhila.jpg', 'fadhila.jpeg', 'fadhila.png', 'fadhila-mdachi.jpg']
            ],
            'maximillian-william' => [
                'name' => 'Maximillian William', 
                'description' => 'Man in green polo (Maximillian)',
                'expected_files' => ['maximillian.jpg', 'maximillian.jpeg', 'maximillian.png', 'maximillian-william.jpg']
            ],
            'ambrose-julius' => [
                'name' => 'Ambrose Julius',
                'description' => 'Man in white t-shirt (Ambrose)',
                'expected_files' => ['ambrose.jpg', 'ambrose.jpeg', 'ambrose.png', 'ambrose-julius.jpg']
            ],
            'heri-ngorinde' => [
                'name' => 'Heri Ngorinde',
                'description' => 'Man in dark suit (Heri)',
                'expected_files' => ['heri.jpg', 'heri.jpeg', 'heri.png', 'heri-ngorinde.jpg']
            ]
        ];

        $artisansPhotosPath = storage_path('app/public/artisans');
        $updated = 0;

        foreach ($photoMappings as $slug => $photoInfo) {
            $artisan = FeaturedArtisan::where('slug', $slug)->first();
            
            if (!$artisan) {
                $this->warn("✗ Artisan not found: {$photoInfo['name']}");
                continue;
            }

            $this->info("🔍 Checking for {$artisan->name} ({$photoInfo['description']})...");

            // Look for uploaded photo files
            $foundPhoto = null;
            foreach ($photoInfo['expected_files'] as $filename) {
                $filepath = $artisansPhotosPath . '/' . $filename;
                if (File::exists($filepath)) {
                    $foundPhoto = $filename;
                    break;
                }
            }

            if ($foundPhoto) {
                // Update artisan with the found photo
                $photoPath = 'artisans/' . $foundPhoto;
                $artisan->update(['profile_photo' => $photoPath]);
                
                $this->info("✅ Updated {$artisan->name} with photo: {$foundPhoto}");
                $updated++;
            } else {
                $this->warn("⚠️  No photo found for {$artisan->name}");
                $this->warn("   Expected files: " . implode(', ', $photoInfo['expected_files']));
                $this->warn("   Please upload one of these to: {$artisansPhotosPath}/");
            }
        }

        $this->info('');
        $this->info("📊 Summary: {$updated} artisan photos updated successfully!");
        
        if ($updated < 4) {
            $this->info('');
            $this->info('📷 To add missing photos:');
            $this->info("1. Save your artisan photos to: {$artisansPhotosPath}/");
            $this->info('2. Use filenames like: fadhila.jpg, maximillian.jpg, ambrose.jpg, heri.jpg');
            $this->info('3. Run this command again: php artisan artisans:update-photos');
            $this->info('');
            $this->info('🌐 Or use the admin interface:');
            $this->info('1. Login as admin: admin@craftycorner.co.tz / Password');
            $this->info('2. Go to Admin Dashboard → Featured Artisans');
            $this->info('3. Click "Edit" for each artisan and upload photos');
        } else {
            $this->info('');
            $this->info('🎉 All artisan photos are now updated!');
            $this->info('✨ Visit the homepage to see the real artisan photos!');
        }

        return 0;
    }

    /**
     * Setup placeholder photos for development/testing
     */
    private function setupPlaceholderPhotos()
    {
        $this->info('Setting up placeholder photos for testing...');
        
        $placeholders = [
            'fadhila-mdachi' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
            'maximillian-william' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
            'ambrose-julius' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
            'heri-ngorinde' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'
        ];

        foreach ($placeholders as $slug => $url) {
            $artisan = FeaturedArtisan::where('slug', $slug)->first();
            if ($artisan) {
                // Clear any existing photo to use the fallback system
                $artisan->update(['profile_photo' => null]);
                $this->info("✅ Set placeholder for {$artisan->name}");
            }
        }

        $this->info('✨ Placeholder photos setup complete! Artisans will use fallback avatars until real photos are uploaded.');
        return 0;
    }
}
