<div class="sidebar">

    <div class="logo">
        <h2>ADMIN</h2>
    </div>

    <ul class="menu">

        <li>
            <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt"></i>
                Dashboard
            </a>
        </li>

        {{-- Produk Section --}}
        <li class="menu-section">PRODUK</li>

        <li>
            <a href="/dashboard/produk" class="{{ request()->is('dashboard/produk*') ? 'active' : '' }}">
                <i class="fa fa-box-open"></i>
                Produk
            </a>
        </li>

        <li>
            <a href="/dashboard/kategori" class="{{ request()->is('dashboard/kategori*') ? 'active' : '' }}">
                <i class="fa fa-folder-open"></i>
                Kategori
            </a>
        </li>

        <li>
            <a href="/dashboard/jenis" class="{{ request()->is('dashboard/jenis*') ? 'active' : '' }}">
                <i class="fa fa-layer-group"></i>
                Jenis Produk
            </a>
        </li>

        {{-- Stok Section --}}
        <li class="menu-section">STOK</li>

        <li>
            <a href="/dashboard/stok/masuk" class="{{ request()->is('dashboard/stok/masuk*') ? 'active' : '' }}">
                <i class="fa fa-arrow-circle-down" style="color:#10b981"></i>
                Produk Masuk
            </a>
        </li>

        <li>
            <a href="/dashboard/stok/keluar" class="{{ request()->is('dashboard/stok/keluar*') ? 'active' : '' }}">
                <i class="fa fa-arrow-circle-up" style="color:#f59e0b"></i>
                Produk Keluar
            </a>
        </li>

        {{-- Konten Section --}}
        <li class="menu-section">KONTEN</li>

        <li>
            <a href="/dashboard/berita" class="{{ request()->is('dashboard/berita*') ? 'active' : '' }}">
                <i class="fa fa-newspaper"></i>
                Berita
            </a>
        </li>

        <li>
            <a href="/adminuser" class="{{ request()->is('adminuser*') ? 'active' : '' }}">
                <i class="fa fa-users"></i>
                User
            </a>
        </li>

        {{-- Logout --}}
        <li class="menu-section"></li>

        <li>
            <a href="/logout">
                <i class="fa fa-sign-out-alt"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<style>
.menu-section {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    color: rgba(255,255,255,0.35);
    text-transform: uppercase;
    padding: 16px 20px 6px;
    list-style: none;
}
.menu a.active {
    background: rgba(255,255,255,0.15);
    color: #fff;
    border-left: 3px solid #fff;
}
</style>