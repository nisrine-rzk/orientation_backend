<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Domain;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    public function index()
    {
        return Domain::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);

        return Domain::create($validated);
    }

    public function show(Domain $domain)
    {
        return $domain;
    }

    public function update(Request $request, Domain $domain)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);

        $domain->update($validated);
        return $domain;
    }

    public function destroy(Domain $domain)
    {
        $domain->delete();
        return response()->json(['message' => 'Domain deleted']);
    }
}
