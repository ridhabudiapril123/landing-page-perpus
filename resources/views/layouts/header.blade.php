{{-- halaman header  --}}
<header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="index.html" class="logo d-flex align-items-center">

            <!-- Uncomment the line below if you also wish to use an image logo -->
            <img src="{{ asset ('template/assets/img/logosma.png') }}" alt="" > 
            <div>
                <h1 class="sitename">Perpustakaan</h1>
                <h3 class="sitename">SMAN 1 Cipendeuy Subang</h3>
            </div> 
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
            <li><a href="{{ route('index') }}" class="active">Beranda</a></li>
            <ul>

                <li><a href="{{ url('/#about') }}">Tentang</a></li>
            </ul>

            <li class="dropdown">
                <a href="{{ url('/#pelayanan') }}" class="scrollto">
                    <span>Pelayanan</span> 
                <i class="bi bi-chevron-down toggle-dropdown">
                    </i></a>
                <ul>
                <li><a href="news-details.html">News Details</a></li>
                <li><a href="event-details.html">Event Details</a></li>
                <li><a href="privacy.html">Privacy</a></li>
                <li><a href="terms-of-service.html">Terms of Service</a></li>
                <li><a href="404.html">Error 404</a></li>
                <li><a href="starter-page.html">Starter Page</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a href="#">
                    <span>Koleksi</span> 
                <i class="bi bi-chevron-down toggle-dropdown">
                    </i></a>
                <ul>
                <li><a href="#">E-book</a></li>
                <li><a href="#">dropdown1</a></li>
                <li><a href="#">dropdown2</a></li>
                </ul>
            </li>


            <li><a href="{{ url('/#faq') }}">FAQ</a></li>
            <li><a href="{{ url('/#contact') }}">Hubungi Kami</a></li>
            <li><a href="news.html">Daftar Anggota</a></li>
        </ul>

            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        </div>
    </header>