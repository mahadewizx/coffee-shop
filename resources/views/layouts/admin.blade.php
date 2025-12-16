<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Coffee Shop Admin - @yield('title')</title>

    {{-- BOOTSTRAP --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- ICONS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- GOOGLE FONT --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #f7f3ef;
            font-family: "Poppins", sans-serif;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            height: 100vh;
            background: #4a2c2a;
            color: #fff;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
            transition: 0.3s ease;
            z-index: 1001;
        }

        .sidebar.collapsed {
            transform: translateX(-260px);
        }

        .sidebar h3 {
            padding-left: 20px;
        }

        .sidebar a {
            color: #fff;
            padding: 10px 20px;
            display: block;
            font-weight: 500;
            border-radius: 6px;
            margin-bottom: 5px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #3c2321;
        }

        /* CLOSE BUTTON */
        .sidebar-close {
            position: absolute;
            top: 12px;
            right: 15px;
            font-size: 26px;
            cursor: pointer;
            display: none;
        }

        /* ================= OVERLAY ================= */
        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            display: none;
            z-index: 1000;
        }

        .overlay.show {
            display: block;
        }

        /* ================= NAVBAR ================= */
        .navbar-custom {
            margin-left: 250px;
            background: #4a2c2a;
            color: white;
            padding: 15px 25px;
            border-bottom: 3px solid #d2b48c;
            position: sticky;
            top: 0;
            z-index: 900;
            transition: 0.3s ease;
        }

        .navbar-custom.collapsed {
            margin-left: 0;
        }

        /* ================= CONTENT ================= */
        .content {
            margin-left: 250px;
            padding: 25px;
            transition: 0.3s ease;
        }

        .content.collapsed {
            margin-left: 0;
        }

        /* ================= TOGGLE BUTTON ================= */
        #menu-toggle {
            cursor: pointer;
            font-size: 26px;
            color: white;
            display: inline-block;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {

            .sidebar {
                transform: translateX(-260px);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-close {
                display: block;
            }

            .navbar-custom,
            .content {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body>

    {{-- OVERLAY --}}
    <div class="overlay" id="overlay"></div>

    {{-- SIDEBAR --}}
    <div class="sidebar" id="sidebar">
        <span class="sidebar-close" id="sidebar-close">&times;</span>

        <h3 class="text-white mb-4">
            <i class="bi bi-cup-hot"></i> Coffee Admin
        </h3>

        <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('admin.products.index') }}"><i class="bi bi-cup"></i> Produk Kopi</a>
        <a href="{{ route('admin.categories.index') }}"><i class="bi bi-layers"></i> Kategori</a>
        <a href="{{ route('admin.transactions.index') }}"><i class="bi bi-cart"></i> Pesanan</a>
        {{-- <a href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Pelanggan</a> --}}
    </div>

    {{-- NAVBAR --}}
    <nav class="navbar-custom d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <span id="menu-toggle" class="me-3">&#9776;</span>
            <h5 class="m-0">@yield('title')</h5>
        </div>

        <div>
            <span class="me-3">
                <i class="bi bi-person-circle"></i>
                {{ Auth::user()->name ?? 'Admin' }}
            </span>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="button" id="btn-logout" class="btn btn-sm btn-light">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    {{-- CONTENT --}}
    <div class="content" id="content">
        @yield('content')
    </div>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- LOGOUT SWEETALERT --}}
    <script>
        document.getElementById('btn-logout').addEventListener('click', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin keluar?',
                text: 'Anda akan logout dari akun admin!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        });
    </script>

    {{-- SIDEBAR TOGGLE + SAVE STATE --}}
    <script>
        const sidebar = document.getElementById("sidebar");
        const menuBtn = document.getElementById("menu-toggle");
        const overlay = document.getElementById("overlay");
        const closeBtn = document.getElementById("sidebar-close");
        const content = document.getElementById("content");
        const navbar = document.querySelector(".navbar-custom");

        function openSidebar(save = true) {
            sidebar.classList.remove("collapsed");
            sidebar.classList.add("show");
            overlay.classList.add("show");
            content.classList.remove("collapsed");
            navbar.classList.remove("collapsed");

            if (save) localStorage.setItem("sidebar", "open");
        }

        function closeSidebar(save = true) {
            sidebar.classList.add("collapsed");
            sidebar.classList.remove("show");
            overlay.classList.remove("show");
            content.classList.add("collapsed");
            navbar.classList.add("collapsed");

            if (save) localStorage.setItem("sidebar", "closed");
        }

        menuBtn.addEventListener("click", () => {
            sidebar.classList.contains("collapsed")
                ? openSidebar()
                : closeSidebar();
        });

        closeBtn.addEventListener("click", () => closeSidebar());
        overlay.addEventListener("click", () => closeSidebar());

        /* LOAD STATUS SAAT PINDAH HALAMAN */
        document.addEventListener("DOMContentLoaded", () => {
            const state = localStorage.getItem("sidebar");
            state === "closed" ? closeSidebar(false) : openSidebar(false);
        });
    </script>

    @stack('scripts')
    @yield('scripts')

</body>
</html>
