@extends('layouts.app')

@section('content')
<h1>Data Pendaftaran</h1>

@if (session('success'))
    <div style="background:#d4edda; color:#155724; padding:10px; margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div style="background:#f8d7da; color:#721c24; padding:10px; margin-bottom:10px;">
        {{ session('error') }}
    </div>
@endif

<a href="{{ route('pendaftaran.create') }}">+ Daftarkan Pasien</a>

<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>No. Antrean</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($registrations as $registration)
            <tr>
                <td>{{ $registration->registration_date }}</td>
                <td>{{ $registration->queue?->queue_number ?? '-' }}</td>
                <td>{{ $registration->patient->name }}</td>
                <td>{{ $registration->doctor->name }}</td>
                <td>{{ $registration->status }}</td>
                <td>
                    @if ($registration->status === 'waiting')
                        <form method="POST" action="{{ route('pendaftaran.start', $registration->id) }}" style="display:inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Mulai Pemeriksaan</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada data pendaftaran.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection