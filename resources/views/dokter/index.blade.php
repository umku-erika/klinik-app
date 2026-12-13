@extends('layouts.app')

@section('content')
<h1>Data Dokter</h1>

<form method="GET" action="{{ route('dokter.index') }}" style="margin:10px 0;">
    <select name="poli_id">
        <option value="">Semua Poli</option>
        @foreach ($polis as $poli)
            <option value="{{ $poli->id }}" @selected(request('poli_id') == $poli->id)>
                {{ $poli->name }}
            </option>
        @endforeach
    </select>

    <input type="text" name="poli"
           value="{{ request('poli') }}"
           placeholder="Cari nama poli">

    <button type="submit">Terapkan</button>
    <a href="{{ route('dokter.index') }}">Reset</a>
</form>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Dokter</th>
            <th>Nama</th>
            <th>Spesialisasi</th>
            <th>Poli</th>
            <th>Telepon</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($doctors as $doctor)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $doctor->doctor_code }}</td>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->specialization }}</td>
                <td>{{ $doctor->poli?->name ?? '-' }}</td>
                <td>{{ $doctor->phone ?? '-' }}</td>
                <td>
                    @if ($doctor->is_active)
                        Aktif
                    @else
                        Tidak Aktif
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Belum ada data dokter.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection