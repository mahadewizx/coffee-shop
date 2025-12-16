<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Coffee Shop')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- SweetAlert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f7f3ef;
        }

        /* Navbar */
        .navbar-custom {
            background: #4a2c2a;
            padding: 0.8rem 1rem;
        }
        .navbar-custom .navbar-brand, 
        .navbar-custom .nav-link, 
        .navbar-custom .dropdown-toggle {
            color: #fff;
            font-weight: 500;
        }
        .navbar-custom .nav-link:hover,
        .navbar-custom .dropdown-menu a:hover {
            color: #d2b48c;
        }

        /* Center menu */
        .navbar-nav.mx-auto {
            justify-content: center !important;
        }

        /* Card hover effect */
        .card-product:hover {
            transform: translateY(-5px);
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        /* Footer */
        footer {
            background: #4a2c2a;
            color: #fff;
            padding: 15px 0;
            text-align: center;
        }

        /* Content */
        .content {
            padding: 25px;
        }
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('user.dashboard') }}">
                <i class="bi bi-cup-hot"></i> Coffee Shop
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"><i class="bi bi-list"></i></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                {{-- Menu tengah --}}
                <ul class="navbar-nav mx-auto align-items-lg-center">
                    {{-- <li class="nav-item mx-2">
                        <a class="nav-link" href="{{ route('user.dashboard') }}">
                            <i class="bi bi-house"></i> Dashboard
                        </a>
                    </li> --}}
                    {{-- <li class="nav-item mx-2">
                        <a class="nav-link" href="{{ route('user.cart') }}">
                            <i class="bi bi-cart"></i> Keranjang
                        </a>
                    </li> --}}
                    {{-- <li class="nav-item mx-2">
                        <a class="nav-link" href="{{ route('user.transactions') }}">
                            <i class="bi bi-cart-check"></i> Riwayat Transaksi
                        </a>
                    </li> --}}
                </ul>

                {{-- Dropdown user --}}
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'User' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('user.profile') }}">
                                    Profil Saya <i class="bi bi-person"></i>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="button" id="btn-logout" class="dropdown-item text-danger">
                                        Logout <i class="bi bi-box-arrow-right"></i>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <div class="content container">
        @yield('content')
    </div>

    {{-- Footer
    <footer>
        &copy; {{ date('Y') }} Coffee Shop. All rights reserved.
    </footer> --}}

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Logout SweetAlert
        document.getElementById('btn-logout')?.addEventListener('click', function(e){
            e.preventDefault();
            Swal.fire({
                title: 'Yakin ingin keluar?',
                text: "Anda akan logout!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if(result.isConfirmed){
                    document.getElementById('logout-form').submit();
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
