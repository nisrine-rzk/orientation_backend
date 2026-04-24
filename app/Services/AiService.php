<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    protected $apiKey;

    public function __construct()
    {
        // Best practice: use config() instead of env() directly
        $this->apiKey = config('services.gemini.key');
    }

    /**
     * Generate orientation test questions covering all domains.
     */
    public function generateTestQuestions($domainNames, $count = 5)
    {
        if (empty($domainNames) || !$this->apiKey) {
            Log::error("AiService: Missing domains or API Key");
            return [];
        }

        $domainsStr = implode(', ', $domainNames);
        $prompt = "Génère un tableau JSON de {$count} questions pour un test d'orientation. 
        Domaines: {$domainsStr}. 
        Format: [{\"text\": \"Q?\", \"options\": [{\"text\": \"R\", \"domain_name\": \"Domain\"}]}]
        Réponds uniquement en JSON sans texte autour.";

        try {
            // Using gemini-flash-latest which is confirmed available for this key
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . $this->apiKey;
            
            $response = Http::timeout(30)->post($url, [
                'contents' => [
                    ['parts' => [['text' => $prompt]]]
                ]
            ]);

            if ($response->successful()) {
                $raw = $response->json();
                if (isset($raw['candidates'][0]['content']['parts'][0]['text'])) {
                    $text = $raw['candidates'][0]['content']['parts'][0]['text'];
                    $start = strpos($text, '[');
                    $end = strrpos($text, ']');
                    if ($start !== false && $end !== false) {
                        $json = substr($text, $start, $end - $start + 1);
                        return json_decode($json, true) ?: [];
                    }
                }
            }
            
            Log::error("Gemini Failure (" . $response->status() . "): " . $response->body());
            
            // Helpful diagnostic if it fails again
            if ($response->status() === 404) {
                 Log::info("AiService: Model might be wrong. Available models check might be needed.");
            }

            return [];
        } catch (\Exception $e) {
            Log::error("AiService Fatal: " . $e->getMessage());
            return [];
        }
    }
}
