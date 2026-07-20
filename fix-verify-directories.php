<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\File;

echo "========================================\n";
echo "Directory Verification Script\n";
echo "========================================\n\n";

echo "--- Important Paths ---\n";
echo "  base_path():     " . base_path() . "\n";
echo "  public_path():   " . public_path() . "\n";
echo "  storage_path():  " . storage_path() . "\n\n";

$requiredDirs = [
    'profile',
    'profile-cover',
    'group_logos',
    'flashsale_banners',
    'company-logo',
    'banners',
    'article-media',
    'flash-sale-media',
    'evoucher-media',
    'transaction-files',
    'registration-certificate',
];

echo "--- Checking Required Upload Directories ---\n";
echo "NOTE: On production (document root = project root), these should\n";
echo "exist under base_path(). On local dev, they may be under public_path().\n\n";

$missing = [];
$existing = [];

foreach ($requiredDirs as $dir) {
    // Check under base_path (production layout)
    $baseCheck = base_path($dir);
    $pubCheck = public_path($dir);

    $found = false;
    $locations = [];

    if (File::isDirectory($baseCheck)) {
        $locations[] = "base_path/$dir";
        $found = true;
    }
    if (File::isDirectory($pubCheck) && $baseCheck !== $pubCheck) {
        $locations[] = "public_path/$dir";
        $found = true;
    }

    if ($found) {
        $files = iterator_count(new FilesystemIterator(
            $found ? ($baseCheck !== $pubCheck && File::isDirectory($pubCheck) ? $pubCheck : $baseCheck) : $baseCheck,
            FilesystemIterator::SKIP_DOTS
        ));
        echo "  [OK]  $dir (" . implode(' & ', $locations) . ") - $files file(s)\n";
        $existing[] = $dir;
    } else {
        echo "  [MISS] $dir - not found under base_path or public_path\n";
        $missing[] = $dir;
    }
}

if (count($missing) > 0) {
    echo "\n--- Creating Missing Directories ---\n";
    foreach ($missing as $dir) {
        // Create under both paths for compatibility
        $created = false;
        foreach ([public_path($dir), base_path($dir)] as $path) {
            if (!File::isDirectory($path)) {
                File::makeDirectory($path, 0755, true, true);
                echo "  [CREATED] $path\n";
                $created = true;
            }
        }
        if ($created) {
            // Place a .gitkeep so the directory is tracked
            file_put_contents(public_path($dir) . '/.gitkeep', '');
            file_put_contents(base_path($dir) . '/.gitkeep', '');
        }
    }
    echo "\n";
}

echo "--- Checking public/storage symlink ---\n";
$storageLink = public_path('storage');
if (File::exists($storageLink)) {
    if (is_link($storageLink) || File::isDirectory($storageLink)) {
        echo "  [OK]  public/storage exists\n";
    }
} else {
    echo "  [INFO] public/storage does not exist (run: php artisan storage:link)\n";
}

echo "\n--- Summary ---\n";
echo "  Directories checked: " . count($requiredDirs) . "\n";
echo "  Directories existing: " . count($existing) . "\n";
echo "  Directories created:  " . count($missing) . "\n\n";

echo "========================================\n";
echo "Verification complete!\n";
echo "========================================\n";
