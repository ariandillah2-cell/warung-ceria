<nav class="navbar">
    <div class="navbar-left">
        <img src="{{ asset('images/852b22ca-9b2b-4031-9aba-304aece35288.webp') }}"  alt="Logo Warung Ceria" class="navbar-logo">
        <span class="navbar-title">Warung Ceria</span>
    </div>

    <div class="navbar-right">
        <a href="/dashboard">Dashboard</a>
        <a href="/produk">Produk</a>
        <a href="/kategori">Kategori</a>
        <a href="/transaksi">Transaksi</a>
        <a href="/logout">Logout</a>
    </div>
</nav>

<style>
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 24px;
    background: #2563eb;
    color: white;
}

.navbar-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.navbar-logo {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    object-fit: contain;
}

.navbar-title {
    font-size: 20px;
    font-weight: bold;
}

.navbar-right a {
    color: white;
    margin-left: 18px;
    text-decoration: none;
    font-weight: 500;
}

.navbar-right a:hover {
    text-decoration: underline;
}
</style>
