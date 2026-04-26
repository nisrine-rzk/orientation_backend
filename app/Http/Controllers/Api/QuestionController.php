<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrientationQuestion;
use App\Models\OrientationOption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    public function index()
    {
        return OrientationQuestion::with('options.domain')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'language' => 'required|in:fr,ar,en', // Source lang
            'options' => 'required|array|min:2',
            'options.*.option_text' => 'required|string',
            'options.*.domain_id' => 'required|exists:domains,id',
            'options.*.points' => 'required|integer',
        ]);

        $sourceLang = $validated['language'];
        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        // Prepare translations for Question and Options
        $questionTranslations = [];
        $optionsTranslations = []; // [option_index => [lang => text]]

        foreach ($languages as $lang) {
            if ($lang === $sourceLang) {
                $questionTranslations[$lang] = $validated['question_text'];
                foreach ($validated['options'] as $idx => $opt) {
                    $optionsTranslations[$idx][$lang] = $opt['option_text'];
                }
            } else {
                $translated = $aiService->translateQuestion([
                    'question_text' => $validated['question_text'],
                    'options' => $validated['options']
                ], $lang);

                if ($translated) {
                    $questionTranslations[$lang] = $translated['question_text'];
                    foreach ($translated['options'] as $idx => $opt) {
                        $optionsTranslations[$idx][$lang] = $opt['option_text'];
                    }
                } else {
                    // Fallback to source lang if translation fails
                    $questionTranslations[$lang] = $validated['question_text'];
                    foreach ($validated['options'] as $idx => $opt) {
                        $optionsTranslations[$idx][$lang] = $opt['option_text'];
                    }
                }
            }
        }

        return DB::transaction(function () use ($questionTranslations, $optionsTranslations, $validated) {
            $question = OrientationQuestion::create([
                'question_text' => $questionTranslations
            ]);

            foreach ($validated['options'] as $idx => $optionData) {
                $question->options()->create([
                    'option_text' => $optionsTranslations[$idx],
                    'domain_id' => $optionData['domain_id'],
                    'points' => $optionData['points']
                ]);
            }

            return $question->load('options.domain');
        });
    }

    public function show(OrientationQuestion $question)
    {
        return $question->load('options.domain');
    }

    public function update(Request $request, OrientationQuestion $question)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'language' => 'required|in:fr,ar,en', // Source lang
            'options' => 'required|array|min:2',
            'options.*.id' => 'sometimes',
            'options.*.option_text' => 'required|string',
            'options.*.domain_id' => 'required|exists:domains,id',
            'options.*.points' => 'required|integer',
        ]);

        $aiService = new \App\Services\AiService();
        $languages = ['fr', 'ar', 'en'];

        // Get translations for all languages
        $dataByLang = [];
        foreach ($languages as $lang) {
            if ($lang === $validated['language']) {
                $dataByLang[$lang] = [
                    'question_text' => $validated['question_text'],
                    'options' => array_map(fn($o) => ['option_text' => $o['option_text']], $validated['options'])
                ];
            } else {
                $translated = $aiService->translateQuestion([
                    'question_text' => $validated['question_text'],
                    'options' => array_map(fn($o) => ['option_text' => $o['option_text']], $validated['options'])
                ], $lang);
                
                $dataByLang[$lang] = $translated ?: [
                    'question_text' => $validated['question_text'],
                    'options' => array_map(fn($o) => ['option_text' => $o['option_text']], $validated['options'])
                ];
            }
        }

        return DB::transaction(function () use ($dataByLang, $validated, $question, $languages) {
            $qTextJson = [];
            foreach ($languages as $lang) {
                $qTextJson[$lang] = $dataByLang[$lang]['question_text'];
            }

            $question->update([
                'question_text' => $qTextJson
            ]);

            $question->options()->delete();

            foreach ($validated['options'] as $idx => $optionData) {
                $optTextJson = [];
                foreach ($languages as $lang) {
                    $optTextJson[$lang] = $dataByLang[$lang]['options'][$idx]['option_text'] ?? $optionData['option_text'];
                }

                $question->options()->create([
                    'option_text' => $optTextJson,
                    'domain_id' => $optionData['domain_id'],
                    'points' => $optionData['points']
                ]);
            }

            return $question->load('options.domain');
        });
    }

    public function destroy(OrientationQuestion $question)
    {
        $question->delete();
        return response()->json(['message' => 'Question deleted']);
    }
}
