<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        return response()->json(Formation::with('domain')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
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

        $formation = Formation::create([
            'domain_id' => $validated['domain_id'],
            'title' => $titleTranslations,
            'description' => $descTranslations,
            'image' => $validated['image'] ?? null,
        ]);

        return response()->json($formation, 201);
    }

    public function show(Formation $formation)
    {
        return response()->json($formation->load('domain', 'courses'));
    }

    public function update(Request $request, Formation $formation)
    {
        $validated = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'language' => 'required|in:fr,ar,en',
        ]);
        
        $formation->update($validated);
        return response()->json($formation);
    }

    public function destroy(Formation $formation)
    {
        $formation->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
