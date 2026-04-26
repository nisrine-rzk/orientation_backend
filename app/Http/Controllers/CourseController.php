<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return response()->json(Course::with('formation')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'duration' => 'nullable|string',
            'language' => 'required|in:fr,ar,en', // Source lang
        ]);
        
        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $titleTranslations = [];
        $descTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $titleTranslations[$lang] = $validated['title'];
                $descTranslations[$lang] = $validated['description'] ?? '';
            } else {
                $titleTranslations[$lang] = $aiService->translateText($validated['title'], $lang);
                $descTranslations[$lang] = $aiService->translateText($validated['description'] ?? '', $lang);
            }
        }

        $course = Course::create([
            'formation_id' => $validated['formation_id'],
            'title' => $titleTranslations,
            'description' => $descTranslations,
            'image' => $validated['image'] ?? null,
            'duration' => $validated['duration'] ?? null,
        ]);

        return response()->json($course, 201);
    }

    public function show(Course $course)
    {
        return response()->json($course->load('formation', 'lessons'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'formation_id' => 'required|exists:formations,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'duration' => 'nullable|string',
            'language' => 'required|in:fr,ar,en', // Source lang
        ]);
        
        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $titleTranslations = [];
        $descTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $titleTranslations[$lang] = $validated['title'];
                $descTranslations[$lang] = $validated['description'] ?? '';
            } else {
                $titleTranslations[$lang] = $aiService->translateText($validated['title'], $lang);
                $descTranslations[$lang] = $aiService->translateText($validated['description'] ?? '', $lang);
            }
        }

        $course->update([
            'formation_id' => $validated['formation_id'],
            'title' => $titleTranslations,
            'description' => $descTranslations,
            'image' => $validated['image'] ?? $course->image,
            'duration' => $validated['duration'] ?? $course->duration,
        ]);

        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }

    public function byFormation(Request $request, $formationId)
    {
        $courses = Course::where('formation_id', $formationId)
            ->get();
        return response()->json($courses);
    }
}
