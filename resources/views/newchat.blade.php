<!-- ================= SISI KIRI: DAFTAR CHAT & SEARCH ================= -->
<div class="side-panel">
    <!-- Bagian Atas Sisi Kiri: Info Profil Saya -->
    <div class="side-header">
        <div class="avatar" id="ava_id"><img src="{{ auth()->user()->photo ? asset('img/' . auth()->user()->photo) : asset('img/default.jpeg') }}" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"></div>
        <div class="menu-user-container">
            <div class="id-saya" onclick="toggleMenu(event)">ID: {{ auth()->user()->username }} ▾</div>
            <div class="dropdown-menu" id="dropdownMenu">
                <a href="#" onclick="konfirmasiLogout(event)">Logout Account</a>
            </div>
        </div>
    </div>

    <!-- Kolom Pencarian / Search Bar -->
    <div class="search-box-container">
        <div class="search-input-wrapper">
            <span class="search-icon">🔍</span>
            <!-- Tambahkan atribut oninput -->
            <input type="text" id="search_new" oninput="searchnew()" placeholder="Cari user...">
        </div>
    </div>

    <!-- Daftar Pengguna Lain yang Di-chat -->
    <div class="contact-list" id="newlist" >
        <!-- isi contact list -->
    </div>
</div>

<!-- ================= SISI KANAN: RUANG OBROLAN UTAMA ================= -->
<div class="main-chat-area"id="box-new"  >
    
</div>
<form id="logout-form" action="/logout" method="POST" style="display: none;">
    @csrf
</form>

