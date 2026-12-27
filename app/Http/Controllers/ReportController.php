<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function registrations(Request $request)
    {
        // Z. Validasi filter tanggal
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        // Y. Query laporan berdasarkan tanggal
        $query = Registration::with(['patient', 'doctor']);

        if ($request->filled('start_date')) {
            $query->whereDate('registration_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('registration_date', '<=', $request->end_date);
        }

        $registrations = $query
            ->orderBy('registration_date')
            ->get();

        // AA. Ringkasan laporan
        $total = $registrations->count();

        $waiting = $registrations
            ->where('status', 'waiting')
            ->count();

        $inProgress = $registrations
            ->where('status', 'in_progress')
            ->count();

        $completed = $registrations
            ->where('status', 'completed')
            ->count();

        return view('laporan.pendaftaran', compact(
            'registrations',
            'total',
            'waiting',
            'inProgress',
            'completed'
        ));
    }
}