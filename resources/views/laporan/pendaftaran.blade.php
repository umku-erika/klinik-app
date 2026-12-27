@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@section('content')
<h1>Laporan Pendaftaran</h1>

{{-- X. Filter periode --}}
<form method="GET" action="{{ route('laporan.pendaftaran') }}" style="margin:10px 0;">
    <label>Dari</label>
    <input type="date" name="start_date" value="{{ request('start_date') }}">

    <label>Sampai</label>
    <input type="date" name="end_date" value="{{ request('end_date') }}">

    <button type="submit">Tampilkan</button>
    <a href="{{ route('laporan.pendaftaran') }}">Reset</a>
</form>

@error('start_date')
    <div style="color:#721c24;">{{ $message }}</div>
@enderror
@error('end_date')
    <div style="color:#721c24;">{{ $message }}</div>
@enderror

{{-- AA. Ringkasan --}}
<table border="1" cellpadding="8" cellspacing="0" style="margin-bottom:15px;">
    <tbody>
        <tr>
            <td>Total pendaftaran</td>
            <td>{{ $total }}</td>
        </tr>
        <tr>
            <td>Menunggu</td>
            <td>{{ $waiting }}</td>
        </tr>
        <tr>
            <td>Sedang diperiksa</td>
            <td>{{ $inProgress }}</td>
        </tr>
        <tr>
            <td>Selesai</td>
            <td>{{ $completed }}</td>
        </tr>
    </tbody>
</table>

{{-- Tabel detail --}}
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Keluhan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($registrations as $registration)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $registration->registration_date }}</td>
                <td>{{ $registration->patient->name }}</td>
                <td>{{ $registration->doctor->name }}</td>
                <td>{{ $registration->complaint ?? '-' }}</td>
                <td>{{ $registration->status }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Tidak ada data pada periode ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection