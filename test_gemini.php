<?php
require __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

// Mocking Laravel's environment for a standalone script if needed, 
// but easier to just use a simple curl/http call since we have the key.

$apiKey = 'AIzaSyCGVqdkDHpetNHeJSqTjRwKBGosyQoAWf0'; // From .env

echo "Testing Gemini API...\n";

$models = ['gemini-1.5-flash', 'gemini-1.5-pro', 'gemini-pro'];

foreach ($models as $model) {
    echo "Testing model: $model\n";
    $url = "https://generativelanguage.googleapis.com/v1beta/models/$model:generateContent?key=$apiKey";
    
    try {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'contents' => [
                ['parts' => [['text' => 'Hello']]]
            ]
        ]));
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        echo "HTTP Code: $httpCode\n";
        if ($httpCode == 200) {
            echo "Success with $model!\n";
            // break;
        } else {
            echo "Response: $response\n";
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
    echo "-------------------\n";
}
