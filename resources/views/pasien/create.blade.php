@extends('layouts.app')

@section('content')
<h1>Tambah Pasien</h1>

<form action="{{ route('pasien.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>No. Rekam Medis</label>
        <input type="text" name="medical_record_number" value="{{ old('medical_record_number') }}">
        @error('medical_record_number')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name') }}">
        @error('name')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Jenis Kelamin</label>
        <select name="gender">
            <option value="">-- Pilih --</option>
            <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
            <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
        </select>
        @error('gender')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="birth_date" value="{{ old('birth_date') }}">
        @error('birth_date')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Alamat</label>
        <textarea name="address">{{ old('address') }}</textarea>
        @error('address')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Telepon</label>
        <input type="text" name="phone" value="{{ old('phone') }}">
        @error('phone')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Foto</label>
        <input type="file" name="photo">
        @error('photo')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('pasien.index') }}">Batal</a>
</form>
@endsection