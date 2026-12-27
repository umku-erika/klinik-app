@extends('layouts.app')

@section('content')
<h1>Edit Pasien</h1>

<form action="{{ route('pasien.update', $pasien->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>No. Rekam Medis</label>
        <input type="text" name="medical_record_number"
               value="{{ old('medical_record_number', $pasien->medical_record_number) }}">
        @error('medical_record_number')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name', $pasien->name) }}">
        @error('name')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Jenis Kelamin</label>
        <select name="gender">
            <option value="L" @selected(old('gender', $pasien->gender) === 'L')>Laki-laki</option>
            <option value="P" @selected(old('gender', $pasien->gender) === 'P')>Perempuan</option>
        </select>
        @error('gender')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', $pasien->birth_date) }}">
        @error('birth_date')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Alamat</label>
        <textarea name="address">{{ old('address', $pasien->address) }}</textarea>
        @error('address')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>No. Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $pasien->phone) }}">
        @error('phone')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label>Foto</label>

        @if ($pasien->photo)
            <div>
                <img src="{{ asset('storage/' . $pasien->photo) }}" alt="Foto pasien" width="100">
            </div>
        @endif

        <input type="file" name="photo">
        @error('photo')
            <div>{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Update</button>
    <a href="{{ route('pasien.index') }}">Batal</a>
</form>
@endsection