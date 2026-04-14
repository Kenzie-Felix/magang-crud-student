<div class="sidebar" id="sidebar">

    <div class="logo">
        <img src="{{ asset('images/logobrin.png') }}" class="logo-img" alt="Logo BRIN">
        <span>BADAN RISET INOVASI NASIONAL</span>
    </div>

    <button class="toggle-btn" onclick="toggleSidebar()">☰</button>

    <div class="menu">

        <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
            <span class="icon">🏠</span>
            <span class="text">Home</span>
        </a>

        <a href="/tentang" class="{{ request()->is('tentang') ? 'active' : '' }}">
            <span class="icon">👥</span>
            <span class="text">Tentang</span>
        </a>

        <a href="/kontak" class="{{ request()->is('kontak') ? 'active' : '' }}">
            <span class="icon">📞</span>
            <span class="text">Kontak</span>
        </a>

    </div>

    <!-- Spacer biar menu tetap di atas walaupun user profile dihapus -->
    <div class="spacer"></div>

</div>