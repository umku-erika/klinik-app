<h1>Daftar Dokter</h1>

<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Poli</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($doctors as $doctor)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $doctor->doctor_code }}</td>
                <td>{{ $doctor->name }}</td>
                <td>{{ $doctor->poli?->name ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>