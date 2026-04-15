<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Teaching Factory</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/LogoPCR.png') }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar start -->
    <div class="container-fluid fixed-top">
        <div class="container topbar bg-darkblue d-none d-lg-block">
            <div class="d-flex justify-content-between">
                <div class="top-info ps-2">
                    <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#"
                            class="text-white">Jl. Umban Sari, Rumbai</a></small>
                    <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#"
                            class="text-white">Email@Example.com</a></small>
                </div>
                <div class="top-link pe-2">
                    <a href="#" class="text-white"><small class="text-white mx-2">Privacy Policy</small>/</a>
                    <a href="#" class="text-white"><small class="text-white mx-2">Terms of Use</small></a>
                </div>
            </div>
        </div>
        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <img src="{{ asset('assets/img/LogoPCR.png') }}" alt="Teaching Factory"
                        style="height: 80px; object-fit: contain;">
                </a>

                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">
                    <div class="navbar-nav mx-auto">
                        <a href="{{ route('home') }}#" class="nav-item nav-link">Beranda</a>
                        <a href="{{ route('katalog') }}" class="nav-item nav-link">Katalog Produk</a>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Prodi</a>
                            <div class="dropdown-menu m-0 bg-secondary rounded-0">
                                @foreach($prodi as $p)
                                    <a href="#" class="dropdown-item">{{ $p->nama_prod }}</a>
                                @endforeach
                            </div>
                        </div>

                    </div>

                </div>
                <div class="d-flex m-3 me-0">
                    @guest
                        {{-- Jika user belum login --}}
                        <a href="{{ route('auth') }}" class="my-auto">
                            <i class="fas fa-user-plus fa-2x"></i>
                        </a>
                    @endguest

                    @auth
                        {{-- Jika user sudah login --}}
                        <div class="my-auto d-flex align-items-center">
                            <span style="font-size: 16px;">Hai, {{ Auth::user()->username }} ||</span>

                            <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="ml-3">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger ml-3">
                                    Logout
                                </button>
                            </form>

                        </div>

                    @endauth

                </div>
        </div>
        </nav>
    </div>
    </div>
    <!-- Navbar End -->