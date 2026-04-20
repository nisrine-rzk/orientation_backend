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
            'users' => User::where('role', 'user')->count(),
            'results' => OrientationResult::count(),
        ]);
    }
}
