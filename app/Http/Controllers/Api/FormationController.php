<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return Formation::with('domain')->get();
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string',
            'language' => 'required|in:fr,ar,en',
        ]);

        $sourceLang = $validatedData['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $titleTranslations = [];
        $descTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $titleTranslations[$lang] = $validatedData['title'];
                $descTranslations[$lang] = $validatedData['description'];
            } else {
                $titleTranslations[$lang] = $aiService->translateText($validatedData['title'], $lang);
                $descTranslations[$lang] = $aiService->translateText($validatedData['description'], $lang);
            }
        }

        $formation = Formation::create([
            'domain_id' => $validatedData['domain_id'],
            'title' => $titleTranslations,
            'description' => $descTranslations,
            'image' => $validatedData['image'] ?? null,
        ]);

        return response()->json($formation, 201);
    }

    public function show(string $id)
    {
        return Formation::with('domain')->findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $formation = Formation::findOrFail($id);

        $validatedData = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string',
            'language' => 'required|in:fr,ar,en',
        ]);

        $sourceLang = $validatedData['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $titleTranslations = [];
        $descTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $titleTranslations[$lang] = $validatedData['title'];
                $descTranslations[$lang] = $validatedData['description'];
            } else {
                $titleTranslations[$lang] = $aiService->translateText($validatedData['title'], $lang);
                $descTranslations[$lang] = $aiService->translateText($validatedData['description'], $lang);
            }
        }

        $formation->update([
            'domain_id' => $validatedData['domain_id'],
            'title' => $titleTranslations,
            'description' => $descTranslations,
            'image' => $validatedData['image'] ?? $formation->image,
        ]);

        return response()->json($formation);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();

        return response()->json(null, 204);
    }

    /**
     * Get formations by domain ID.
     */
    public function getByDomain(Request $request, $domainId)
    {
        $lang = $request->header('Accept-Language', 'fr');
        if (!in_array($lang, ['fr', 'ar', 'en'])) $lang = 'fr';

        $formations = Formation::where('domain_id', $domainId)
            ->with('domain')
            ->get();
            
        return response()->json($formations);
    }
}
