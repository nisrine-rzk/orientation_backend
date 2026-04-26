<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use App\Models\OrientationQuestion;
use App\Models\OrientationOption;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AiController extends Controller
{
    protected $aiService;

    public function __construct(AiService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function generateQuestions(Request $request)
    {
        $request->validate([
            'count' => 'required|integer|min:1|max:10',
        ]);

        $domains = Domain::all();
        if ($domains->isEmpty()) {
            return response()->json(['error' => 'Aucun domaine trouvé en base de données.'], 400);
        }

        $lang = $request->header('Accept-Language', 'fr');
        if (!in_array($lang, ['fr', 'ar', 'en'])) $lang = 'fr';

        // Extract localized domain names
        $domainNames = [];
        $domainMap = [];
        foreach ($domains as $d) {
            $nameStr = is_array($d->name) ? ($d->name[$lang] ?? $d->name['fr'] ?? $d->name['en'] ?? '') : $d->name;
            if ($nameStr) {
                $domainNames[] = $nameStr;
                $domainMap[strtolower(trim($nameStr))] = $d->id;
            }
        }

        try {
            $aiQuestions = $this->aiService->generateTestQuestions($domainNames, $request->count, $lang);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }

        if (empty($aiQuestions)) {
            return response()->json(['error' => 'La génération n\'a rien produit. Veuillez réessayer.'], 400);
        }

        // Map domain names to IDs for saving later
        foreach ($aiQuestions as &$question) {
            if (!isset($question['options']) || !is_array($question['options'])) {
                continue;
            }
            foreach ($question['options'] as &$option) {
                if (isset($option['domain_name'])) {
                    $normalizedName = strtolower(trim($option['domain_name']));
                    // Force the ID if exact match fails by checking partial matches
                    if (!isset($domainMap[$normalizedName])) {
                        foreach ($domainMap as $name => $id) {
                            if (str_contains($normalizedName, $name) || str_contains($name, $normalizedName)) {
                                $option['domain_id'] = $id;
                                break;
                            }
                        }
                    } else {
                        $option['domain_id'] = $domainMap[$normalizedName];
                    }
                }
                
                // Final fallback: if still no ID, use the first domain available
                if (!isset($option['domain_id'])) {
                    $option['domain_id'] = $domains->first()->id;
                }
                $option['points'] = 5;
            }
        }

        return response()->json([
            'questions' => $aiQuestions
        ]);
    }

    public function saveQuestions(Request $request)
    {
        // Flexible validation to avoid 422
        $request->validate([
            'questions' => 'required|array',
            'questions.*.text' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $lang = $request->header('Accept-Language', 'fr');
            if (!in_array($lang, ['fr', 'ar', 'en'])) $lang = 'fr';
            $languages = ['fr', 'ar', 'en'];

            foreach ($request->questions as $qData) {
                // Prepare translations
                $qTextTranslations = [];
                foreach ($languages as $l) {
                    if ($l === $lang) {
                        $qTextTranslations[$l] = $qData['text'];
                    } else {
                        $qTextTranslations[$l] = $this->aiService->translateText($qData['text'], $l);
                    }
                }

                // Create the question
                $question = OrientationQuestion::create([
                    'question_text' => $qTextTranslations
                ]);

                // Create options for this question
                foreach ($qData['options'] as $oData) {
                    if (isset($oData['domain_id'])) {
                        $oTextTranslations = [];
                        foreach ($languages as $l) {
                            if ($l === $lang) {
                                $oTextTranslations[$l] = $oData['text'];
                            } else {
                                $oTextTranslations[$l] = $this->aiService->translateText($oData['text'], $l);
                            }
                        }

                        OrientationOption::create([
                            'orientation_question_id' => $question->id,
                            'option_text' => $oTextTranslations,
                            'domain_id' => $oData['domain_id'],
                            'points' => 5
                        ]);
                    }
                }
            }
            DB::commit();
            return response()->json(['message' => 'Questions d\'orientation enregistrées avec succès'], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
