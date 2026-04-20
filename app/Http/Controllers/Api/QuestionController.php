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
            'options' => 'required|array|min:2',
            'options.*.option_text' => 'required|string',
            'options.*.domain_id' => 'required|exists:domains,id',
            'options.*.points' => 'required|integer',
        ]);

        return DB::transaction(function () use ($validated) {
            $question = OrientationQuestion::create([
                'question_text' => $validated['question_text']
            ]);

            foreach ($validated['options'] as $optionData) {
                $question->options()->create($optionData);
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
            'options' => 'required|array|min:2',
            'options.*.id' => 'sometimes',
            'options.*.option_text' => 'required|string',
            'options.*.domain_id' => 'required|exists:domains,id',
            'options.*.points' => 'required|integer',
        ]);

        return DB::transaction(function () use ($validated, $question) {
            $question->update([
                'question_text' => $validated['question_text']
            ]);

            // Simple approach: delete old options and create new ones
            // Or more complex: update existing and delete missing.
            // For MVP, we'll replace them.
            $question->options()->delete();

            foreach ($validated['options'] as $optionData) {
                $question->options()->create($optionData);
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
