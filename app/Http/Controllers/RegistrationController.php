<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function index()
    {
        $registrations = Registration::with(['patient', 'doctor', 'queue'])
            ->latest()
            ->get();

        return view('pendaftaran.index', compact('registrations'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();

        return view('pendaftaran.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id'  => ['required', 'exists:doctors,id'],
            'complaint'  => ['nullable', 'string'],
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        if (! $doctor->is_active) {
            return back()
                ->withErrors(['doctor_id' => 'Dokter sedang tidak aktif.'])
                ->withInput();
        }

        // Q. Menangani exception
        try {
            DB::transaction(function () use ($validated) {
                $registration = Registration::create([
                    'patient_id'        => $validated['patient_id'],
                    'doctor_id'         => $validated['doctor_id'],
                    'registration_date' => now()->toDateString(),
                    'complaint'         => $validated['complaint'] ?? null,
                    'status'            => 'waiting',
                ]);

                Queue::create([
                    'registration_id' => $registration->id,
                    'queue_number'    => $this->nextQueueNumber(),
                    'status'          => 'waiting',
                ]);
            });

            return redirect()
                ->route('pendaftaran.index')
                ->with('success', 'Pendaftaran berhasil dibuat.');
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->with('error', 'Pendaftaran gagal diproses.')
                ->withInput();
        }
    }

    // O. Validasi transisi status: hanya dari 'waiting'
    public function start(Registration $registration)
    {
        if ($registration->status !== 'waiting') {
            abort(422, 'Pendaftaran tidak dapat mulai diperiksa.');
        }

        DB::transaction(function () use ($registration) {
            $registration->update(['status' => 'in_progress']);

            $registration->queue?->update(['status' => 'in_progress']);
        });

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pemeriksaan dimulai.');
    }

    private function nextQueueNumber(): int
    {
        $lastNumber = Queue::whereDate('created_at', today())
            ->max('queue_number');

        return ($lastNumber ?? 0) + 1;
    }
}