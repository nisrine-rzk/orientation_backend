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
        return response()->json(User::all());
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

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Vous ne pouvez pas vous supprimer vous-même.'], 403);
        }
        $user->delete();
        return response()->json(['message' => 'Utilisateur supprimé avec succès.']);
    }
}
