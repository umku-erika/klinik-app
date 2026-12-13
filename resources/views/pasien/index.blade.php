@extends('layouts.app')

@section('content')
<h1>Data Pasien</h1>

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

<a href="{{ route('pasien.create') }}">+ Tambah Pasien</a>

<form method="GET" action="{{ route('pasien.index') }}" style="margin:10px 0;">
    <input type="text" name="search"
           value="{{ request('search') }}"
           placeholder="Cari nama / no. rekam medis">

    <select name="gender">
        <option value="">Semua</option>
        <option value="L" @selected(request('gender') === 'L')>Laki-laki</option>
        <option value="P" @selected(request('gender') === 'P')>Perempuan</option>
    </select>

    <select name="sort">
        <option value="name" @selected(request('sort') === 'name')>Nama</option>
        <option value="medical_record_number" @selected(request('sort') === 'medical_record_number')>No. Rekam Medis</option>
        <option value="created_at" @selected(request('sort') === 'created_at')>Terbaru Ditambahkan</option>
    </select>

    <select name="direction">
        <option value="asc" @selected(request('direction') !== 'desc')>A → Z</option>
        <option value="desc" @selected(request('direction') === 'desc')>Z → A</option>
    </select>

   <button type="submit">Terapkan</button>
<a href="{{ route('pasien.index') }}">Reset</a>
</form>
@if (request('search'))
    <p>
        Hasil pencarian:
        <strong>{{ request('search') }}</strong>
    </p>
@endif

<p>
    Menampilkan {{ $patients->count() }}
    dari {{ $patients->total() }} data.
</p>
<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>No</th>
            <th>No. RM</th>
            <th>Nama</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($patients as $patient)
        <tr>
            <td>{{ $patients->firstItem() + $loop->index }}</td>
            <td>{{ $patient->medical_record_number }}</td>
            <td>{{ $patient->name }}</td>
            <td>{{ $patient->phone }}</td>
            <td>
                <a href="{{ route('pasien.edit', $patient->id) }}">Edit</a>

                <form action="{{ route('pasien.destroy', $patient->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Hapus data pasien?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum ada data pasien.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $patients->links('pagination::simple-default') }}
@endsection