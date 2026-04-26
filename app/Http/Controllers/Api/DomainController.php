<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    public function index()
    {
        return Domain::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'language' => 'required|in:fr,ar,en', // Source language
        ]);

        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $nameTranslations = [];
        $descTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $nameTranslations[$lang] = $validated['name'];
                $descTranslations[$lang] = $validated['description'] ?? '';
            } else {
                $nameTranslations[$lang] = $aiService->translateText($validated['name'], $lang);
                $descTranslations[$lang] = $aiService->translateText($validated['description'] ?? '', $lang);
            }
        }

        return Domain::create([
            'name' => $nameTranslations,
            'description' => $descTranslations,
            'icon' => $validated['icon'],
        ]);
    }

    public function show(Domain $domain)
    {
        return $domain;
    }

    public function update(Request $request, Domain $domain)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'language' => 'required|in:fr,ar,en', // Source lang of the edit
        ]);

        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        $nameTranslations = [];
        $descTranslations = [];

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $nameTranslations[$lang] = $validated['name'];
                $descTranslations[$lang] = $validated['description'] ?? '';
            } else {
                $nameTranslations[$lang] = $aiService->translateText($validated['name'], $lang);
                $descTranslations[$lang] = $aiService->translateText($validated['description'] ?? '', $lang);
            }
        }

        $domain->update([
            'name' => $nameTranslations,
            'description' => $descTranslations,
            'icon' => $validated['icon'] ?? $domain->icon,
        ]);

        return $domain;
    }

    public function destroy(Domain $domain)
    {
        $domain->delete();
        return response()->json(['message' => 'Domain deleted']);
    }
}
