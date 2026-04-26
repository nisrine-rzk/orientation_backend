<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OrientationQuestion;
use App\Models\OrientationOption;
use App\Models\OrientationResult;
use App\Models\Domain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrientationController extends Controller
{
    public function getQuestions(Request $request)
    {
        return OrientationQuestion::with('options')->get();
    }

    public function submitTest(Request $request)
    {
        $request->validate([
            'answers' => 'required|array',
            'answers.*' => 'required|exists:orientation_options,id',
        ]);

        $scores = [];
        foreach ($request->answers as $optionId) {
            $option = OrientationOption::find($optionId);
            if ($option) {
                $domainId = $option->domain_id;
                $scores[$domainId] = ($scores[$domainId] ?? 0) + $option->points;
            }
        }

        if (empty($scores)) {
            return response()->json(['message' => 'No valid answers provided'], 400);
        }

        // Determine primary domain
        $primaryDomainId = array_keys($scores, max($scores))[0];

        // Prepare detailed scores with domain names
        $detailedScores = [];
        $domains = Domain::all();
        foreach ($domains as $domain) {
            $nameStr = is_array($domain->name) ? ($domain->name['fr'] ?? $domain->name['en'] ?? 'Domaine') : $domain->name;
            $detailedScores[$nameStr] = $scores[$domain->id] ?? 0;
        }

        $result = OrientationResult::create([
            'user_id' => Auth::id(),
            'primary_domain_id' => $primaryDomainId,
            'scores' => $detailedScores,
        ]);

        return response()->json($result->load('primaryDomain'));
    }

    public function getResults()
    {
        return Auth::user()->orientationResults()->with('primaryDomain')->latest()->get();
    }

    public function getLatestResult()
    {
        $result = Auth::user()->orientationResults()->with('primaryDomain')->latest()->first();
        
        if ($result && $result->primaryDomain) {
            $result->recommended_formations = \App\Models\Formation::where('domain_id', $result->primary_domain_id)->get();
        } else if ($result) {
            $result->recommended_formations = [];
        }
        
        return $result;
    }
}
