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

        $domainNames = $domains->pluck('name')->toArray();
        
        // Create a normalized map (lowercase keys)
        $domainMap = [];
        foreach ($domains as $d) {
            $domainMap[strtolower(trim($d->name))] = $d->id;
        }

        $aiQuestions = $this->aiService->generateTestQuestions($domainNames, $request->count);

        if (empty($aiQuestions)) {
            return response()->json(['questions' => []]);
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
            foreach ($request->questions as $qData) {
                // Create the question
                $question = OrientationQuestion::create([
                    'question_text' => $qData['text']
                ]);

                // Create options for this question
                foreach ($qData['options'] as $oData) {
                    if (isset($oData['domain_id'])) {
                        OrientationOption::create([
                            'orientation_question_id' => $question->id,
                            'option_text' => $oData['text'],
                            'domain_id' => $oData['domain_id'],
                            'points' => 5 // Global points for orientation tests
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
