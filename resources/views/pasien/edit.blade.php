<h1>Edit Pasien</h1>

<form action="{{ route('pasien.update', $pasien->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>No. Rekam Medis</label>
        <input type="text" name="medical_record_number"
               value="{{ old('medical_record_number', $pasien->medical_record_number) }}">
        @error('medical_record_number') <small>{{ $message }}</small> @enderror
    </div>

    <div>
        <label>Nama</label>
        <input type="text" name="name" value="{{ old('name', $pasien->name) }}">
        @error('name') <small>{{ $message }}</small> @enderror
    </div>

    <div>
        <label>Jenis Kelamin</label>
        <select name="gender">
            <option value="L" {{ old('gender', $pasien->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('gender', $pasien->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>

    <div>
        <label>Tanggal Lahir</label>
        <input type="date" name="birth_date" value="{{ old('birth_date', $pasien->birth_date) }}">
    </div>

    <div>
        <label>Alamat</label>
        <textarea name="address">{{ old('address', $pasien->address) }}</textarea>
    </div>

    <div>
        <label>No. Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $pasien->phone) }}">
    </div>

    <button type="submit">Update</button>
    <a href="{{ route('pasien.index') }}">Batal</a>
</form>