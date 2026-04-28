<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$patients = \App\Models\Patient::all();
foreach ($patients as $p) {
    echo "ID: {$p->id}, Name: {$p->name}, Phone: {$p->phone}, Diagnosis: " . ($p->diagnosis ?? 'NULL') . "\n";
}
