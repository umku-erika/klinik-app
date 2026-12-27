@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1>Dashboard Klinik</h1>
<p>Selamat datang di Sistem Informasi Klinik.</p>

@php
    $role = Auth::user()->role;
@endphp

<style>
    .cards { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
    .card { border: 1px solid #999; padding: 12px 16px; min-width: 160px; }
    .card h3 { margin: 0 0 6px; font-size: 1rem; }
    .card strong { font-size: 1.6rem; }
</style>

{{-- Admin: ringkasan umum sistem --}}
@if ($role === 'admin')
    <div class="cards">
        <div class="card">
            <h3>Total Pasien</h3>
            <strong>{{ $totalPatients }}</strong>
        </div>
        <div class="card">
            <h3>Dokter Aktif</h3>
            <strong>{{ $activeDoctors }}</strong>
        </div>
        <div class="card">
            <h3>Jumlah Poli</h3>
            <strong>{{ $totalPolis }}</strong>
        </div>
        <div class="card">
            <h3>Pendaftaran Hari Ini</h3>
            <strong>{{ $todayRegistrations }}</strong>
        </div>
        <div class="card">
            <h3>Menunggu</h3>
            <strong>{{ $waiting }}</strong>
        </div>
        <div class="card">
            <h3>Sedang Diperiksa</h3>
            <strong>{{ $inProgress }}</strong>
        </div>
        <div class="card">
            <h3>Selesai</h3>
            <strong>{{ $completed }}</strong>
        </div>
    </div>
@endif

{{-- Petugas pendaftaran: pendaftaran dan antrean hari ini --}}
@if ($role === 'registration')
    <div class="cards">
        <div class="card">
            <h3>Pendaftaran Hari Ini</h3>
            <strong>{{ $todayRegistrations }}</strong>
        </div>
        <div class="card">
            <h3>Menunggu</h3>
            <strong>{{ $waiting }}</strong>
        </div>
    </div>
@endif

{{-- Dokter: daftar pasien yang perlu diperiksa --}}
@if ($role === 'doctor')
    <div class="cards">
        <div class="card">
            <h3>Pasien Menunggu</h3>
            <strong>{{ $waiting }}</strong>
        </div>
        <div class="card">
            <h3>Sedang Diperiksa</h3>
            <strong>{{ $inProgress }}</strong>
        </div>
    </div>

    <h2>Pasien yang Perlu Diperiksa</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No. Antrean</th>
                <th>Pasien</th>
                <th>Keluhan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($waitingList as $registration)
                <tr>
                    <td>{{ $registration->queue?->queue_number ?? '-' }}</td>
                    <td>{{ $registration->patient->name }}</td>
                    <td>{{ $registration->complaint ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Tidak ada pasien yang menunggu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endif

{{-- Pendaftaran terbaru: admin dan petugas pendaftaran --}}
@if (in_array($role, ['admin', 'registration']))
    <h2>Pendaftaran Terbaru</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>No. Antrean</th>
                <th>Pasien</th>
                <th>Dokter</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($latestRegistrations as $registration)
                <tr>
                    <td>{{ $registration->registration_date }}</td>
                    <td>{{ $registration->queue?->queue_number ?? '-' }}</td>
                    <td>{{ $registration->patient->name }}</td>
                    <td>{{ $registration->doctor->name }}</td>
                    <td>{{ $registration->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada pendaftaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endif
@endsection