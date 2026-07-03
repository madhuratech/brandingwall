# Deployment Instructions

## Step 1: Upload Asset Directories to cPanel
Upload these folders from your local `public/` to cPanel's `public_html/`:

1. `flashsale_banners/` — 423 files (88.4 MB)
2. `group_logos/` — 1 file (1.8 MB)
3. `profile/` — 144 files (23.6 MB)
4. `profile-cover/` — 117 files (27.7 MB)
5. `company-logo/` — 44 files (3.8 MB)

## Step 2: Upload Fix Script
Upload `fix-live-assets.php` to `public_html/`

## Step 3: Run Fix Script (SSH Terminal)
```bash
cd public_html
php fix-live-assets.php
```

## Step 4: Run Laravel Commands
```bash
php artisan storage:link
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## Step 5: Update `.env` file
Ensure these values:
```
APP_URL=https://brandingwall.com
APP_ENV=production
APP_DEBUG=false
```

## Step 6: Clear Browser Cache
Hard refresh (Ctrl+Shift+R) to clear cached 404 images.

---

## What the Fix Script Does
1. Creates `public/profile/`, `public/profile-cover/`, `public/company-logo/`
2. Copies files from old `public/storage/*` to the new directories
3. Fixes all user `profile_img` and `cover_img` DB paths (adds directory prefix)
4. Fixes all company `company_logo` and `cover_img` DB paths
5. Verifies all directories have files
