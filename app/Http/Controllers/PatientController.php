<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class PatientController extends Controller
{
 public function index(Request $request)
{
    $query = Patient::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('medical_record_number', 'like', "%$search%");
        });
    }

    if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

    $allowedSorts = ['name', 'medical_record_number', 'created_at'];

    $sort = in_array($request->sort, $allowedSorts)
        ? $request->sort
        : 'name';

    $direction = $request->direction === 'desc'
        ? 'desc'
        : 'asc';

    $patients = $query
        ->orderBy($sort, $direction)
        ->paginate(10)
        ->withQueryString();

    return view('pasien.index', compact('patients'));
}

    public function create()
    {
        return view('pasien.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => 'required|unique:patients,medical_record_number',
            'name'       => 'required|max:255',
            'gender'     => 'nullable',
            'birth_date' => 'nullable|date',
            'address'    => 'nullable|string',
            'phone'      => 'nullable|max:20',
        ]);

        Patient::create($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Patient $pasien)
    {
        return view('pasien.show', compact('pasien'));
    }

    public function edit(Patient $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    public function update(Request $request, Patient $pasien)
    {
        $validated = $request->validate([
            'medical_record_number' => [
                'required',
                Rule::unique('patients', 'medical_record_number')->ignore($pasien->id),
            ],
            'name'       => 'required|max:255',
            'gender'     => 'required|in:L,P',
            'birth_date' => 'required|date',
            'address'    => 'nullable|string',
            'phone'      => 'nullable|max:20',
        ]);

        $pasien->update($validated);

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $pasien)
{
    try {
        $pasien->delete();
    } catch (QueryException $e) {
        return redirect()
            ->route('pasien.index')
            ->with('error', 'Pasien tidak bisa dihapus karena masih memiliki data pendaftaran.');
    }

    return redirect()
        ->route('pasien.index')
        ->with('success', 'Data pasien berhasil dihapus.');
}

}