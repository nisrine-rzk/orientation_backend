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
            'language' => 'required|in:fr,ar,en', // Source lang
        ]);
        
        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $titleTranslations = [];
        $contentTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $titleTranslations[$lang] = $validated['title'];
                $contentTranslations[$lang] = $validated['content'] ?? '';
            } else {
                $titleTranslations[$lang] = $aiService->translateText($validated['title'], $lang);
                $contentTranslations[$lang] = $aiService->translateText($validated['content'] ?? '', $lang);
            }
        }

        $lesson = Lesson::create([
            'course_id' => $validated['course_id'],
            'title' => $titleTranslations,
            'content' => $contentTranslations,
            'video_url' => $validated['video_url'] ?? null,
            'order' => $validated['order'] ?? 0,
        ]);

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
            'language' => 'required|in:fr,ar,en', // Source lang
        ]);
        
        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $titleTranslations = [];
        $contentTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $titleTranslations[$lang] = $validated['title'];
                $contentTranslations[$lang] = $validated['content'] ?? '';
            } else {
                $titleTranslations[$lang] = $aiService->translateText($validated['title'], $lang);
                $contentTranslations[$lang] = $aiService->translateText($validated['content'] ?? '', $lang);
            }
        }

        $lesson->update([
            'course_id' => $validated['course_id'],
            'title' => $titleTranslations,
            'content' => $contentTranslations,
            'video_url' => $validated['video_url'] ?? $lesson->video_url,
            'order' => $validated['order'] ?? $lesson->order,
        ]);

        return response()->json($lesson);
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function byCourse(Request $request, $courseId)
    {
        $lessons = Lesson::where('course_id', $courseId)
            ->orderBy('order')->get();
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
            'lesson_count' => 'nullable|integer|min:1|max:20',
            'language' => 'nullable|in:fr,ar,en'
        ]);

        $course = \App\Models\Course::with('formation')->findOrFail($request->course_id);
        $lessonCount = $request->input('lesson_count', 3);
        $aiService = new \App\Services\AiService();
        $sourceLang = $request->input('language', 'fr');

        $langMap = ['fr' => 'Français', 'ar' => 'Arabe', 'en' => 'Anglais'];
        $langStr = $langMap[$sourceLang];

        $prompt = "Génère $lessonCount leçons pour un cours intitulé \"{$course->title['fr'] ?? $course->title}\".
        Réponds UNIQUEMENT en JSON.
        Format: {\"lessons\": [{\"title\": \"...\", \"content\": \"...\"}]}
        Langue demandée pour le JSON : $langStr";

        // Logic here should ideally call a method in AiService that returns multiple lessons and then we translate them
        // For simplicity, we'll use the existing logic but adapted to JSON
        // Actually, I'll simplify the generateAI to just create one language and then we use AiService to translate

        $apiKey = config('services.gemini.key') ?: \App\Models\Setting::where('key', 'gemini_api_key')->value('value');
        if (!$apiKey) return response()->json(['message' => 'API Key not configured'], 500);

        try {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=$apiKey";
            $response = \Illuminate\Support\Facades\Http::post($url, [
                'contents' => [['parts' => [['text' => $prompt]]]]
            ]);

            if ($response->successful()) {
                $raw = $response->json();
                $text = $raw['candidates'][0]['content']['parts'][0]['text'] ?? '';
                if (preg_match('/\{.*\}/s', $text, $matches)) {
                    $data = json_decode($matches[0], true);
                    if (isset($data['lessons'])) {
                        $order = Lesson::where('course_id', $course->id)->max('order') ?? 0;
                        foreach ($data['lessons'] as $lData) {
                            $order++;
                            
                            $titleTrans = [];
                            $contentTrans = [];
                            foreach (['fr', 'ar', 'en'] as $lang) {
                                if ($lang === $sourceLang) {
                                    $titleTrans[$lang] = $lData['title'];
                                    $contentTrans[$lang] = $lData['content'];
                                } else {
                                    $titleTrans[$lang] = $aiService->translateText($lData['title'], $lang);
                                    $contentTrans[$lang] = $aiService->translateText($lData['content'], $lang);
                                }
                            }

                            Lesson::create([
                                'course_id' => $course->id,
                                'title' => $titleTrans,
                                'content' => $contentTrans,
                                'order' => $order
                            ]);
                        }
                        return response()->json(['message' => 'Leçons générées avec succès']);
                    }
                }
            }
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }

        return response()->json(['message' => 'Echec de la génération'], 500);
    }
}
