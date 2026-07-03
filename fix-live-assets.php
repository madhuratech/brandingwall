<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\File;
use App\Models\User;
use App\Models\Company;
use App\Models\Groups;

echo "===================================\n";
echo "Brandingwall Live Asset Fix Script\n";
echo "===================================\n\n";

// ===== Step 1: Create required directories =====
echo "--- Step 1: Creating Directories ---\n";
$directories = ['profile', 'profile-cover', 'company-logo'];
foreach ($directories as $dir) {
    $path = public_path($dir);
    if (!File::exists($path)) {
        File::makeDirectory($path, 0755, true);
        echo "  [CREATED] public/$dir/\n";
    } else {
        echo "  [EXISTS]  public/$dir/\n";
    }
}
echo "\n";

// ===== Step 2: Copy files from old storage to new public directories =====
echo "--- Step 2: Copying Files from Storage ---\n";
$storageMappings = [
    'storage' . DIRECTORY_SEPARATOR . 'profile'       => 'profile',
    'storage' . DIRECTORY_SEPARATOR . 'profile-cover' => 'profile-cover',
    'storage' . DIRECTORY_SEPARATOR . 'company-logo'  => 'company-logo',
];

$copied = 0;
foreach ($storageMappings as $source => $dest) {
    $sourcePath = public_path($source);
    $destPath   = public_path($dest);
    if (is_dir($sourcePath)) {
        $items = new FilesystemIterator($sourcePath, FilesystemIterator::SKIP_DOTS);
        foreach ($items as $item) {
            $targetFile = $destPath . DIRECTORY_SEPARATOR . $item->getFilename();
            if (!file_exists($targetFile)) {
                copy($item->getPathname(), $targetFile);
                echo "  [COPIED] $dest/{$item->getFilename()}\n";
                $copied++;
            }
        }
    }
}
if ($copied === 0) echo "  No files needed copying.\n";
echo "\n";

// ===== Step 3: Fix User DB records =====
echo "--- Step 3: Fixing User Records ---\n";
$users = User::whereNotNull('profile_img')->orWhereNotNull('cover_img')->get();
echo "  Found " . $users->count() . " users with images.\n";
$userFixes = 0;

foreach ($users as $user) {
    $changed = false;

    // Fix profile_img: ensure it starts with 'profile/' or 'public/profile/'
    if ($user->profile_img) {
        $old = $user->profile_img;
        if (str_starts_with($old, 'public/')) {
            // Old format: 'public/profile/filename' → 'profile/filename'
            $new = substr($old, 7);
            echo "  User #{$user->id}: profile_img '{$old}' → '{$new}'\n";
            $user->profile_img = $new;
            $changed = true;
        } elseif (!str_starts_with($old, 'profile/') && !empty($old)) {
            // Bare filename: '6a460f011cd54.png' → 'profile/6a460f011cd54.png'
            $new = 'profile/' . $old;
            echo "  User #{$user->id}: profile_img '{$old}' → '{$new}'\n";
            $user->profile_img = $new;
            $changed = true;
        }
    }

    // Fix cover_img: ensure it starts with 'profile-cover/' or 'public/profile-cover/'
    if ($user->cover_img) {
        $old = $user->cover_img;
        if (str_starts_with($old, 'public/')) {
            $stripped = substr($old, 7);
            if (str_starts_with($stripped, 'cover-img/')) {
                $new = 'profile-cover/' . substr($stripped, 10);
            } else {
                $new = $stripped;
            }
            echo "  User #{$user->id}: cover_img '{$old}' → '{$new}'\n";
            $user->cover_img = $new;
            $changed = true;
        } elseif (!str_starts_with($old, 'profile-cover/') && !str_starts_with($old, 'cover-img/') && !empty($old)) {
            $new = 'profile-cover/' . $old;
            echo "  User #{$user->id}: cover_img '{$old}' → '{$new}'\n";
            $user->cover_img = $new;
            $changed = true;
        } elseif (str_starts_with($old, 'cover-img/')) {
            $new = 'profile-cover/' . substr($old, 10);
            echo "  User #{$user->id}: cover_img '{$old}' → '{$new}'\n";
            $user->cover_img = $new;
            $changed = true;
        }
    }

    if ($changed) {
        $user->save();
        $userFixes++;
    }
}
echo "  Fixed {$userFixes} user(s).\n\n";

// ===== Step 4: Fix Company DB records =====
echo "--- Step 4: Fixing Company Records ---\n";
$companies = Company::whereNotNull('cover_img')->orWhereNotNull('company_logo')->get();
echo "  Found " . $companies->count() . " companies with images.\n";
$companyFixes = 0;

foreach ($companies as $company) {
    $changed = false;

    // Fix company_logo
    if ($company->company_logo) {
        $old = $company->company_logo;
        if (str_starts_with($old, 'public/')) {
            $new = substr($old, 7);
            echo "  Company #{$company->id}: company_logo '{$old}' → '{$new}'\n";
            $company->company_logo = $new;
            $changed = true;
        } elseif (!str_starts_with($old, 'company-logo/') && !str_starts_with($old, 'profile/') && !empty($old)) {
            $new = 'profile/' . $old;
            echo "  Company #{$company->id}: company_logo '{$old}' → '{$new}'\n";
            $company->company_logo = $new;
            $changed = true;
        }
    }

    // Fix cover_img
    if ($company->cover_img) {
        $old = $company->cover_img;
        if (str_starts_with($old, 'public/')) {
            $stripped = substr($old, 7);
            if (str_starts_with($stripped, 'cover-img/')) {
                $new = 'profile-cover/' . substr($stripped, 10);
            } else {
                $new = $stripped;
            }
            echo "  Company #{$company->id}: cover_img '{$old}' → '{$new}'\n";
            $company->cover_img = $new;
            $changed = true;
        } elseif (!str_starts_with($old, 'profile-cover/') && !str_starts_with($old, 'cover-img/') && !empty($old)) {
            $new = 'profile-cover/' . $old;
            echo "  Company #{$company->id}: cover_img '{$old}' → '{$new}'\n";
            $company->cover_img = $new;
            $changed = true;
        } elseif (str_starts_with($old, 'cover-img/')) {
            $new = 'profile-cover/' . substr($old, 10);
            echo "  Company #{$company->id}: cover_img '{$old}' → '{$new}'\n";
            $company->cover_img = $new;
            $changed = true;
        }
    }

    if ($changed) {
        $company->save();
        $companyFixes++;
    }
}
echo "  Fixed {$companyFixes} company(s).\n\n";

// ===== Step 5: Verify directories have files =====
echo "--- Step 5: Verification ---\n";
foreach (['profile', 'profile-cover', 'company-logo', 'flashsale_banners', 'group_logos'] as $dir) {
    $path = public_path($dir);
    if (is_dir($path)) {
        $count = iterator_count(new FilesystemIterator($path, FilesystemIterator::SKIP_DOTS));
        echo "  public/{$dir}/: {$count} file(s)\n";
    } else {
        echo "  public/{$dir}/: DIRECTORY MISSING\n";
    }
}
echo "\n";

echo "===================================\n";
echo "Fix complete!\n";
echo "Next steps:\n";
echo "  1. Run: php artisan storage:link\n";
echo "  2. Run: php artisan config:clear\n";
echo "  3. Run: php artisan cache:clear\n";
echo "  4. Run: php artisan view:clear\n";
echo "  5. Update .env: APP_URL=https://brandingwall.com\n";
echo "===================================\n";
