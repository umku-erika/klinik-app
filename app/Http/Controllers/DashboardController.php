<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalPatients' => Patient::count(),

            'activeDoctors' => Doctor::where('is_active', true)->count(),

            'totalPolis' => Poli::count(),

            'todayRegistrations' => Registration::whereDate('registration_date', today())
                ->count(),

            'waiting' => Registration::whereDate('registration_date', today())
                ->where('status', 'waiting')
                ->count(),

            'inProgress' => Registration::whereDate('registration_date', today())
                ->where('status', 'in_progress')
                ->count(),

            'completed' => Registration::whereDate('registration_date', today())
                ->where('status', 'completed')
                ->count(),

            'latestRegistrations' => Registration::with(['patient', 'doctor', 'queue'])
                ->latest('registration_date')
                ->limit(5)
                ->get(),

            'waitingList' => Registration::with(['patient', 'queue'])
                ->whereDate('registration_date', today())
                ->where('status', 'waiting')
                ->get(),
        ];

        return view('dashboard', $data);
    }
}