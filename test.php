<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Checking existence of rk_test/1095187f-09a3-4c47-b835-170b001c8f7d.jpg on S3...\n";
    $exists = Illuminate\Support\Facades\Storage::disk('s3')->exists('rk_test/1095187f-09a3-4c47-b835-170b001c8f7d.jpg');
    echo "Result: " . ($exists ? 'true' : 'false') . "\n";
} catch (\Throwable $e) {
    echo "Exception: " . $e->getMessage() . "\n";
    if ($e->getPrevious()) {
        echo "Previous Exception: " . $e->getPrevious()->getMessage() . "\n";
        echo "Trace: " . $e->getPrevious()->getTraceAsString() . "\n";
    }
}
