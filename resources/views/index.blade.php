{{-- content  --}}
@extends('layouts.template')

{{-- 2. Mengisi "lubang" @yield('content') --}}
@section('content')


        <!-- Start Hero Section -->
        <section id="hero" class="hero section">

        <div class="hero-container">
            <div class="hero-content">
            <h1>Prpustakaan SMAN 1 Cipendeuy Subang</h1>
            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Proin quis magna vel dolor mattis hendrerit. Vestibulum sodales dignissim ipsum id commodo.</p>
            <div class="cta-buttons">
                <a href="#" class="btn-apply">Apply Now</a>
                <a href="#" class="btn-tour">Campus Tour</a>
            </div>
            <div class="announcement">
                <div class="announcement-badge">New</div>
                <p>Fall 2025 Applications Open - Early Decision Deadline December 15</p>
            </div>
            </div>
        </div>

        <div class="highlights-container container">
            <div class="row gy-4">
            <div class="col-md-4">
                <div class="highlight-item">
                <div class="icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <h3>98% Graduate Success</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="highlight-item">
                <div class="icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h3>16:1 Student-Faculty Ratio</h3>
                <p>Proin quis magna vel dolor mattis hendrerit.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="highlight-item">
                <div class="icon">
                    <i class="bi bi-globe-americas"></i>
                </div>
                <h3>Global Community</h3>
                <p>Vestibulum sodales dignissim ipsum id commodo.</p>
                </div>
            </div>
            </div>
        </div>
        </section>
        <!-- End Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">
            <!-- Section Title -->
        <div class="container section-title">
            <h2>Tentang Kami</h2>
            <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
        </div>
        <!-- End Section Title -->

        <div class="container">

            <div class="row gy-5">

            <div class="col-lg-6">
                <div class="content">
                <h3>Perpustakaan SMAN 1 Cipendeuy </h3>
                <p>For over three decades, we have been committed to providing exceptional education that prepares students for success in an ever-changing world. Our innovative approach combines traditional academic excellence with cutting-edge technology and personalized learning experiences.</p>

                <div class="stats-row">
                    <div class="stat-item">
                    <div class="number">10.000+</div>
                    <div class="label">Total Buku</div>
                    </div>
                    <div class="stat-item">
                    <div class="number">500+</div>
                    <div class="label">Anggota Aktif</div>
                    </div>
                    <div class="stat-item">
                    <div class="number">20+</div>
                    <div class="label">Kategori Buku</div>
                    </div>
                </div>

                <div class="mission-statement">
                    <p><em>"Our mission is to foster intellectual curiosity, critical thinking, and lifelong learning while nurturing compassionate leaders who will positively impact their communities and the world."</em></p>
                </div>

                <a href="about.html" class="btn-learn-more">
                    Learn More About Us
                    <i class="bi bi-arrow-right"></i>
                </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="image-wrapper">
                <img src="{{ asset('template/assets/img/perpus.jpg') }}" alt="Campus Overview" class="img-fluid">
                </div>
            </div>

    </div>
</div> 
        </div>
        </section>
        <!-- End About Section -->

        <!--Start Tata Tertib Perpustakaan-->
        <section id="tartib" class="tartib section">
            <!-- Section Title -->
        <div class="container section-title">
            <h2>Tata Tertib </h2>
            <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
        </div><!-- End Section Title -->
        </section>

        <div class="container">

            <div class="row gy-5">

            <div class="col-md-4 mb-4"> <div class="card h-100"> <div class="card-body">
            <i class="fas fa-book-reader fa-3x text-primary mb-3"></i> 
            <h4 class="card-title">Peminjaman & Pengembalian</h4>
            <p class="card-text">
                Ini adalah tempat untuk daftar aturan seputar peminjaman dan pengembalian buku. Anda bisa gunakan daftar poin:
                <ul>
                <li style="text-align: left;">Aturan poin 1...</li>
                <li style="text-align: left;">Aturan poin 2...</li>
                <li style="text-align: left;">Aturan poin 3...</li>
                </ul>
            </p>
            </div>
        </div>
        </div>

            <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i> 
            <h4 class="card-title">Tatakrama, Kewajiban & Larangan</h4>
            <p class="card-text">
                Isi dengan poin-poin kewajiban, apa yang boleh (Do's) dan apa yang dilarang (Don'ts) selama berada di perpustakaan.
            </p>
            </div>
        </div>
        </div>

        <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
            <i class="fas fa-clock fa-3x text-info mb-3"></i> 
            <h4 class="card-title">Jam Layanan & Lokasi</h4>
            <p class="card-text">
                Informasi mengenai kapan perpustakaan dibuka, jam istirahat, dan di mana lokasinya secara spesifik.
                <br><br>
                <strong>Senin - Kamis:</strong> 07:00 - 15:00
                <br>
                <strong>Jumat:</strong> 07:00 - 11:00
            </p>
            </div>
        </div>
        </div>

        </section>
        <!-- End Tata Tertib -->

        <!-- Start Pelayanan Section -->
        <section id="pelayanan" class="pelayanan section">

        <!-- Section Title -->
        <div class="container section-title">
            <h2>Pelayanan</h2>
            <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row g-4 justify-content-center">

                <div class="col-lg-4 col-md-6">
                    <div class="layanan-card">
                        <div class="icon-box color-1">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <h3>Sirkulasi</h3>
                        <p>Layanan Peminjaman, Perpanjangan, dan Pengembalian koleksi bahan pustaka.</p>
                        <a href="#" class="btn-selengkapnya">
                            Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="layanan-card">
                        <div class="icon-box color-2">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <h3>Referensi</h3>
                        <p>Layanan koleksi rujukan / referensi perpustakaan (baca di tempat).</p>
                        <a href="#" class="btn-selengkapnya">
                            Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="layanan-card">
                        <div class="icon-box color-3">
                            <i class="bi bi-laptop"></i>
                        </div>
                        <h3>Digital Library</h3>
                        <p>Masuk ke laman Perpustakaan Digital untuk melakukan pencarian koleksi.</p>
                        <a href="#" class="btn-selengkapnya">
                            Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div> 
        </div> 

        <!-- FAQ Section -->
        <section id="faq" class="faq section">
            
            <!-- Section Title -->
        <div class="container section-title">
            <h2>Pertanyaan yang Sering Diajukan</h2>
            <p>Temukan jawaban atas pertanyaan yang sering diajukan seputar perpustakaan kami.</p>
    </div><div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10"> <div class="accordion" id="faqAccordion">

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                <i class="bi bi-question-circle-fill me-2"></i> Bagaimana cara mendaftar menjadi anggota perpustakaan?
                            </button>
                        </h2>
                        <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <strong>Sangat mudah!</strong> Anda hanya perlu datang langsung ke perpustakaan dengan membawa kartu pelajar/kartu mahasiswa/KTP Anda. Proses pendaftaran hanya 5 menit dan gratis.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading2">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="true" aria-controls="collapse1">
                                <i class="bi bi-question-circle-fill me-2"></i> Berapa banyak buku yang dapat dipinjam sebagai anggota?
                            </button>
                        </h2>
                        <div id="collapse2" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Buku yang dapat anda pinjam sebagai anggota maksimal berjumlah 2 dengan judul yan berbeda
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse2">
                                <i class="bi bi-question-circle-fill me-2"></i> Berapa lama durasi peminjaman buku?
                            </button>
                        </h2>
                        <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Durasi peminjaman standar adalah <strong>7 hari (1 minggu)</strong>. Anda dapat memperpanjang masa pinjam sebanyak 1 kali untuk 7 hari berikutnya, asalkan tidak ada antrian untuk buku tersebut.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse3">
                                <i class="bi bi-question-circle-fill me-2"></i> Apakah ada denda jika terlambat mengembalikan?
                            </button>
                        </h2>
                        <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ya, kami memberlakukan denda keterlambatan untuk menumbuhkan kedisiplinan. Besaran denda adalah Rp 1.000,- per buku, per hari keterlambatan.
                            </div>
                        </div>
                    </div>

                </div>
                </div>
        </div>
    </div>

</section>
<!-- End FAQ Section-->


        <!-- Contact Section -->
        <section id="contact" class="contact section">
            
            <!-- Section Title -->
        <div class="container section-title">
            <h2>Hubungi Kami</h2>
            <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
        </div>
        <!-- End Section Title -->

        <section id="contact" class="contact section">

        <div class="container">

            <div class="row gy-4 mb-5">
            <div class="col-lg-4">
                <div class="info-card">
                <div class="icon-box">
                    <i class="bi bi-geo-alt"></i>
                </div>
                <h3>Our Address</h3>
                <p>2847 Rainbow Road, Springfield, IL 62701, USA</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="info-card">
                <div class="icon-box">
                    <i class="bi bi-telephone"></i>
                </div>
                <h3>Contact Number</h3>
                <p>Mobile: +1 (555) 123-4567<br>
                    Email: info@example.com</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="info-card">
                <div class="icon-box">
                    <i class="bi bi-clock"></i>
                </div>
                <h3>Opening Hour</h3>
                <p>Monday - Saturday: 9:00 - 18:00<br>
                    Sunday: Closed</p>
                </div>
            </div>
            </div>

            <div class="row">
            <div class="col-lg-12">
                <div class="form-wrapper">
                <form action="forms/contact.php" method="post" role="form" class="php-email-form">
                    <div class="row">
                    <div class="col-md-6 form-group">
                        <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="name" class="form-control" placeholder="Your name*" required="">
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" name="email" placeholder="Email address*" required="">
                        </div>
                    </div>
                    </div>
                    <div class="row mt-3">
                    <div class="col-md-6 form-group">
                        <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-phone"></i></span>
                        <input type="text" class="form-control" name="phone" placeholder="Phone number*" required="">
                        </div>
                    </div>
                    <div class="col-md-6 form-group">
                        <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-list"></i></span>
                        <select name="subject" class="form-control" required="">
                            <option value="">Select service*</option>
                            <option value="Service 1">Consulting</option>
                            <option value="Service 2">Development</option>
                            <option value="Service 3">Marketing</option>
                            <option value="Service 4">Support</option>
                        </select>
                        </div>
                    </div>
                    <div class="form-group mt-3">
                        <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>
                        <textarea class="form-control" name="message" rows="6" placeholder="Write a message*" required=""></textarea>
                        </div>
                    </div>
                    <div class="my-3">
                        <div class="loading">Loading</div>
                        <div class="error-message"></div>
                        <div class="sent-message">Your message has been sent. Thank you!</div>
                    </div>
                    <div class="text-center">
                        <button type="submit">Submit Message</button>
                    </div>

                    </div>
                </form>
                </div>
            </div>

            </div>

        </div>
        </div>
        </section>
        <!-- /End Contact Section-->

@endsection