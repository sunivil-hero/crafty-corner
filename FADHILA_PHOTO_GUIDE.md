# 📷 Fadhila Photo Replacement Guide

## Quick Steps to Replace Fadhila's Photo

### Method 1: Automated Script (Recommended)

1. **Compress your Fadhila photo** (woman in pink hijab):
   - Go to: https://jpeg-optimizer.com/compress-image-to-1kb/
   - Upload your photo
   - Set target: **1KB or less**
   - Download compressed image

2. **Save the compressed photo**:
   ```
   Save as: fadhila-compressed.jpg
   Location: C:\Users\Canal\Desktop\second\crafty-corner\
   ```

3. **Run the setup script**:
   ```bash
   php compress-fadhila-photo.php
   ```

### Method 2: Admin Interface

1. **Compress your photo first** (same as Method 1, step 1)

2. **Login to admin**:
   - URL: `http://localhost:8000/admin/dashboard`
   - Email: `admin@craftycorner.co.tz`
   - Password: `Password`

3. **Upload through admin**:
   - Go to **Featured Artisans**
   - Click **Edit** next to Fadhila Mdachi
   - Click **Change Photo**
   - Select your compressed photo (under 1KB)
   - Save changes

## Compression Requirements

- **File format**: JPG, PNG, or WebP
- **Maximum size**: 1KB (1024 bytes)
- **Recommended tools**:
  - https://jpeg-optimizer.com/compress-image-to-1kb/
  - https://shrinksnaps.com/en/compress-image-to-1kb
  - https://fittokb.com/

## Verification

After uploading, check:
- **Homepage**: Visit `/` and scroll to "Meet Our Featured Artisans"
- **Profile page**: Visit `/artisan/fadhila-mdachi`
- **File check**: Run `php compress-fadhila-photo.php` to verify

## Current Status

✅ System ready to accept compressed photo  
✅ Fadhila record exists in database  
✅ Photo management system operational  
🔄 Waiting for your compressed photo upload  

The system will automatically use your uploaded photo once it's compressed and saved!