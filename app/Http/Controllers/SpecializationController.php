<?php

namespace App\Http\Controllers;

use App\Models\Specialization;
use Illuminate\Http\Request;

class SpecializationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $specializations = Specialization::orderBy('name')->get();

        return view('specializations.index', compact('specializations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('specializations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:specializations,name',
            'is_active' => 'nullable|boolean',
        ]);

        Specialization::create([
            'name' => $validated['name'],
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('specializations.index')
            ->with('success', 'Spesialisasi berhasil ditambahkan');
    }

    public function show(Specialization $specialization)
    {
        return view('specializations.show', compact('specialization'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Specialization $specialization)
    {
        return view('specializations.edit', compact('specialization'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Specialization $specialization)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:specializations,name,' . $specialization->id,
            'is_active' => 'nullable|boolean',
        ]);

        $specialization->update([
            'name' => $validated['name'],
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('specializations.index')
            ->with('success', 'Spesialisasi berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Specialization $specialization)
    {
        $specialization->delete();

        return redirect()
            ->route('specializations.index')
            ->with('success', 'Spesialisasi berhasil dihapus');
    }

    public function updateStatus(Request $request, Specialization $specialization)
    {
        $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $specialization->update([
            'is_active' => $request->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $specialization->is_active
        ]);
    }
}
