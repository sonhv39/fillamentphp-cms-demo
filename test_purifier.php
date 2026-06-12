<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$html = '<figure data-trix-attachment="{\"contentType\":\"image/jpeg\",\"filename\":\"test.jpg\",\"filesize\":1234,\"height\":100,\"url\":\"https://assets.rikkeidigital.asia/visrating-web/rk_test/test.jpg\",\"width\":100}"><img src="https://assets.rikkeidigital.asia/visrating-web/rk_test/test.jpg" width="100" height="100"></figure>';

$purified = str()->sanitizeHtml($html);
echo "Original:\n$html\n\nPurified:\n$purified\n";
