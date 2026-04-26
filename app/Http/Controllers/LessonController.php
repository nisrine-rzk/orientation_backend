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
            'language' => 'nullable'
        ]);

        $course = \App\Models\Course::with('formation')->findOrFail($request->course_id);
        $lessonCount = $request->input('lesson_count', 3);
        $aiService = new \App\Services\AiService();
        $sourceLang = $request->input('language', 'fr');

        // Normalize language (e.g. fr-FR -> fr)
        if (strlen($sourceLang) > 2) {
            $sourceLang = substr($sourceLang, 0, 2);
        }
        if (!in_array($sourceLang, ['fr', 'ar', 'en'])) {
            $sourceLang = 'fr';
        }

        $langMap = ['fr' => 'Français', 'ar' => 'Arabe', 'en' => 'Anglais'];
        $langStr = $langMap[$sourceLang] ?? 'Français';

        $courseTitle = is_array($course->title) ? ($course->title['fr'] ?? $course->title['en'] ?? array_values($course->title)[0]) : $course->title;

        $prompt = "Génère $lessonCount leçons pour un cours intitulé \"$courseTitle\".
        Pour chaque leçon, fournis le titre et le contenu traduit en Français, Arabe et Anglais.
        Réponds UNIQUEMENT en JSON pur, sans texte autour.
        Format attendu :
        {
            \"lessons\": [
                {
                    \"title\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"},
                    \"content\": {\"fr\": \"...\", \"ar\": \"...\", \"en\": \"...\"}
                }
            ]
        }";

        try {
            $text = $aiService->generateContent($prompt, 90);

            if (preg_match('/\{.*\}/s', $text, $matches)) {
                $data = json_decode($matches[0], true);
                if (isset($data['lessons'])) {
                    $order = Lesson::where('course_id', $course->id)->max('order') ?? 0;
                    foreach ($data['lessons'] as $lData) {
                        $order++;
                        Lesson::create([
                            'course_id' => $course->id,
                            'title' => $lData['title'],
                            'content' => $lData['content'],
                            'order' => $order
                        ]);
                    }
                    return response()->json(['message' => 'Leçons générées avec succès']);
                }
            }
            throw new \Exception("Format JSON invalide reçu de l'IA.");
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('AI Lesson Generation Error: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
