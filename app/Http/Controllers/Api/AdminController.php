<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Domain;
use App\Models\OrientationQuestion;
use App\Models\OrientationResult;

class AdminController extends Controller
{
    public function getStats()
    {
        return response()->json([
            'domains' => Domain::count(),
            'questions' => OrientationQuestion::count(),
            'users' => User::count(),
            'results' => OrientationResult::count(),
            'formations' => \App\Models\Formation::count(),
            'courses' => \App\Models\Course::count(),
            'lessons' => \App\Models\Lesson::count(),
            'quizzes' => \App\Models\Quiz::count(),
        ]);
    }
    public function getUsers()
    {
        $users = User::orderBy('created_at', 'desc')->get()->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'created_at' => $user->created_at,
                'formations_count' => 0, 
                'quizzes_count' => 0,
                'certificates_count' => 0,
            ];
        });
        return response()->json($users);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,admin',
        ]);

        $user->update($validated);
        return response()->json($user);
    }

    public function getUserDetails($id)
    {
        $user = User::with(['orientationResults.primaryDomain'])->findOrFail($id);
        return response()->json([
            'user' => $user,
            'orientation' => $user->orientationResults,
            'formations' => [], 
            'quizzes' => [], 
            'certificates' => [] 
        ]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Vous ne pouvez pas vous supprimer vous-même.'], 403);
        }
        
        if ($user->role === 'admin') {
            return response()->json(['error' => 'Impossible de supprimer un administrateur'], 403);
        }

        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé avec succès']);
    }

    public function getRecentActivities()
    {
        $newUsers = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($user) {
                return [
                    'message' => "Inscription : {$user->name}",
                    'date' => $user->created_at,
                    'email' => $user->email
                ];
            });

        $recentResults = OrientationResult::with(['user', 'primaryDomain'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($result) {
                $userName = $result->user ? $result->user->name : 'Anonyme';
                $domainName = $result->primaryDomain ? $result->primaryDomain->name : 'Inconnu';
                return [
                    'message' => "Test complété par {$userName}",
                    'domain' => $domainName,
                    'date' => $result->created_at
                ];
            });

        return response()->json([
            'registrations' => $newUsers,
            'results' => $recentResults
        ]);
    }
}
