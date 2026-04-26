<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiService
{
    protected $apiKey;

    public function __construct()
    {
        $this->refreshKey();
    }

    public function refreshKey()
    {
        // Try getting from database first, fallback to .env/config
        $dbKey = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $dbKey = \App\Models\Setting::where('key', 'gemini_api_key')->value('value');
            }
        } catch (\Exception $e) {
            // Ignore if DB isn't ready
        }

        $this->apiKey = $dbKey ?: config('services.gemini.key');
        return $this->apiKey;
    }

    /**
     * Internal method to call Gemini API with model fallback and error handling.
     */
    public function generateContent($prompt, $timeout = 60)
    {
        set_time_limit(300); // Increase PHP execution time to 5 minutes
        $this->refreshKey(); // Ensure we have the latest key from DB
        
        if (!$this->apiKey) {
            throw new \Exception('Clé API Gemini manquante. Veuillez la configurer dans les Paramètres Généraux.');
        }

        $configs = [
            ['model' => 'models/gemini-2.5-flash', 'ver' => 'v1beta'],
            ['model' => 'models/gemini-2.0-flash', 'ver' => 'v1beta'],
            ['model' => 'models/gemini-1.5-flash', 'ver' => 'v1beta'],
        ];

        $lastError = '';
        foreach ($configs as $cfg) {
            $model = $cfg['model'];
            $ver = $cfg['ver'];
            $attempts = 0;
            $maxAttempts = 2;
            
            while ($attempts < $maxAttempts) {
                try {
                    $url = "https://generativelanguage.googleapis.com/$ver/$model:generateContent?key=" . $this->apiKey;
                    
                    \Illuminate\Support\Facades\Log::info("AiService: Requesting $model via $ver (Attempt " . ($attempts + 1) . ")");

                    $response = Http::withoutVerifying()
                        ->timeout($timeout)
                        ->post($url, [
                            'contents' => [['parts' => [['text' => $prompt]]]]
                        ]);

                    if ($response->successful()) {
                        $raw = $response->json();
                        $text = $raw['candidates'][0]['content']['parts'][0]['text'] ?? '';
                        if ($text) return $text;
                    }

                    $status = $response->status();
                    $body = $response->body();
                    $lastError = "API Error ($status): $body";
                    \Illuminate\Support\Facades\Log::warning("AiService: Error with $model ($ver): $lastError");

                    if ($status === 429) {
                        $attempts++;
                        if ($attempts < $maxAttempts) {
                            \Illuminate\Support\Facades\Log::info("AiService: Quota exceeded, sleeping 5s...");
                            sleep(5);
                            continue;
                        }
                    }
                    
                    break;
                } catch (\Exception $e) {
                    $lastError = $e->getMessage();
                    \Illuminate\Support\Facades\Log::error("AiService Exception: " . $e->getMessage());
                    break;
                }
            }
        }

        throw new \Exception("La génération par l'IA a échoué sur tous les modèles. Erreur : $lastError");
    }

    /**
     * Generate orientation test questions covering all domains.
     */
    public function generateTestQuestions($domainNames, $count = 5, $language = 'fr')
    {
        if (empty($domainNames)) {
            Log::error("AiService: Missing domains");
            return [];
        }

        $domainsStr = implode(', ', $domainNames);
        $prompt = "Génère un tableau JSON de {$count} questions pour un test d'orientation. 
        Pour CHAQUE question et CHAQUE option, fournis les traductions en Français, Arabe et Anglais.
        Domaines possibles : {$domainsStr}. 
        Format attendu (JSON uniquement) :
        [
            {
                \"text\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"},
                \"options\": [
                    {\"text\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"}, \"domain_name\": \"Nom du domaine\"}
                ]
            }
        ]";

        try {
            $text = $this->generateContent($prompt, 90);
            $start = strpos($text, '[');
            $end = strrpos($text, ']');
            if ($start !== false && $end !== false) {
                $json = substr($text, $start, $end - $start + 1);
                return json_decode($json, true) ?: [];
            }
            return [];
        } catch (\Exception $e) {
            Log::error("AiService generateTestQuestions Error: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Translate text to a target language.
     * Uses Gemini if API key is available, falls back to MyMemory (free) otherwise.
     */
    public function translateText($text, $targetLanguage)
    {
        if (!$text) return $text;

        // Try Gemini first if API key is available
        if ($this->apiKey) {
            $langMap = ['fr' => 'Français', 'ar' => 'Arabe', 'en' => 'Anglais'];
            $targetLangStr = $langMap[$targetLanguage] ?? 'Français';

            $prompt = "Traduis le texte suivant en $targetLangStr. 
            IMPORTANT : Retourne UNIQUEMENT le texte traduit, rien d'autre. Pas de guillemets autour sauf si nécessaire.
            Texte à traduire : \"$text\"";

            try {
                $translated = $this->generateContent($prompt, 30);
                if ($translated) return trim($translated);
            } catch (\Exception $e) {
                Log::error("AiService Translation Error: " . $e->getMessage());
            }
        } else {
            Log::info("AiService: No Gemini key, using MyMemory for translation to $targetLanguage.");
        }

        // Fallback: MyMemory free translation API (no key needed)
        return $this->translateWithMyMemory($text, $targetLanguage);
    }

    /**
     * Translate using the free MyMemory API.
     * Detects source language from text content.
     */
    protected function translateWithMyMemory($text, $targetLanguage)
    {
        if (!$text) return $text;

        $langCodeMap = ['fr' => 'fr', 'ar' => 'ar', 'en' => 'en'];
        $targetCode = $langCodeMap[$targetLanguage] ?? 'en';

        // Detect source language by checking character ranges
        $hasArabic = preg_match('/[\x{0600}-\x{06FF}]/u', $text);
        $hasFrenchSpecial = preg_match('/[àâçéèêëîïôùûüæœ]/ui', $text);

        if ($hasArabic) {
            $sourceCodes = ['ar|' . $targetCode];
        } elseif ($hasFrenchSpecial) {
            $sourceCodes = ['fr|' . $targetCode, 'fr-FR|' . $targetCode];
        } else {
            // Could be English or generic Latin; try multiple
            $sourceCodes = ['en|' . $targetCode, 'fr|' . $targetCode];
        }

        foreach ($sourceCodes as $langpair) {
            try {
                $encodedText = urlencode(mb_substr($text, 0, 500)); // MyMemory has a 500 char limit per request
                $url = "https://api.mymemory.translated.net/get?q={$encodedText}&langpair={$langpair}";

                $response = Http::withoutVerifying()->timeout(15)->get($url);

                if ($response->successful()) {
                    $data = $response->json();
                    $translated = $data['responseData']['translatedText'] ?? null;
                    $status = $data['responseStatus'] ?? 0;

                    if ($translated && $status == 200 && $translated !== $text) {
                        // Handle long text: MyMemory truncates at 500 chars
                        if (mb_strlen($text) > 500) {
                            // For long content, translate in chunks
                            $chunks = mb_str_split($text, 490);
                            $translatedChunks = [$translated]; // first chunk already translated
                            array_shift($chunks); // remove first chunk (already translated)
                            foreach ($chunks as $chunk) {
                                $enc = urlencode($chunk);
                                $r = Http::withoutVerifying()->timeout(15)->get("https://api.mymemory.translated.net/get?q={$enc}&langpair={$langpair}");
                                if ($r->successful()) {
                                    $d = $r->json();
                                    $t = $d['responseData']['translatedText'] ?? $chunk;
                                    $translatedChunks[] = $t;
                                } else {
                                    $translatedChunks[] = $chunk;
                                }
                            }
                            return implode(' ', $translatedChunks);
                        }
                        return $translated;
                    }
                }
            } catch (\Exception $e) {
                Log::error("MyMemory Translation Error: " . $e->getMessage());
            }
        }

        Log::warning("All translations failed for: " . mb_substr($text, 0, 30) . "..., returning original.");
        return $text;
    }

    /**
     * Translate multiple fields in an array.
     */
    public function translateFields(array $fields, $targetLanguage)
    {
        $translated = [];
        foreach ($fields as $key => $value) {
            if (is_string($value) && !empty($value)) {
                $translated[$key] = $this->translateText($value, $targetLanguage);
            } else {
                $translated[$key] = $value;
            }
        }
        return $translated;
    }

    /**
     * Translate a question and its options.
     */
    public function translateQuestion(array $questionData, $targetLanguage)
    {
        $langMap = ['fr' => 'Français', 'ar' => 'Arabe', 'en' => 'Anglais'];
        $targetLangStr = $langMap[$targetLanguage] ?? 'Français';

        $prompt = "Traduis cette question et ses options en $targetLangStr.
        IMPORTANT : Retourne UNIQUEMENT un objet JSON pur, sans texte autour.
        Format : {\"question_text\": \"...\", \"options\": [{\"option_text\": \"...\"}]}
        Données : " . json_encode($questionData);

        try {
            $text = $this->generateContent($prompt);
            $start = strpos($text, '{');
            $end = strrpos($text, '}');
            if ($start !== false && $end !== false) {
                $json = substr($text, $start, $end - $start + 1);
                return json_decode($json, true);
            }
            return null;
        } catch (\Exception $e) {
            Log::error("AiService Question Translation Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Translate a quiz (title, description, questions, answers).
     * Uses Gemini for bulk translation if key is available, falls back to field-by-field MyMemory.
     */
    public function translateQuiz(array $quizData, $targetLanguage)
    {
        // If Gemini key available, try bulk translation
        $this->refreshKey();
        if ($this->apiKey) {
            $langMap = ['fr' => 'Français', 'ar' => 'Arabe', 'en' => 'Anglais'];
            $targetLangStr = $langMap[$targetLanguage] ?? 'Français';

            $prompt = "Traduis ce quiz en $targetLangStr.
            IMPORTANT : Retourne UNIQUEMENT un objet JSON pur.
            Format : {
                \"title\": \"...\", 
                \"description\": \"...\", 
                \"questions\": [
                    {
                        \"question_text\": \"...\", 
                        \"answers\": [
                            {\"answer_text\": \"...\", \"is_correct\": true/false}
                        ]
                    }
                ]
            }
            Données : " . json_encode($quizData);

            try {
                $text = $this->generateContent($prompt, 60);
                $start = strpos($text, '{');
                $end = strrpos($text, '}');
                if ($start !== false && $end !== false) {
                    $json = substr($text, $start, $end - $start + 1);
                    $decoded = json_decode($json, true);
                    if ($decoded) return $decoded;
                }
            } catch (\Exception $e) {
                Log::error("AiService Quiz Translation Error: " . $e->getMessage());
            }
        }

        // Fallback: translate field by field using MyMemory
        $result = [
            'title' => $this->translateWithMyMemory($quizData['title'] ?? '', $targetLanguage),
            'description' => $this->translateWithMyMemory($quizData['description'] ?? '', $targetLanguage),
            'questions' => []
        ];

        foreach ($quizData['questions'] ?? [] as $q) {
            $translatedQ = [
                'question_text' => $this->translateWithMyMemory($q['question_text'] ?? '', $targetLanguage),
                'answers' => []
            ];
            foreach ($q['answers'] ?? [] as $a) {
                $translatedQ['answers'][] = [
                    'answer_text' => $this->translateWithMyMemory($a['answer_text'] ?? '', $targetLanguage),
                    'is_correct' => $a['is_correct']
                ];
            }
            $result['questions'][] = $translatedQ;
        }

        return $result;
    }
}
