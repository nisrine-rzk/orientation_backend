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
            'title' => 'required', // Can be string or array (JSON translation)
            'description' => 'nullable',
            'question_count' => 'nullable|integer|min:1|max:50',
            'language' => 'nullable'
        ]);

        $language = $request->input('language', 'fr');
        // Normalize language (e.g. fr-FR -> fr)
        if (strlen($language) > 2) {
            $language = substr($language, 0, 2);
        }
        if (!in_array($language, ['fr', 'ar', 'en'])) {
            $language = 'fr';
        }

        // Extract string if it's a translation object
        $title = $request->title;
        if (is_array($title)) {
            $title = $title[$language] ?? $title['fr'] ?? $title['en'] ?? array_values($title)[0] ?? '';
        }

        $description = $request->description;
        if (is_array($description)) {
            $description = $description[$language] ?? $description['fr'] ?? $description['en'] ?? array_values($description)[0] ?? '';
        }

        $questionCount = $request->input('question_count', 5);
        
        $aiService = new \App\Services\AiService();

        $prompt = "Génère un quiz de $questionCount questions à choix multiples (QCM) pour une formation intitulée \"$title\". 
        Description de la formation: \"$description\".
        
        Pour CHAQUE question et CHAQUE réponse, fournis les traductions en Français, Arabe et Anglais.
        Chaque question doit avoir exactement 4 options de réponse, dont une seule est correcte.
        Retourne UNIQUEMENT un objet JSON pur au format suivant:
        {
            \"questions\": [
                {
                    \"question_text\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"},
                    \"answers\": [
                        {\"answer_text\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"}, \"is_correct\": true},
                        {\"answer_text\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"}, \"is_correct\": false},
                        {\"answer_text\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"}, \"is_correct\": false},
                        {\"answer_text\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"}, \"is_correct\": false}
                    ]
                }
            ]
        }";

        try {
            $textResponse = $aiService->generateContent($prompt, 120);

            if (preg_match('/\{.*\}/s', $textResponse, $matches)) {
                $textResponse = $matches[0];
            }

            $quizData = json_decode(trim($textResponse), true);

            if (!$quizData || !isset($quizData['questions'])) {
                throw new \Exception("Format JSON invalide reçu de l'IA.");
            }

            return response()->json($quizData);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Quiz Generation Error: ' . $e->getMessage());
            return response()->json([
                'message' => 'Erreur lors de la génération par l\'IA.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
