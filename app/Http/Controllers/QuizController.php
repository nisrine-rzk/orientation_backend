<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\UserQuizAnswer;

class QuizController extends Controller
{
    public function showByFormation(Request $request, $formationId)
    {
        $lang = $request->header('Accept-Language', 'fr');
        if (!in_array($lang, ['fr', 'ar', 'en'])) $lang = 'fr';

        $quiz = Quiz::where('formation_id', $formationId)
                    ->where('language', $lang)
                    ->with(['questions' => function($q) use ($lang) {
                        $q->where('language', $lang)->with(['answers' => function($q2) use ($lang) {
                            $q2->where('language', $lang)->select('id', 'quiz_question_id', 'answer_text'); // omit is_correct for students
                        }]);
                    }])->first();

        if (!$quiz) {
            return response()->json(['message' => 'No quiz found for this formation'], 404);
        }

        return response()->json($quiz);
    }

    public function submit(Request $request, $id)
    {
        $validated = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:quiz_questions,id',
            'answers.*.answer_id' => 'required|exists:quiz_answers,id',
        ]);

        $quiz = Quiz::with('questions.answers')->findOrFail($id);
        $user = auth()->user();
        
        $score = 0;
        $totalQuestions = $quiz->questions->count();
        $results = [];

        // Clear previous answers for this quiz
        UserQuizAnswer::where('user_id', $user->id)->where('quiz_id', $quiz->id)->delete();

        foreach ($validated['answers'] as $ansData) {
            $question = $quiz->questions->where('id', $ansData['question_id'])->first();
            if (!$question) continue;

            $answer = $question->answers->where('id', $ansData['answer_id'])->first();
            $isCorrect = $answer ? $answer->is_correct : false;

            if ($isCorrect) {
                $score++;
            }

            UserQuizAnswer::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'quiz_question_id' => $question->id,
                'quiz_answer_id' => $ansData['answer_id'],
                'is_correct' => $isCorrect
            ]);

            $results[] = [
                'question_id' => $question->id,
                'is_correct' => $isCorrect,
                'correct_answer_id' => $question->answers->where('is_correct', true)->first()->id ?? null
            ];
        }

        $percentage = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;
        $passed = $percentage >= $quiz->passing_score;

        return response()->json([
            'message' => 'Quiz submitted successfully',
            'score' => $score,
            'total_questions' => $totalQuestions,
            'percentage' => round($percentage, 2),
            'passed' => $passed,
            'results' => $results
        ]);
    }
}