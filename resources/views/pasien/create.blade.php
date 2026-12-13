<form action="{{ route('pasien.store') }}" method="POST">
 @csrf
 <label>No. Rekam Medis</label>
 <input type="text"
 name="medical_record_number"
 value="{{ old('medical_record_number') }}">
 <label>Nama</label>
 <input type="text"
 name="name"
 value="{{ old('name') }}">
  <label>jenis kelamin</label>
 <input type="text"
 name="gender"
 value="{{ old('gender') }}">
 <button type="submit">Simpan</button>
</form>
