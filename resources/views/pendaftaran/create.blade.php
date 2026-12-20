@extends('layouts.app')

@section('content')
<h1>Pendaftaran Pasien</h1>

<form method="POST" action="{{ route('pendaftaran.store') }}">
    @csrf

    <div>
        <label>Pasien</label>
        <select name="patient_id">
            <option value="">-- Pilih Pasien --</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                    {{ $patient->name }} ({{ $patient->medical_record_number }})
                </option>
            @endforeach
        </select>
        @error('patient_id') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Dokter</label>
        <select name="doctor_id">
            <option value="">-- Pilih Dokter --</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                    {{ $doctor->name }}
                </option>
            @endforeach
        </select>
        @error('doctor_id') <div>{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Keluhan</label>
        <textarea name="complaint">{{ old('complaint') }}</textarea>
        @error('complaint') <div>{{ $message }}</div> @enderror
    </div>

    <button type="submit">Daftarkan</button>
    <a href="{{ route('pendaftaran.index') }}">Batal</a>
</form>
@endsection