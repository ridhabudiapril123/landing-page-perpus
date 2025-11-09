{{-- content --}}
@extends('layouts.template')

{{-- 2. Mengisi "lubang" @yield('content') --}}
@section('content')

    <main class="main">

        <div class="page-title" data-aos="fade">
            <div class="heading">
                <div class="container">
                    <div class="row d-flex justify-content-center text-center">
                        <div class="col-lg-8">
                            <h1 class="heading-title">Tentang Kami</h1>
                            <p class="mb-0">
                                Kenali lebih dekat profil, sejarah, dan visi misi perpustakaan kami.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div><section id="about" class="about">
            <div class="container" data-aos="fade-up">

                <div class="row gy-4">

                    <div class="col-lg-6" data-aos-delay="100">
                        <div class="image-wrapper">
                            <img src="{{ asset('template/assets/img/perpus.jpg') }}" class="img-fluid" alt="Foto Perpustakaan">
                            
                            </div>
                    </div>

                    <div class="col-lg-6" data-aos-delay="200">
                        <div class="content">
                            <h3>Profile Perpustakaan</h3>
                            <p>
                                Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo
                                odio sint voluptas consequatur ut a odio voluptatem. Sit dolorum
                                debitis veritatis natus dolores. Quasi ratione sint. Sit quaerat
                                ipsum dolorem.
                            </p>
                            <p>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Hic laborum mollitia saepe ad expedita! Veritatis ex tenetur ipsam sequi laboriosam iusto quaerat! Sed maxime, itaque tempore id quo quis numquam?
                            </p>

                            <div class="stats-row">
                                <div class="stat-item">
                                    <span class="number">1000+</span>
                                    <span class="label">Total Buku</span>
                                </div>
                                <div class="stat-item">
                                    <span class="number">500+</span>
                                    <span class="label">Anggota Aktif</span>
                                </div>
                                <div class="stat-item">
                                    <span class="number">20+</span>
                                    <span class="label">Kategori</span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div></div>
        </section><section id="details" class="details section-bg"> <div class="container" data-aos="fade-up">

                <div class="row gy-4">
                    <div class="col-lg-8" data-aos-delay="100">
                        <h3>Sejarah</h3>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Hic laborum mollitia saepe ad expedita! Veritatis ex tenetur ipsam sequi laboriosam iusto quaerat! Sed maxime, itaque tempore id quo quis numquam?
                        </p>
                        <p>
                            Lorem ipsum dolor sit amet, consectetur adipisicing elit. Hic laborum mollitia saepe ad expedita! Veritatis ex tenetur ipsam sequi laboriosam iusto quaerat! Sed maxime, itaque tempore id quo quis numquam?
                        </p>
                    </div>
                    
                    <div class="col-lg-4" data-aos-delay="200">
                        <div class="details-card">
                            <h3>Lokasi</h3>
                            <p>
                                Jl. Raya Cipendeuy No. 123<br>
                                Subang, Jawa Barat<br>
                                41272<br><br>
                                <strong>Telepon:</strong> (0260) 123-456<br>
                                <strong>Email:</strong> info@perpus.com
                            </p>
                            </div>
                    </div>
                </div>

            </div>
        </section></main>

@endsection