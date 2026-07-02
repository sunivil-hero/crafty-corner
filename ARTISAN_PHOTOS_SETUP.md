# 📷 Artisan Photos Setup Guide

This guide helps you add the real photos for the 4 featured artisans on CraftyCorner.

## Quick Setup (Recommended)

### Option 1: File Upload Method
1. Save your artisan photos with these **exact filenames**:
   - `fadhila.jpg` - Fadhila Mdachi (woman in pink hijab)
   - `maximillian.jpg` - Maximillian William (man in green polo)
   - `ambrose.jpg` - Ambrose Julius (man in white t-shirt)
   - `heri.jpg` - Heri Ngorinde (man in dark suit)

2. Copy the files to: `storage/app/public/artisans/`

3. Run the update command:
   ```bash
   php artisan artisans:update-photos
   ```

### Option 2: Admin Interface Method
1. Login as admin:
   - URL: `/admin/dashboard`
   - Email: `admin@craftycorner.co.tz`
   - Password: `Password`

2. Go to **Admin Dashboard → Featured Artisans**

3. Click **"Edit"** for each artisan

4. Click **"Change Photo"** and upload the correct image

5. Save changes

## Current Status

Run this command to check which photos are missing:
```bash
php artisan artisans:update-photos
```

## Photo Requirements

- **Format**: JPG, PNG, or WebP
- **Size**: Maximum 2MB per file  
- **Recommended**: 400x400 pixels or larger (square aspect ratio works best)
- **Quality**: High resolution for best display on homepage

## Verification

After uploading, visit these URLs to verify:
- Homepage: `/` (scroll to "Meet Our Featured Artisans" section)
- Individual profiles:
  - `/artisan/fadhila-mdachi`
  - `/artisan/maximillian-william`  
  - `/artisan/ambrose-julius`
  - `/artisan/heri-ngorinde`

## Troubleshooting

### Photos not showing?
1. Check storage link exists: `php artisan storage:link`
2. Verify file permissions in `storage/app/public/artisans/`
3. Clear cache: `php artisan cache:clear`

### Wrong photo for artisan?
1. Use admin interface to upload the correct image
2. Or rename your files to match the expected filenames above

### Need to reset to placeholder photos?
```bash
php artisan artisans:update-photos --setup
```

## Technical Details

- Photos are stored in: `storage/app/public/artisans/`
- Database field: `featured_artisans.profile_photo`
- Fallback: Auto-generated avatar with initials if no photo exists
- Model: `App\Models\FeaturedArtisan`
- Command: `App\Console\Commands\UpdateArtisanPhotos`

## Files Modified

✅ Enhanced `UpdateArtisanPhotos` command with real photo detection  
✅ Storage directory created with README  
✅ Admin interface already supports photo uploads  
✅ Model includes proper photo URL handling with fallbacks  
✅ Homepage displays artisan photos from database  

The system is ready to use! Just upload your 4 artisan photos and run the command.