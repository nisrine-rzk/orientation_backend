<?php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        return response()->json(Formation::with('domain')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ]);
        
        $formation = Formation::create($validated);
        return response()->json($formation, 201);
    }

    public function show(Formation $formation)
    {
        return response()->json($formation->load('domain', 'courses'));
    }

    public function update(Request $request, Formation $formation)
    {
        $validated = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ]);
        
        $formation->update($validated);
        return response()->json($formation);
    }

    public function destroy(Formation $formation)
    {
        $formation->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
