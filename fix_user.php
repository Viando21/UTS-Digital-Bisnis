<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== CEK USER ===\n";
$user = App\Models\User::where('email', 'alecks@gmail.com')->first();
if (!$user) {
    echo "❌ User alecks@gmail.com TIDAK DITEMUKAN!\n";
    exit(1);
}
echo "ID: {$user->id}\n";
echo "Name: {$user->name}\n";
echo "Email: {$user->email}\n";
echo "Role: {$user->role}\n";
echo "OrgID: " . ($user->organization_id ?? 'null') . "\n\n";

echo "=== CEK ORGANISASI ===\n";
$orgs = App\Models\Organization::all();
if ($orgs->isEmpty()) {
    echo "❌ Tidak ada organisasi! Buat dulu via SuperAdmin.\n";
    exit(1);
}
foreach ($orgs as $o) {
    echo "ID:{$o->id} | {$o->name} | active:" . ($o->is_active ? 'yes' : 'no') . "\n";
}

echo "\n=== UPDATE USER ===\n";
$firstOrg = $orgs->first();
$user->organization_id = $firstOrg->id;
$user->role = 'organizer';
$user->save();
echo "✅ User {$user->email} sekarang:\n";
echo "   Role: {$user->role}\n";
echo "   Organization: {$firstOrg->name} (ID: {$firstOrg->id})\n";

echo "\n=== CEK KOLOM is_approved ===\n";
try {
    $hasCol = \Illuminate\Support\Facades\Schema::hasColumn('events', 'is_approved');
    echo "✅ Kolom is_approved: " . ($hasCol ? 'ADA' : 'TIDAK ADA') . "\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== CEK KOLOM organization_id (jabatans) ===\n";
try {
    $hasCol = \Illuminate\Support\Facades\Schema::hasColumn('jabatans', 'organization_id');
    echo "✅ Kolom organization_id di jabatans: " . ($hasCol ? 'ADA' : 'TIDAK ADA') . "\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== CEK KOLOM organization_id (penguruses) ===\n";
try {
    $hasCol = \Illuminate\Support\Facades\Schema::hasColumn('penguruses', 'organization_id');
    echo "✅ Kolom organization_id di penguruses: " . ($hasCol ? 'ADA' : 'TIDAK ADA') . "\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== CEK KOLOM organization_id (reviews) ===\n";
try {
    $hasCol = \Illuminate\Support\Facades\Schema::hasColumn('reviews', 'organization_id');
    echo "✅ Kolom organization_id di reviews: " . ($hasCol ? 'ADA' : 'TIDAK ADA') . "\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n✅ SEMUA SELESAI!\n";
