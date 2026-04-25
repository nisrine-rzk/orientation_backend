<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        return response()->json(Lesson::with('course')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string',
            'order' => 'integer',
        ]);
        
        $lesson = Lesson::create($validated);
        return response()->json($lesson, 201);
    }

    public function show(Lesson $lesson)
    {
        return response()->json($lesson->load('course'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'video_url' => 'nullable|string',
            'order' => 'integer',
        ]);
        
        $lesson->update($validated);
        return response()->json($lesson);
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function byCourse($courseId)
    {
        $lessons = Lesson::where('course_id', $courseId)->orderBy('order')->get();
        return response()->json($lessons);
    }

    public function completeLesson(Request $request, $lessonId)
    {
        $user = $request->user();
        \App\Models\LessonProgress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lessonId],
            ['is_completed' => true]
        );

        return response()->json(['message' => 'Leçon marquée comme terminée']);
    }

    public function getProgress(Request $request, $formationId)
    {
        $user = $request->user();
        $formation = \App\Models\Formation::with('courses.lessons')->findOrFail($formationId);
        
        $totalLessons = 0;
        foreach ($formation->courses as $course) {
            $totalLessons += $course->lessons->count();
        }

        $completedLessons = \App\Models\LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', function($query) use ($formationId) {
                $query->select('lessons.id')
                    ->from('lessons')
                    ->join('courses', 'lessons.course_id', '=', 'courses.id')
                    ->where('courses.formation_id', $formationId);
            })
            ->count();

        $percentage = $totalLessons > 0 ? ($completedLessons / $totalLessons) * 100 : 0;

        return response()->json([
            'total_lessons' => $totalLessons,
            'completed_lessons' => $completedLessons,
            'percentage' => round($percentage, 2)
        ]);
    }

    public function generateAI(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'lesson_count' => 'nullable|integer|min:1|max:20'
        ]);

        $course = \App\Models\Course::findOrFail($request->course_id);
        $lessonCount = $request->input('lesson_count', 3);
        $apiKey = config('services.gemini.key');

        if (!$apiKey) {
            return response()->json(['message' => 'Gemini API Key non configurée.'], 500);
        }

        $prompt = "Génère $lessonCount leçons pour un cours intitulé \"{$course->title}\". Description du cours: \"{$course->description}\".
        Retourne UNIQUEMENT un objet JSON pur contenant un tableau 'lessons' avec pour chaque leçon 'title' (string) et 'content' (string formaté en Markdown, assez détaillé).
        Ne génère pas de champs pour les vidéos.
        Format attendu:
        {
            \"lessons\": [
                {
                    \"title\": \"Titre de la leçon\",
                    \"content\": \"Contenu détaillé de la leçon...\"
                }
            ]
        }";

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

                    if ($statusCode === 429) {
                        $lastError = "Quota dépassé pour $model";
                        break;
                    }

                    if ($statusCode === 503) {
                        $lastError = "Modèle $model surchargé (503)";
                        if ($attempt < $maxRetries) {
                            sleep(3);
                            continue;
                        }
                        break;
                    }

                    if ($response->failed()) {
                        $lastError = "Echec API pour $model: " . $response->body();
                        break;
                    }

                    $data = $response->json();
                    $textResponse = $data['candidates'][0]['content']['parts'][0]['text'] ?? '';

                    if (preg_match('/\{.*\}/s', $textResponse, $matches)) {
                        $textResponse = $matches[0];
                    }

                    $lessonsData = json_decode(trim($textResponse), true);

                    if (!$lessonsData || !isset($lessonsData['lessons'])) {
                        $lastError = "Format invalide de $model: " . $textResponse;
                        break;
                    }

                    $order = \App\Models\Lesson::where('course_id', $course->id)->max('order') ?? 0;

                    foreach ($lessonsData['lessons'] as $lData) {
                        $order++;
                        \App\Models\Lesson::create([
                            'course_id' => $course->id,
                            'title' => $lData['title'],
                            'content' => $lData['content'],
                            'video_url' => null,
                            'order' => $order
                        ]);
                    }

                    return response()->json(['message' => 'Leçons générées avec succès']);

                } catch (\Exception $e) {
                    $lastError = $e->getMessage();
                    if ($attempt < $maxRetries) sleep(2);
                }
            }
        }

        return response()->json([
            'message' => 'Erreur lors de la génération par l\'IA.',
            'error' => $lastError
        ], 500);
    }
}
