<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chat - {{ auth()->user()->name }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; width: 100vw; height: 100vh; overflow: hidden; font-family: sans-serif; background-color: #111b21; }
        .chat-container { width: 100vw; height: 100vh; display: grid; grid-template-columns: 40px 1fr; overflow: hidden; }
        .menu-container { background: #ffffff; display: flex; flex-direction: column; align-items: center; padding: 20px 0; gap: 25px; border-right: 1px solid #2f3b43; height: 100%; }
        .menu-item { font-size: 24px; cursor: pointer; position: relative; }
        .main-content-area { display: grid; width: 100%; height: 100%; overflow: hidden; grid-template-columns: 1fr; }
        .menu-item:hover { background-color: #898d91; color: #111b21; border-radius: 10px; padding: 6px; }
        .menu-item:hover::after { opacity: 1; transform: translateX(-50%) translateY(0); } */
    </style>
</head>
<body>

    <div class="chat-container">
        <div class="menu-container">
            <div class="menu-item" title="Home" onclick="renderHalaman('chat')">🏠</div>
            <div class="menu-item" title="New Chat" onclick="renderHalaman('newchat')">
                <div class="avatar" style="background-color: transparent; font-size: 24px; height: 28px; width: 28px; padding: 0;">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-labelledby="chatAddIconTitle" stroke="#000000" stroke-width="1" stroke-linecap="square" stroke-linejoin="miter" fill="none" color="#000000"> <title id="chatAddIconTitle">New chat</title> <path d="M21 4V17H13L7 21V17H3V4H21Z"/> <path d="M15 10H9"/> <path d="M12 7V13"/> </svg>
                </div>
            </div>
            <div class="menu-item" title="Settings" onclick="renderHalaman('setting')">⚙️</div>
            <div class="menu-item" title="Log out" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="cursor: pointer;">
<div class="avatar" style="background-color: transparent; font-size: 24px; height: 28px; width: 28px; padding: 0;">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M22 6.62219V17.245C22 18.3579 21.2857 19.4708 20.1633 19.8754L15.0612 21.7977C14.7551 21.8988 14.449 22 14.0408 22C13.5306 22 12.9184 21.7977 12.4082 21.4942C12.2041 21.2918 11.898 21.0895 11.7959 20.8871H7.91837C6.38776 20.8871 5.06122 19.6731 5.06122 18.0544V17.0427C5.06122 16.638 5.36735 16.2333 5.87755 16.2333C6.38776 16.2333 6.69388 16.5368 6.69388 17.0427V18.0544C6.69388 18.7626 7.30612 19.2684 7.91837 19.2684H11.2857V4.69997H7.91837C7.20408 4.69997 6.69388 5.20582 6.69388 5.91401V6.9257C6.69388 7.33038 6.38776 7.73506 5.87755 7.73506C5.36735 7.73506 5.06122 7.33038 5.06122 6.9257V5.91401C5.06122 4.39646 6.28572 3.08125 7.91837 3.08125H11.7959C12 2.87891 12.2041 2.67657 12.4082 2.47423C13.2245 1.96838 14.1429 1.86721 15.0612 2.17072L20.1633 4.09295C21.1837 4.39646 22 5.50933 22 6.62219Z" fill="#030D45"></path> <path d="M4.85714 14.8169C4.65306 14.8169 4.44898 14.7158 4.34694 14.6146L2.30612 12.5912C2.20408 12.49 2.20408 12.3889 2.10204 12.3889C2.10204 12.2877 2 12.1865 2 12.0854C2 11.9842 2 11.883 2.10204 11.7819C2.10204 11.6807 2.20408 11.5795 2.30612 11.5795L4.34694 9.55612C4.65306 9.25261 5.16327 9.25261 5.46939 9.55612C5.77551 9.85963 5.77551 10.3655 5.46939 10.669L4.7551 11.3772H8.93878C9.34694 11.3772 9.7551 11.6807 9.7551 12.1865C9.7551 12.6924 9.34694 12.7936 8.93878 12.7936H4.65306L5.36735 13.5017C5.67347 13.8052 5.67347 14.3111 5.36735 14.6146C5.26531 14.7158 5.06122 14.8169 4.85714 14.8169Z" fill="#030D45"></path> </g></svg> <title id="chatAddIconTitle">New chat</title> <path d="M21 4V17H13L7 21V17H3V4H21Z"/> <path d="M15 10H9"/> <path d="M12 7V13"/> </svg>
                </div></div>

<!-- Form Tersembunyi (Wajib Menggunakan POST dan @csrf untuk Keamanan) -->
<form id="logout-form" action="/logout" method="POST" style="display: none;">
    @csrf
</form>
        </div>

        <div class="main-content-area" id="dynamic-content">
            <!-- Konten dinamis masuk di sini -->
        </div>
    </div>

    <script>
        const LAYOUT_CONFIG = {
            chat: "300px 1fr",
            setting: "250px 1fr ",
            newchat: "300px 1fr"
        };
        window.chatConfig = {
        iduser: "{{ auth()->user()->number }}",
        userSekarang: "{{ auth()->user()->name }}",
        lawanBicara: "",
        lawannama:"",
        lawanfoto: "",
        routeList: "{{ route('chat.list') }}"
        };

        async function renderHalaman(halaman) {
            
            // 1. Bersihkan aset CSS dan JS lama dari memori browser
            const dynamicContent = document.getElementById('dynamic-content');
            bersihkanAsetLama();

            if (LAYOUT_CONFIG[halaman]) {
                dynamicContent.style.gridTemplateColumns = LAYOUT_CONFIG[halaman];
            }
            

            dynamicContent.innerHTML = `<div style="color:white; padding:20px;">Memuat...</div>`;
            try {
                const response = await fetch(`/${halaman}`);
                if (!response.ok) throw new Error("Gagal memuat halaman.");
                const htmlResult = await response.text();
                if (window.chatInterval) {
                    clearInterval(window.chatInterval);
                    window.chatInterval = null; 
                }
                if (typeof window.hentikanIntervalList === "function") {
                    window.hentikanIntervalList();
                }

                dynamicContent.innerHTML = htmlResult;
                muatAsetDinamis(halaman);
                if(halaman == 'chat' && typeof window.mulaiIntervalList === "function") {
                    window.hentikanIntervalList();
                    clearInterval(window.chatInterval);
                    window.chatInterval = null;
                    window.mulaiIntervalList();
                    window.chatInterval = setInterval(function() {
                        muatChat(false);
                    }, 5000);
                } 

            } catch (error) {
                dynamicContent.innerHTML = `<div style="color:red; padding:20px;">${error.message}</div>`;
            }
        }

        function muatAsetDinamis(halaman) {

            const namaFileJs = `${halaman}.js`;
            const namaFileCss = `${halaman}.css`;

            // Ambil versi dari objek global Laravel, jika file tidak ditemukan beri default '1.0'
            const versiJs = (window.VersiAset && window.VersiAset[namaFileJs]) || '1.0';
            const versiCss = (window.VersiAset && window.VersiAset[namaFileCss]) || '1.0';

            // Suntik CSS Baru
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = `/css/${halaman}.css?v=${versiCss}`; // 👈 Tambahkan ?v=...
            link.id = `dynamic-css-${halaman}`;
            document.head.appendChild(link);

            // Suntik JS Baru (Gunakan type=module agar variabel antar file tidak bentrok)
            const script = document.createElement('script');
            script.src = `/js/${halaman}.js?v=${versiJs}`; // 👈 Tambahkan ?v=...
            // script.type = 'module';
            script.id = `dynamic-js-${halaman}`;
            document.body.appendChild(script);
        }

        function bersihkanAsetLama() {
            // Hapus elemen link CSS dan tag script dinamis lama dari DOM HTML
            document.querySelectorAll('[id^="dynamic-css-"]').forEach(el => el.remove());
            document.querySelectorAll('[id^="dynamic-js-"]').forEach(el => el.remove());
        }
        document.addEventListener("DOMContentLoaded", () => {
            renderHalaman('chat'); 
        });
        window.VersiAset = {
            @php
                // Ambil semua file di folder public/js dan public/css
                $files = array_merge(
                    glob(public_path('js/*.js')),
                    glob(public_path('css/*.css'))
                );

                foreach ($files as $file) {
                        $namaFile = basename($file); // Contoh: setting.js atau chat.css
                    $waktuEdit = filemtime($file); // Timestamp waktu terakhir di-edit
                
                    // Cetak menjadi properti objek javascript
                    echo "'$namaFile': '$waktuEdit',\n";
                }
            @endphp
        };
    </script>
</body>
</html>
