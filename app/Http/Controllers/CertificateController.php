<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Certificate;
use App\Models\Formation;
use App\Models\LessonProgress;
use App\Models\UserQuizAnswer;
use App\Models\Quiz;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\CertificateMail;

class CertificateController extends Controller
{
    public function generate(Request $request, $formationId)
    {
        $user = $request->user();
        $formation = Formation::with('courses.lessons')->findOrFail($formationId);

        // 1. Check if all lessons are completed
        $totalLessons = 0;
        foreach ($formation->courses as $course) {
            $totalLessons += $course->lessons->count();
        }

        $completedLessonsCount = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', function($query) use ($formationId) {
                $query->select('lessons.id')
                    ->from('lessons')
                    ->join('courses', 'lessons.course_id', '=', 'courses.id')
                    ->where('courses.formation_id', $formationId);
            })
            ->count();

        if ($totalLessons === 0 || $completedLessonsCount < $totalLessons) {
            return response()->json(['message' => 'Vous devez terminer toutes les leçons pour obtenir un certificat.'], 403);
        }

        // 2. Check if quiz is passed
        $quiz = Quiz::where('formation_id', $formationId)->first();
        if (!$quiz) {
            return response()->json(['message' => 'Aucun quiz trouvé pour cette formation.'], 404);
        }

        $userQuizAnswers = UserQuizAnswer::where('user_id', $user->id)->where('quiz_id', $quiz->id)->get();
        $totalQuestions = $quiz->questions()->count();
        $correctAnswers = $userQuizAnswers->where('is_correct', true)->count();

        $percentage = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;

        if ($percentage < $quiz->passing_score) {
            return response()->json(['message' => 'Vous devez réussir le quiz pour obtenir un certificat.'], 403);
        }

        // 3. Generate Certificate record if not exists
        $certificate = Certificate::firstOrCreate(
            ['user_id' => $user->id, 'formation_id' => $formationId],
            [
                'certificate_number' => 'CERT-' . strtoupper(Str::random(10)),
                'issued_at' => now()
            ]
        );

        // Send email automatically
        try {
            // Note: In production, ensure MAIL_MAILER is set to smtp, mailgun, etc. in .env
            Mail::to($user->email)->send(new CertificateMail($certificate));
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'envoi de l\'email de certificat : ' . $e->getMessage());
        }

        $token = $request->bearerToken();
        $downloadUrl = url("/api/certificates/{$certificate->id}/download");
        if ($token) {
            $downloadUrl .= "?token={$token}";
        }

        return response()->json([
            'message' => 'Certificat généré avec succès et envoyé par email.',
            'certificate' => $certificate,
            'download_url' => $downloadUrl
        ]);
    }

    public function download(Request $request, $id)
    {
        $user = $request->user();

        // If not authenticated via header, check for token in query string (common for browser download links)
        if (!$user && $request->has('token')) {
            $tokenStr = $request->query('token');
            $accessToken = \Laravel\Sanctum\PersonalAccessToken::findToken($tokenStr);
            if ($accessToken && $accessToken->tokenable) {
                $user = $accessToken->tokenable;
            }
        }

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $certificate = Certificate::with(['user', 'formation'])->findOrFail($id);

        // Security check: Only the owner or an admin can download the certificate
        if ($certificate->user_id !== $user->id && $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized.'], 403);
        }

        $lang = $certificate->user->preferred_language ?? 'fr';
        $title = $certificate->formation->title;
        $localizedTitle = (is_array($title) ? ($title[$lang] ?? $title['fr'] ?? $title['ar'] ?? $title['en'] ?? '') : $title);

        $data = [
            'user_name' => $certificate->user->name,
            'formation_title' => $localizedTitle,
            'date' => $certificate->issued_at->format('d/m/Y'),
            'certificate_number' => $certificate->certificate_number,
            'lang' => $lang,
        ];

        $templateName = 'certificate_' . $lang;
        // Fallback to default certificate if template not found
        $view = view()->exists($templateName) ? $templateName : 'certificate';

        $pdf = Pdf::loadView($view, $data);
        return $pdf->download('Certificat_' . Str::slug($localizedTitle) . '.pdf');
    }
}
