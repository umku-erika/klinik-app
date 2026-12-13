<h1>Data Pendaftaran</h1>

<table border="1" cellpadding="6">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($registrations as $registration)
            <tr>
                <td>{{ $registration->registration_date }}</td>
                <td>{{ $registration->patient->name }}</td>
                <td>{{ $registration->doctor->name }}</td>
                <td>{{ $registration->status }}</td>
            </tr>
        @endforeach
    </tbody>
</table>