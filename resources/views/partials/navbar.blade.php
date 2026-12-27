<header>
    <h2>Sistem Informasi Klinik</h2>
</header>
<nav>
    @auth
        <a href="{{ route('dashboard') }}">Dashboard</a>

        @if (in_array(Auth::user()->role, ['admin', 'registration']))
            <a href="{{ route('pasien.index') }}">Pasien</a>
            <a href="{{ route('laporan.pendaftaran') }}">Laporan</a>
        @endif

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('dokter.index') }}">Dokter</a>
            <a href="{{ route('poli.index') }}">Poli</a>
        @endif

        @php
            $roleLabels = [
                'admin' => 'Admin',
                'registration' => 'Petugas Pendaftaran',
                'doctor' => 'Dokter',
                'pharmacist' => 'Apoteker',
                'cashier' => 'Kasir',
            ];
        @endphp

        <span>
            {{ Auth::user()->name }}
            ({{ $roleLabels[Auth::user()->role] ?? Auth::user()->role }})
        </span>

        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}">Login</a>
    @endguest
</nav>