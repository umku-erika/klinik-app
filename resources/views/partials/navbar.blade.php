<header>
    <h2>Sistem Informasi Klinik</h2>
</header>
<nav>
    @auth
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('pasien.index') }}">Pasien</a>
        <a href="{{ route('dokter.index') }}">Dokter</a>
        <a href="{{ route('poli.index') }}">Poli</a>

        <span>Halo, {{ Auth::user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth

    @guest
        <a href="{{ route('login') }}">Login</a>
    @endguest
</nav>