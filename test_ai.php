<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ai = app(\App\Services\AiService::class);
echo "FR: " . $ai->translateText("اختبار", "fr") . "\n";
echo "EN: " . $ai->translateText("اختبار", "en") . "\n";
