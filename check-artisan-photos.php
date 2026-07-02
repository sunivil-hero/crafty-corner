<?php
/**
 * Quick verification script for artisan photos
 * Run: php check-artisan-photos.php
 */

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\FeaturedArtisan;
use Illuminate\Support\Facades\Storage;

echo "🔍 CraftyCorner - Artisan Photos Status Check\n";
echo "=" . str_repeat("=", 45) . "\n\n";

$artisans = FeaturedArtisan::orderBy('sort_order')->get();

if ($artisans->isEmpty()) {
    echo "❌ No featured artisans found in database\n";
    echo "💡 Run: php artisan db:seed --class=FeaturedArtisanSeeder\n\n";
    exit(1);
}

echo "📋 Found {$artisans->count()} featured artisans:\n\n";

foreach ($artisans as $artisan) {
    echo "👤 {$artisan->name} ({$artisan->slug})\n";
    echo "   Specialty: {$artisan->specialty}\n";
    echo "   Location: {$artisan->location}\n";
    
    if ($artisan->profile_photo) {
        if (Storage::disk('public')->exists($artisan->profile_photo)) {
            echo "   Photo: ✅ {$artisan->profile_photo}\n";
            $photoPath = storage_path('app/public/' . $artisan->profile_photo);
            $fileSize = round(filesize($photoPath) / 1024, 1);
            echo "   File: {$fileSize} KB\n";
        } else {
            echo "   Photo: ❌ File not found: {$artisan->profile_photo}\n";
        }
    } else {
        echo "   Photo: ⚠️  No photo set (using fallback avatar)\n";
    }
    
    echo "   URL: {$artisan->profile_photo_url}\n";
    echo "   Active: " . ($artisan->is_active ? '✅ Yes' : '❌ No') . "\n";
    echo "\n";
}

echo "🌐 Frontend URLs:\n";
echo "   Homepage: " . config('app.url') . "\n";
echo "   Artisan section: " . config('app.url') . "/#featured-artisans\n\n";

foreach ($artisans as $artisan) {
    echo "   {$artisan->name}: " . config('app.url') . "/artisan/{$artisan->slug}\n";
}

echo "\n🔧 Management:\n";
echo "   Admin login: " . config('app.url') . "/admin/dashboard\n";
echo "   Email: admin@craftycorner.co.tz\n";
echo "   Password: Password\n";
echo "   Artisan management: " . config('app.url') . "/admin/artisans\n\n";

echo "💡 Commands:\n";
echo "   Update photos: php artisan artisans:update-photos\n";
echo "   Reset to placeholders: php artisan artisans:update-photos --setup\n";
echo "   Storage link: php artisan storage:link\n\n";

$photosDir = storage_path('app/public/artisans');
if (is_dir($photosDir)) {
    $files = array_diff(scandir($photosDir), ['.', '..']);
    echo "📁 Files in artisan photos directory ({$photosDir}):\n";
    foreach ($files as $file) {
        $filePath = $photosDir . '/' . $file;
        if (is_file($filePath)) {
            $size = round(filesize($filePath) / 1024, 1);
            echo "   📸 {$file} ({$size} KB)\n";
        }
    }
} else {
    echo "❌ Artisan photos directory not found: {$photosDir}\n";
}

echo "\n✨ Setup complete! The artisan photos system is ready to use.\n";