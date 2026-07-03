<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(
    Illuminate\Http\Request::capture()
);

use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Company;

$mappings = [
    'public/profile' => 'profile',
    'public/profile-cover' => 'profile-cover',
    'public/cover-img' => 'profile-cover',
];

echo "Starting migration of image files to public/ directory...\n";

// Ensure target directories exist
foreach (['profile', 'profile-cover', 'company-logo'] as $dir) {
    $target = public_path($dir);
    if (!File::exists($target)) {
        File::makeDirectory($target, 0755, true);
        echo "Created directory: public/$dir\n";
    }
}

// Migrate User profile images
$users = User::whereNotNull('profile_img')->orWhereNotNull('cover_img')->get();
echo "\nFound " . $users->count() . " users with profile images.\n";

foreach ($users as $user) {
    foreach (['profile_img' => 'profile', 'cover_img' => 'profile-cover'] as $column => $targetDir) {
        $path = $user->$column;
        if (!$path) continue;

        // Determine source and target paths
        $sourcePath = null;
        $relativePath = null;

        if (str_starts_with($path, 'public/')) {
            $relativePath = substr($path, 7);
            $sourcePath = storage_path('app/public/' . $relativePath);
        } elseif (str_starts_with($path, 'profile/') || str_starts_with($path, 'profile-cover/')) {
            // Already new format
            $sourcePath = public_path($path);
        }

        if ($sourcePath && File::exists($sourcePath)) {
            $targetPath = public_path($relativePath ?: $path);
            if (!File::exists($targetPath)) {
                $targetDirPath = dirname($targetPath);
                if (!File::exists($targetDirPath)) {
                    File::makeDirectory($targetDirPath, 0755, true);
                }
                File::copy($sourcePath, $targetPath);
                echo "  Copied: $relativePath\n";
            } else {
                echo "  Skipped (exists): $relativePath\n";
            }
        } else {
            echo "  Source not found: " . ($sourcePath ?? $path) . "\n";
        }
    }
}

// Migrate Company cover images and logos
$companies = Company::whereNotNull('cover_img')->orWhereNotNull('company_logo')->get();
echo "\nFound " . $companies->count() . " companies with images.\n";

foreach ($companies as $company) {
    // Company cover_img
    $path = $company->cover_img;
    if ($path) {
        $relativePath = null;
        if (str_starts_with($path, 'public/')) {
            $relativePath = substr($path, 7);
            $sourcePath = storage_path('app/public/' . $relativePath);
        } else {
            $relativePath = $path;
            $sourcePath = public_path($path);
        }

        if (isset($sourcePath) && File::exists($sourcePath)) {
            $newRelativePath = 'profile-cover/' . basename($relativePath);
            $targetPath = public_path($newRelativePath);
            if (!File::exists($targetPath)) {
                File::copy($sourcePath, $targetPath);
                echo "  Copied company cover: $newRelativePath\n";
            }
        }
    }

    // Company logo
    $path = $company->company_logo;
    if ($path) {
        $relativePath = null;
        if (str_starts_with($path, 'public/')) {
            $relativePath = substr($path, 7);
            $sourcePath = storage_path('app/public/' . $relativePath);
        } elseif (str_starts_with($path, 'company-logo/')) {
            $sourcePath = public_path($path);
        }

        if (isset($sourcePath) && File::exists($sourcePath)) {
            $targetPath = public_path($relativePath ?: $path);
            if (!File::exists($targetPath)) {
                $targetDirPath = dirname($targetPath);
                if (!File::exists($targetDirPath)) {
                    File::makeDirectory($targetDirPath, 0755, true);
                }
                File::copy($sourcePath, $targetPath);
                echo "  Copied company logo: " . ($relativePath ?: $path) . "\n";
            }
        }
    }
}

echo "\nMigration complete. Images have been copied to public/ directories.\n";
echo "The accessors will now serve them directly without relying on the storage symlink.\n";
