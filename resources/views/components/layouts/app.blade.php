<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $title ?? 'MAN 2 Samarinda - Madrasah Unggulan Berprestasi' }}</title>
    <meta name="description" content="{{ $description ?? 'Website resmi MAN 2 Samarinda. Informasi profil madrasah, program unggulan, berita terbaru, kegiatan siswa, guru dan staff, serta layanan akademik.' }}">
    <meta name="keywords"
        content="MAN 2 Samarinda, Madrasah Aliyah Negeri 2 Samarinda, MANPK Samarinda, Sekolah Islam Samarinda, PPDB MAN 2">
    <link rel="canonical" href="{{ $canonical ?? url()->current() }}">

    <!-- Open Graph / Social Media Preview -->
    <meta property="og:site_name" content="MAN 2 Samarinda">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $title ?? 'MAN 2 Samarinda - Madrasah Unggulan Berprestasi' }}">
    <meta property="og:description" content="{{ $description ?? 'Website resmi MAN 2 Samarinda. Informasi profil madrasah, program unggulan, berita terbaru, kegiatan siswa, guru dan staff, serta layanan akademik.' }}">
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('assets/img/education/lapangan.webp') }}">
    <meta property="og:image:alt" content="{{ $ogImageAlt ?? ($title ?? 'MAN 2 Samarinda - Madrasah Unggulan Berprestasi') }}">
    @if (! empty($publishedTime))
    <meta property="article:published_time" content="{{ $publishedTime }}">
    @endif
    @if (! empty($articleSection))
    <meta property="article:section" content="{{ $articleSection }}">
    @endif

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'MAN 2 Samarinda - Madrasah Unggulan Berprestasi' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Website resmi MAN 2 Samarinda. Informasi profil madrasah, program unggulan, berita terbaru, kegiatan siswa, guru dan staff, serta layanan akademik.' }}">
    <meta name="twitter:image" content="{{ $ogImage ?? asset('assets/img/education/lapangan.webp') }}">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/icon-man2.png') }}" rel="icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,300;0,400;0,500;0,700;1,400&family=Poppins:wght@400;500;600;700&family=Raleway:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

    <!-- Main CSS Files -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/modern.css') }}" rel="stylesheet">

    <!-- Livewire Styles -->
    @livewireStyles
</head>

<body>
    <!-- ======= Header ======= -->
    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a wire:navigate href="{{ route('home') }}" class="logo d-flex align-items-center" aria-label="Beranda MAN 2 Samarinda">
                <img src="{{ asset('assets/img/header-man2.png') }}" alt="Logo MAN 2 Samarinda">
            </a>

            <nav id="navmenu" class="navmenu" aria-label="Navigasi Utama">
                <ul>
                    <li>
                        <a wire:navigate href="{{ route('home') }}"
                            class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    </li>
                    <li class="dropdown">
                        <a href="#!" class="{{ request()->routeIs('tentang', 'staff', 'fasilitas', 'ekstrakurikuler') ? 'active' : '' }}">
                            <span>Selayang Pandang</span>
                            <i class="bi bi-chevron-down toggle-dropdown"></i>
                        </a>
                        <ul>
                            <li>
                                <a wire:navigate href="{{ route('tentang') }}"
                                    class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Profil MAN 2</a>
                            </li>
                            <li>
                                <a wire:navigate href="{{ route('staff') }}"
                                    class="{{ request()->routeIs('staff') ? 'active' : '' }}">Guru &amp; Staff</a>
                            </li>
                            <li>
                                <a wire:navigate href="{{ route('fasilitas') }}"
                                    class="{{ request()->routeIs('fasilitas') ? 'active' : '' }}">Fasilitas Madrasah</a>
                            </li>
                            <li>
                                <a wire:navigate href="{{ route('ekstrakurikuler') }}"
                                    class="{{ request()->routeIs('ekstrakurikuler') ? 'active' : '' }}">Ekstrakurikuler &amp; Prestasi</a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a wire:navigate href="{{ route('berita') }}"
                            class="{{ request()->routeIs('berita*') ? 'active' : '' }}">Berita</a>
                    </li>
                    <li>
                        <a wire:navigate href="{{ route('galeri') }}"
                            class="{{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri</a>
                    </li>
                    <li>
                        <a wire:navigate href="{{ route('informasi') }}"
                            class="{{ request()->routeIs('informasi*') ? 'active' : '' }}">Kegiatan</a>
                    </li>
                    <li class="dropdown">
                        <a href="#!">
                            <span>Layanan</span>
                            <i class="bi bi-chevron-down toggle-dropdown"></i>
                        </a>
                        <ul>
                            <li><a wire:navigate href="{{ route('spmb') }}">Info SPMB / PPDB</a></li>
                            <li><a wire:navigate href="{{ route('unduhan') }}">Pusat Unduhan</a></li>
                            <li><a href="https://ptsp.man2samarinda.sch.id/" target="_blank" rel="noopener noreferrer">PTSP</a></li>
                            <li><a href="https://sialum.man2samarinda.com/" target="_blank" rel="noopener noreferrer">Si - ALUM</a></li>
                            <li><a href="https://siswa.man2samarinda.com/" target="_blank" rel="noopener noreferrer">Si - ADIS</a></li>
                            <li><a href="https://ppdb.man2samarinda.sch.id/" target="_blank" rel="noopener noreferrer">PPDB Online</a></li>
                        </ul>
                    </li>
                    <li>
                        <a wire:navigate href="{{ route('kkm.index') }}"
                            class="{{ request()->routeIs('kkm.*') ? 'active' : '' }}">KKM-MA</a>
                    </li>
                    <li>
                        <a wire:navigate href="{{ route('kontak') }}"
                            class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
                    </li>
                    <li>
                        <a wire:navigate href="{{ route('cari') }}"
                            class="{{ request()->routeIs('cari') ? 'active' : '' }}"
                            aria-label="Cari di portal"
                            title="Cari di portal">
                            <i class="bi bi-search me-1"></i><span class="d-xl-none">Pencarian</span>
                        </a>
                    </li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list" aria-label="Toggle menu navigasi" role="button" tabindex="0"></i>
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
                    <a wire:navigate href="{{ route('home') }}" class="logo d-flex align-items-center" aria-label="Beranda MAN 2 Samarinda">
                        <img src="{{ asset('assets/img/footer-man2.png') }}" alt="Logo MAN 2 Samarinda">
                    </a>
                    <div class="footer-contact pt-3">
                        <p>{{ $footerContact?->alamat ?? 'Jl. Harmonika No. 98, Samarinda, Kalimantan Timur' }}</p>
                        <p class="mt-3"><strong>WhatsApp:</strong> <span>{{ $footerContact?->no_hp ?? '+62 811 5817 272' }}</span></p>
                        @if ($footerContact?->ket_1)
                        <p><strong>Operasional:</strong> <span>{{ $footerContact->ket_1 }}</span></p>
                        @endif
                        <p><strong>Email:</strong> <span>man2samarinda@kemenag.go.id</span></p>
                    </div>
                    <div class="social-links d-flex mt-4">
                        <a href="https://www.facebook.com/man2smd.ofc" target="_blank" rel="noopener noreferrer" aria-label="Facebook MAN 2 Samarinda">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.instagram.com/man2samarinda/" target="_blank" rel="noopener noreferrer" aria-label="Instagram MAN 2 Samarinda">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@man2samarinda" target="_blank" rel="noopener noreferrer" aria-label="TikTok MAN 2 Samarinda">
                            <i class="bi bi-tiktok"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-3 col-6 footer-links">
                    <h4>Akses Cepat</h4>
                    <ul>
                        <li><a wire:navigate href="{{ route('home') }}">Beranda</a></li>
                        <li><a wire:navigate href="{{ route('tentang') }}">Profil MAN 2</a></li>
                        <li><a wire:navigate href="{{ route('staff') }}">Guru &amp; Staff</a></li>
                        <li><a wire:navigate href="{{ route('berita') }}">Berita</a></li>
                        <li><a wire:navigate href="{{ route('kontak') }}">Kontak</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 col-6 footer-links">
                    <h4>Layanan Madrasah</h4>
                    <ul>
                        <li><a href="https://ptsp.man2samarinda.sch.id/" target="_blank" rel="noopener noreferrer">PTSP</a></li>
                        <li><a href="https://ppdb.man2samarinda.sch.id/" target="_blank" rel="noopener noreferrer">PPDB Online</a></li>
                        <li><a href="https://sialum.man2samarinda.com/" target="_blank" rel="noopener noreferrer">Alumni</a></li>
                        <li><a href="https://siswa.man2samarinda.com/" target="_blank" rel="noopener noreferrer">Siswa</a></li>
                        <li><a href="https://rdm.man2samarinda.com/" target="_blank" rel="noopener noreferrer">RDM</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6 footer-links">
                    <h4>Informasi Publik</h4>
                    <ul>
                        <li><a wire:navigate href="{{ route('fasilitas') }}">Fasilitas Madrasah</a></li>
                        <li><a wire:navigate href="{{ route('ekstrakurikuler') }}">Ekstrakurikuler &amp; Prestasi</a></li>
                        <li><a wire:navigate href="{{ route('unduhan') }}">Pusat Unduhan</a></li>
                        <li><a wire:navigate href="{{ route('spmb') }}">Informasi SPMB / PPDB</a></li>
                        <li><a wire:navigate href="{{ route('kkm.index') }}">Portal KKM-MA</a></li>
                        <li><a wire:navigate href="{{ route('galeri') }}">Galeri Kegiatan</a></li>
                        <li><a wire:navigate href="{{ route('informasi') }}">Kalender &amp; Agenda</a></li>
                        <li><a href="https://maps.google.com/?q={{ urlencode('Madrasah Aliyah Negeri 2 Samarinda') }}" target="_blank" rel="noopener noreferrer">Peta Lokasi (Google Maps)</a></li>
                    </ul>
                </div>

            </div>
        </div>

        <div class="container copyright text-center mt-4">
            <p>© <span>Copyright</span> <strong class="px-1 sitename">MAN 2 Samarinda</strong> <span>All Rights Reserved</span></p>
            <div class="credits">
                Created by <span>BitterSweet.code</span>
            </div>
        </div>

    </footer>
    <!-- End Footer -->

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    @livewireScripts
</body>

</html>