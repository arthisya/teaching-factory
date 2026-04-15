<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/LogoPCR.png') }}">

    <title>SB Admin 2 - Blank Page</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('assets2/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets2/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">@if (Auth::user()->level == 3)
                    Admin Pengurus PCR
                @elseif (Auth::user()->level == 2)
                        Admin Pengurus Prodi
                    @endif
                </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Example Nav -->
            <li class="nav-item active">
                <a class="nav-link" href="/admin">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- ⭐ MENU KHUSUS LEVEL 3 --}}
            @if(Auth::user()->level == 3)

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('user.index') }}">
                        <i class="fas fa-fw fa-users"></i>
                        <span>User Admin</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('prodi.index') }}">
                        <i class="fas fa-fw fa-school"></i>
                        <span>Program Studi</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('matkul.index') }}">
                        <i class="fas fa-fw fa-book"></i>
                        <span>Mata Kuliah</span>
                    </a>
                </li>

            @endif

            {{-- ⭐ MENU LEVEL 2 & LEVEL 3 (common menu) --}}
            @if(Auth::user()->level == 2 || Auth::user()->level == 3)

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('mitra.index') }}">
                        <i class="fas fa-fw fa-handshake"></i>
                        <span>Mitra</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pencipta.index') }}">
                        <i class="fas fa-fw fa-user"></i>
                        <span>Pencipta</span>
                    </a>
                </li>

            @endif

            <li class="nav-item">
                <form id="logout-form" action="{{ route('auth.logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link" style="text-align: left;">
                        <i class="fas fa-fw fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>




            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">




        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <div class="topbar-divider d-none d-sm-block"></div>


                    </ul>

                </nav>
                <!-- End of Topbar -->