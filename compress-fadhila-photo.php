<?php
/**
 * Simple script to help compress and set Fadhila's photo
 * Instructions:
 * 1. Compress your Fadhila photo to under 1KB using online tools
 * 2. Save it as 'fadhila-compressed.jpg' in this directory
 * 3. Run: php compress-fadhila-photo.php
 */

require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\FeaturedArtisan;
use Illuminate\Support\Facades\Storage;

echo "🔍 Fadhila Photo Compression Helper\n";
echo "=====================================\n\n";

// Check if compressed photo exists
$compressedPhotoPath = __DIR__ . '/fadhila-compressed.jpg';

if (file_exists($compressedPhotoPath)) {
    $fileSize = filesize($compressedPhotoPath);
    $fileSizeKB = round($fileSize / 1024, 2);
    
    echo "📁 Found compressed photo: fadhila-compressed.jpg\n";
    echo "📏 File size: {$fileSize} bytes ({$fileSizeKB} KB)\n\n";
    
    if ($fileSize <= 1024) {
        echo "✅ File size is under 1KB! Setting up...\n\n";
        
        // Copy to artisans directory
        $targetPath = storage_path('app/public/artisans/fadhila.jpg');
        
        if (copy($compressedPhotoPath, $targetPath)) {
            echo "✅ Photo copied to: {$targetPath}\n";
            
            // Update Fadhila's record
            $fadhila = FeaturedArtisan::where('slug', 'fadhila-mdachi')->first();
            
            if ($fadhila) {
                $fadhila->update(['profile_photo' => 'artisans/fadhila.jpg']);
                echo "✅ Database updated for Fadhila Mdachi\n";
                echo "🌐 Photo URL: " . asset('storage/artisans/fadhila.jpg') . "\n\n";
                echo "🎉 Success! Fadhila's photo is now set and under 1KB!\n";
                echo "Visit the homepage to see the real photo of Fadhila.\n";
            } else {
                echo "❌ Could not find Fadhila in database\n";
            }
        } else {
            echo "❌ Failed to copy photo to artisans directory\n";
        }
    } else {
        echo "⚠️  File size is {$fileSizeKB} KB (over 1KB limit)\n";
        echo "Please compress it further and try again.\n";
    }
} else {
    echo "📋 Instructions to compress and set Fadhila's photo:\n\n";
    
    echo "1. 🖼️  Take your Fadhila photo (woman in pink hijab)\n";
    echo "2. 🔗 Go to one of these free compression sites:\n";
    echo "   • https://jpeg-optimizer.com/compress-image-to-1kb/\n";
    echo "   • https://shrinksnaps.com/en/compress-image-to-1kb\n";
    echo "   • https://fittokb.com/\n\n";
    
    echo "3. 📤 Upload your photo and set target size to 1KB or less\n";
    echo "4. 💾 Download the compressed image\n";
    echo "5. 📁 Save it as 'fadhila-compressed.jpg' in this directory:\n";
    echo "   " . __DIR__ . "/fadhila-compressed.jpg\n\n";
    
    echo "6. 🚀 Run this script again: php compress-fadhila-photo.php\n\n";
    
    echo "Alternative: Use Admin Interface\n";
    echo "• Login: admin@craftycorner.co.tz / Password\n";
    echo "• Go to Admin → Featured Artisans → Edit Fadhila\n";
    echo "• Upload your compressed photo (under 1KB)\n\n";
}

echo "Current Fadhila status:\n";
$fadhila = FeaturedArtisan::where('slug', 'fadhila-mdachi')->first();
if ($fadhila) {
    echo "Name: {$fadhila->name}\n";
    echo "Current photo URL: {$fadhila->profile_photo_url}\n";
    echo "Active: " . ($fadhila->is_active ? 'Yes' : 'No') . "\n";
}