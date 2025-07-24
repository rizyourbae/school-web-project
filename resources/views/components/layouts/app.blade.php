<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $title ?? 'MAN 2 SAMARINDA' }}</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('assets') }}/img/icon-man2.png" rel="icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets') }}/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets') }}/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('assets') }}/vendor/aos/aos.css" rel="stylesheet">
    <link href="{{ asset('assets') }}/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="{{ asset('assets') }}/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset('assets') }}/css/main.css" rel="stylesheet">

    <!-- Livewire Styles -->
    @livewireStyles
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a href="#" class="logo d-flex align-items-center">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <img src="{{ asset('assets') }}/img/header-man2.png" alt="logo-man2">
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a wire:navigate href="{{ route('home') }}" class="active">Beranda</a></li>
                    <li class="dropdown"><a href="#!"><span>Selayang Pandang</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a wire:navigate href="{{route('tentang')}}">Profil MAN 2</a></li>
                            <li><a wire:navigate href="{{route('staff')}}">Guru &amp; Staff</a></li>
                            <li><a wire:navigate href="{{route('fasilitas')}}">Fasilitas Madrasah</a></li>
                        </ul>
                    </li>

                    <li><a wire:navigate href="{{route('berita')}}">Berita</a></li>
                    <li><a wire:navigate href="{{route ('galeri')}}">Galeri</a></li>
                    <li><a wire:navigate href="{{route('informasi')}}">Kegiatan</a></li>
                    <li class="dropdown"><a href="#"><span>Layanan</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="https://ptsp.man2samarinda.sch.id/">PTSP</a></li>
                            <li><a href="https://sialum.man2samarinda.com/">Si - ALUM</a></li>
                            <li><a href="https://siswa.man2samarinda.com/">Si - ADIS</a></li>
                            <li><a href="https://ppdb.man2samarinda.sch.id/">PPDB Online</a></li>
                        </ul>
                    </li>
                    <li><a wire:navigate href="{{route('kontak')}}">Kontak</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </header>
    <!-- End Header -->

    {{ $slot }}

    <!-- ======= Footer ======= -->
    <footer id="footer" class="footer position-relative dark-background">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="#" class="logo d-flex align-items-center">
                        <img src="{{ asset('assets') }}/img/footer-man2.png" alt="Logo">
                    </a>
                    <div class="footer-contact pt-3">
                        <p>Jl. Harmonika No. 98</p>
                        <p>Samarinda, Kalimantan Timur</p>
                        <p class="mt-3"><strong>WhatsApp:</strong> <span>+62 811 5817 272</span></p>
                        <p><strong>Email:</strong> <span>man2samarinda@kemenag.go.id</span></p>
                    </div>
                    <div class="social-links d-flex mt-4">
                        <a href="https://www.facebook.com/man2smd.ofc"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/man2samarinda/"><i class="bi bi-instagram"></i></a>
                        <a href="https://www.tiktok.com/@man2samarinda"><i class="bi bi-tiktok"></i></a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Akses Cepat</h4>
                    <ul>
                        <li><a wire:navigate href="{{route('home')}}">Beranda</a></li>
                        <li><a wire:navigate href="{{route('tentang') }}">Tentang MAN 2</a></li>
                        <li><a wire:navigate href="{{route('staff')}}">Meet the Team</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Layanan Madrasah</h4>
                    <ul>
                        <li><a href="https://ptsp.man2samarinda.sch.id/">PTSP</a></li>
                        <li><a href="https://ppdb.man2samarinda.sch.id/">PPDB Online</a></li>
                        <li><a href="https://sialum.man2samarinda.com/">Alumni</a></li>
                        <li><a href="https://siswa.man2samarinda.com/">Siswa</a></li>
                        <li><a href="https://rdm.man2samarinda.com/">RDM</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">MAN 2 Samarinda</strong> <span>All Rights
                    Reserved</span></p>
            <div class="credits">
                Created by <a>BitterSweet.code</a>
            </div>
        </div>

    </footer>
    <!-- End Header -->

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <!-- <div id="preloader"></div> -->

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets') }}/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets') }}/vendor/php-email-form/validate.js"></script>
    <script src="{{ asset('assets') }}/vendor/aos/aos.js"></script>
    <script src="{{ asset('assets') }}/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="{{ asset('assets') }}/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="{{ asset('assets') }}/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="{{ asset('assets') }}/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="{{ asset('assets') }}/vendor/glightbox/js/glightbox.min.js"></script>

    <!-- Main JS File -->
    <script src="{{ asset('assets') }}/js/main.js"></script>
    @livewireScripts
</body>

</html>
