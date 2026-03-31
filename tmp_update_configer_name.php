<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$latest = App\Models\Configer::latest()->first();

if ($latest) {
    $latest->update(['name' => 'Ascension Accounting']);
    $record = App\Models\Configer::latest()->first(['id', 'name']);
} else {
    $record = App\Models\Configer::create(['name' => 'Ascension Accounting']);
}

echo json_encode([
    'id' => $record->id,
    'name' => $record->name,
], JSON_PRETTY_PRINT) . PHP_EOL;
