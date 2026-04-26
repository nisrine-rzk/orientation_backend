<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::with('formation')->get();
        return response()->json($quizzes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'passing_score' => 'integer|min:0|max:100',
            'language' => 'required|in:fr,ar,en', // Source lang
            'questions' => 'required|array|min:1',
            'questions.*.question_text' => 'required|string',
            'questions.*.answers' => 'required|array|min:2',
            'questions.*.answers.*.answer_text' => 'required|string',
            'questions.*.answers.*.is_correct' => 'required|boolean',
        ]);

        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        // Prepare translations
        $quizDataByLang = [];
        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $quizDataByLang[$lang] = [
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? '',
                    'questions' => $validated['questions']
                ];
            } else {
                $quizDataByLang[$lang] = $aiService->translateQuiz([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? '',
                    'questions' => $validated['questions']
                ], $lang) ?: [
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? '',
                    'questions' => $validated['questions']
                ];
            }
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($quizDataByLang, $validated, $languages) {
            $titleJson = [];
            $descJson = [];
            foreach ($languages as $lang) {
                $titleJson[$lang] = $quizDataByLang[$lang]['title'];
                $descJson[$lang] = $quizDataByLang[$lang]['description'];
            }

            $quiz = Quiz::create([
                'formation_id' => $validated['formation_id'],
                'title' => $titleJson,
                'description' => $descJson,
                'passing_score' => $validated['passing_score'] ?? 50,
            ]);

            // For questions, we need to iterate by index across languages
            foreach ($quizDataByLang[$validated['language']]['questions'] as $qIdx => $sourceQ) {
                $qTextJson = [];
                foreach ($languages as $lang) {
                    $qTextJson[$lang] = $quizDataByLang[$lang]['questions'][$qIdx]['question_text'] ?? $sourceQ['question_text'];
                }

                $question = $quiz->questions()->create([
                    'question_text' => $qTextJson
                ]);

                foreach ($sourceQ['answers'] as $aIdx => $sourceA) {
                    $aTextJson = [];
                    foreach ($languages as $lang) {
                        $aTextJson[$lang] = $quizDataByLang[$lang]['questions'][$qIdx]['answers'][$aIdx]['answer_text'] ?? $sourceA['answer_text'];
                    }

                    $question->answers()->create([
                        'answer_text' => $aTextJson,
                        'is_correct' => $sourceA['is_correct']
                    ]);
                }
            }

            return response()->json(['message' => 'Quiz created successfully', 'quiz' => $quiz->load('questions.answers')], 201);
        });
    }

    public function show($id)
    {
        $quiz = Quiz::with('questions.answers')->findOrFail($id);
        return response()->json($quiz);
    }

    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'passing_score' => 'integer|min:0|max:100',
            'language' => 'required|in:fr,ar,en', // Source lang
            'questions' => 'required|array|min:1',
            'questions.*.question_text' => 'required|string',
            'questions.*.answers' => 'required|array|min:2',
            'questions.*.answers.*.answer_text' => 'required|string',
            'questions.*.answers.*.is_correct' => 'required|boolean',
        ]);

        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        // Prepare translations
        $quizDataByLang = [];
        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $quizDataByLang[$lang] = [
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? '',
                    'questions' => $validated['questions']
                ];
            } else {
                $quizDataByLang[$lang] = $aiService->translateQuiz([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? '',
                    'questions' => $validated['questions']
                ], $lang) ?: [
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? '',
                    'questions' => $validated['questions']
                ];
            }
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($quizDataByLang, $validated, $languages, $quiz) {
            $titleJson = [];
            $descJson = [];
            foreach ($languages as $lang) {
                $titleJson[$lang] = $quizDataByLang[$lang]['title'];
                $descJson[$lang] = $quizDataByLang[$lang]['description'];
            }

            $quiz->update([
                'formation_id' => $validated['formation_id'],
                'title' => $titleJson,
                'description' => $descJson,
                'passing_score' => $validated['passing_score'] ?? 50,
            ]);

            // Clean up old questions and answers
            foreach ($quiz->questions as $q) {
                $q->answers()->delete();
            }
            $quiz->questions()->delete();

            // Create new ones with translations
            foreach ($quizDataByLang[$validated['language']]['questions'] as $qIdx => $sourceQ) {
                $qTextJson = [];
                foreach ($languages as $lang) {
                    $qTextJson[$lang] = $quizDataByLang[$lang]['questions'][$qIdx]['question_text'] ?? $sourceQ['question_text'];
                }

                $question = $quiz->questions()->create([
                    'question_text' => $qTextJson
                ]);

                foreach ($sourceQ['answers'] as $aIdx => $sourceA) {
                    $aTextJson = [];
                    foreach ($languages as $lang) {
                        $aTextJson[$lang] = $quizDataByLang[$lang]['questions'][$qIdx]['answers'][$aIdx]['answer_text'] ?? $sourceA['answer_text'];
                    }

                    $question->answers()->create([
                        'answer_text' => $aTextJson,
                        'is_correct' => $sourceA['is_correct']
                    ]);
                }
            }

            return response()->json(['message' => 'Quiz updated successfully', 'quiz' => $quiz->load('questions.answers')], 200);
        });
    }

    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();
        return response()->json(['message' => 'Quiz deleted successfully']);
    }

    public function generateAI(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'question_count' => 'nullable|integer|min:1|max:50',
            'language' => 'nullable|in:fr,ar,en'
        ]);

        $title = $request->title;
        $description = $request->description;
        $questionCount = $request->input('question_count', 5);
        $language = $request->input('language', 'fr');
        $apiKey = config('services.gemini.key');

        if (!$apiKey) {
            return response()->json(['message' => 'Gemini API Key non configurée.'], 500);
        }

        $langMap = ['fr' => 'Français', 'ar' => 'Arabe', 'en' => 'Anglais'];
        $langStr = $langMap[$language];

        $prompt = "Génère un quiz de $questionCount questions à choix multiples (QCM) pour une formation intitulée \"$title\". 
        Description de la formation: \"$description\".
        ATTENTION EXTRÊME : Le texte de toutes les questions et réponses DOIT être RIGOUREUSEMENT rédigé en langue : $langStr.
        
        Chaque question doit avoir exactement 4 options de réponse, dont une seule est correcte.
        Retourne UNIQUEMENT un objet JSON pur (pas de texte avant ou après, pas de blocs de code markdown) au format suivant:
        {
            \"questions\": [
                {
                    \"question_text\": \"Texte de la question\",
                    \"answers\": [
                        {\"answer_text\": \"Réponse 1\", \"is_correct\": true},
                        {\"answer_text\": \"Réponse 2\", \"is_correct\": false},
                        {\"answer_text\": \"Réponse 3\", \"is_correct\": false},
                        {\"answer_text\": \"Réponse 4\", \"is_correct\": false}
                    ]
                }
            ]
        }";

        // List of models to try in order of preference
        $models = [
            'models/gemini-2.5-flash',
            'models/gemini-2.0-flash',
            'models/gemini-2.5-pro',
        ];

        $lastError = '';

        foreach ($models as $model) {
            $maxRetries = 2;
            for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
                try {
                    $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                        ->timeout(30)
                        ->post("https://generativelanguage.googleapis.com/v1beta/$model:generateContent?key=$apiKey", [
                        'contents' => [
                            [
                                'parts' => [
                                    ['text' => $prompt]
                                ]
                            ]
                        ]
                    ]);

                    $statusCode = $response->status();

                    // Rate limit or quota exhausted — skip to next model
                    if ($statusCode === 429) {
                        $lastError = "Quota dépassé pour $model";
                        \Illuminate\Support\Facades\Log::warning("Quota exceeded for $model, trying next.");
                        break; // break retry loop, try next model
                    }

                    // Temporary overload — retry after a pause
                    if ($statusCode === 503) {
                        $lastError = "Modèle $model surchargé (503)";
                        if ($attempt < $maxRetries) {
                            sleep(3);
                            continue; // retry
                        }
                        break; // give up on this model
                    }

                    if ($response->failed()) {
                        $lastError = "Echec API pour $model: " . $response->body();
                        break;
                    }

                    $data = $response->json();
                    $textResponse = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

                    // Extract JSON from potential markdown code blocks or surrounding text
                    if (preg_match('/\{.*\}/s', $textResponse, $matches)) {
                        $textResponse = $matches[0];
                    }

                    $quizData = json_decode(trim($textResponse), true);

                    if (!$quizData || !isset($quizData['questions'])) {
                        $lastError = "Format invalide de $model: " . $textResponse;
                        break;
                    }

                    \Illuminate\Support\Facades\Log::info("AI quiz generated successfully using $model");
                    return response()->json($quizData);

                } catch (\Exception $e) {
                    $lastError = $e->getMessage();
                    \Illuminate\Support\Facades\Log::warning("Exception with $model (attempt $attempt): " . $e->getMessage());
                    if ($attempt < $maxRetries) sleep(2);
                }
            }
        }

        \Illuminate\Support\Facades\Log::error('AI Generation Error (all models failed): ' . $lastError);
        return response()->json([
            'message' => 'Erreur lors de la génération par l\'IA. Tous les modèles sont indisponibles.',
            'error' => $lastError
        ], 500);
    }
}
