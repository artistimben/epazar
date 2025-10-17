<?php

require_once __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Vendor;

$vendors = Vendor::with('user')->orderBy('id')->get();

if ($vendors->isEmpty()) {
    echo "No vendors found.\n";
    exit(0);
}

foreach ($vendors as $v) {
    $email = $v->user?->email ?? '-';
    $name = $v->user?->name ?? '-';
    printf("[%d] %s | %s | %s | status=%s | verification=%s\n",
        $v->id,
        $email,
        $name,
        $v->business_name,
        $v->status ?? '-',
        $v->verification_status ?? '-'
    );
}


