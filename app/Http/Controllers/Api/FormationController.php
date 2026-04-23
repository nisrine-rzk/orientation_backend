<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Formation::with('domain')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string',
        ]);

        $formation = Formation::create($validatedData);

        return response()->json($formation, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return Formation::with('domain')->findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formation = Formation::findOrFail($id);

        $validatedData = $request->validate([
            'domain_id' => 'required|exists:domains,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|string',
        ]);

        $formation->update($validatedData);

        return response()->json($formation);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $formation = Formation::findOrFail($id);
        $formation->delete();

        return response()->json(null, 204);
    }

    /**
     * Get formations by domain ID.
     */
    public function getByDomain($domainId)
    {
        $formations = Formation::where('domain_id', $domainId)
            ->with('domain')
            ->get();
            
        return response()->json($formations);
    }
}
