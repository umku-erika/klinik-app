<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $query = Doctor::with('poli');

        if ($request->filled('poli_id')) {
            $query->where('poli_id', $request->poli_id);
        }

        if ($request->filled('poli')) {
            $poli = $request->poli;

            $query->whereHas('poli', function ($q) use ($poli) {
                $q->where('name', 'like', "%$poli%");
            });
        }

        $doctors = $query->get();

        $polis = Poli::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('dokter.index', compact('doctors', 'polis'));
    }
}