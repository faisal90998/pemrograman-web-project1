<nav class="sidebar">
    <div class="profile">
        <img src="{{ asset('assets/faisal1.jpg') }}" alt="Foto Faisal">
        <h3>{{ $profil->nama }}</h3>
        <p>{{ $profil->program_studi }}</p>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}"><i class="bi bi-house-door"></i>Beranda</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}"><i class="bi bi-person"></i>Tentang Saya</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('keahlian') ? 'active' : '' }}" href="{{ route('keahlian') }}"><i class="bi bi-lightbulb"></i>Keahlian</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('projek') ? 'active' : '' }}" href="{{ route('projek') }}"><i class="bi bi-folder2-open"></i>Projek</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}"><i class="bi bi-telephone"></i>Kontak</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('pesan') ? 'active' : '' }}" href="{{ route('pesan') }}"><i class="bi bi-send"></i>Kirim Pesan</a>
        </li>
    </ul>
</nav>