<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;

echo "========================================\n";
echo "Database Image Path Cleanup Script\n";
echo "========================================\n\n";

$fixes = [];

/**
 * Strip public/ prefix from a path.
 */
function cleanPath(?string $value): ?string
{
    if (!$value) return $value;
    $value = ltrim($value, '/\\');
    if (str_starts_with($value, 'public/')) {
        return substr($value, 7);
    }
    if (str_starts_with($value, 'public\\')) {
        return substr($value, 7);
    }
    return $value;
}

/**
 * Inspect and fix a table column.
 */
function fixColumn(string $table, string $column, array &$fixes): void
{
    $rows = DB::table($table)
        ->whereNotNull($column)
        ->where(function ($q) use ($column) {
            $q->where($column, 'like', 'public/%')
              ->orWhere($column, 'like', 'public\\%');
        })
        ->get([DB::raw('id'), $column]);

    foreach ($rows as $row) {
        $old = $row->$column;
        $new = cleanPath($old);
        if ($old !== $new) {
            DB::table($table)->where('id', $row->id)->update([$column => $new]);
            $fixes[] = "$table.$column #{$row->id}: '$old' -> '$new'";
        }
    }
}

// Define all image/file columns across the database
$columns = [
    ['users', 'profile_img'],
    ['users', 'cover_img'],
    ['companies', 'company_logo'],
    ['companies', 'cover_img'],
    ['companies', 'registration_certificate'],
    ['flash_sales', 'offer_banner'],
    ['banners', 'image'],
    ['evouchers', 'image'],
    ['groups', 'group_logo'],
    ['transactions', 'transaction_file'],
    ['article_medias', 'media_path'],
    ['flash_sale_medias', 'media_path'],
];

echo "--- Scanning Tables ---\n";

foreach ($columns as [$table, $column]) {
    try {
        fixColumn($table, $column, $fixes);
    } catch (\Exception $e) {
        echo "  [SKIP] $table.$column: " . $e->getMessage() . "\n";
    }
}

echo "\n--- Results ---\n";

if (count($fixes) === 0) {
    echo "  No records with 'public/' prefix found. Database is clean.\n";
} else {
    echo "  Fixed " . count($fixes) . " record(s):\n";
    foreach ($fixes as $fix) {
        echo "    $fix\n";
    }
}

echo "\n========================================\n";
echo "Cleanup complete!\n";
echo "========================================\n";
