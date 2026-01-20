<?php

namespace App\Http\Controllers;

use App\Models\Polyclinic;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PolyclinicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $polyclinics = Polyclinic::latest()->paginate(15);

        return view('polyclinics.index', compact('polyclinics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('polyclinics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'name'      => 'required|string|max:255',
                'code'      => [
                    'required',
                    'string',
                    'max:10',
                    'regex:/^[A-Z0-9]+$/',
                    'unique:polyclinics,code',
                ],
                'is_active' => 'required|boolean',
            ],
            [
                'code.regex' => 'Kode Poliklinik harus menggunakan huruf kapital!',
            ]
        );

        Polyclinic::create($validated);

        return redirect()
            ->route('polyclinics.index')
            ->with('success', 'Poliklinik berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Polyclinic $polyclinic)
    {
        return view('polyclinics.show', compact('polyclinic'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Polyclinic $polyclinic)
    {
        return view('polyclinics.edit', compact('polyclinic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Polyclinic $polyclinic)
    {
        $validated = $request->validate(
            [
                'name'      => 'required|string|max:255',
                'code'      => [
                    'required',
                    'string',
                    'max:10',
                    'regex:/^[A-Z0-9]+$/',
                    Rule::unique('polyclinics', 'code')->ignore($polyclinic->id),
                ],
                'is_active' => 'required|boolean',
            ],
            [
                'code.regex' => 'Kode Poliklinik harus menggunakan huruf kapital!',
            ]
        );

        $polyclinic->update($validated);

        return redirect()
            ->route('polyclinics.index')
            ->with('success', 'Poliklinik berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Polyclinic $polyclinic)
    {
        $polyclinic->delete();

        return redirect()
            ->route('polyclinics.index')
            ->with('success', 'Poliklinik berhasil dihapus');
    }

    /**
     * Update status aktif/nonaktif via AJAX
     */
    public function updateStatus(Request $request, Polyclinic $polyclinic)
    {
        $request->validate([
            'is_active' => 'required|boolean'
        ]);

        $polyclinic->update([
            'is_active' => $request->is_active
        ]);

        return response()->json([
            'success'   => true,
            'is_active' => $polyclinic->is_active
        ]);
    }
}
