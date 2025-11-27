@include('home.layouts.header')

<!-- ======= Hero Section ======= -->
<section id="hero">
    <div id="heroCarousel" data-bs-interval="3000" class="carousel slide carousel-fade" data-bs-ride="carousel">

        <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>

        <div class="carousel-inner" role="listbox">
            <div class="carousel-item active"
                style="background-image: url('{{ $profil && $profil->foto_usaha_1 ? asset('storage/' . $profil->foto_usaha_1) : asset('images/default.jpg') }}')">
            </div>
            <div class="carousel-item"
                style="background-image: url('{{ $profil && $profil->foto_usaha_2 ? asset('storage/' . $profil->foto_usaha_2) : asset('images/default.jpg') }}')">
            </div>
            <div class="carousel-item"
                style="background-image: url('{{ $profil && $profil->foto_usaha_3 ? asset('storage/' . $profil->foto_usaha_3) : asset('images/default.jpg') }}')">
            </div>
        </div>

        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>

        <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
            <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>

    </div>
</section><!-- End Hero -->

<main id="main">

    <section id="about" class="about">
        <div class="container">

            <div class="section-title">
                <h2>TENTANG {{ $profil ? $profil->nama_usaha : 'Restoran Kami' }}</h2>
            </div>

            <div class="row content">
                <div class="col-lg-6 pt-4 pt-lg-0">
                    <p>{{ $profil ? $profil->deskripsi : 'Deskripsi belum tersedia' }}</p><br>
                </div>
                <div class="col-lg-6">
                    <img style="width: 100%;"
                        src="{{ $profil && $profil->foto_usaha_1 ? asset('storage/' . $profil->foto_usaha_1) : asset('images/default.jpg') }}"
                        alt="Foto Profil Usaha" />
                </div>
            </div>

        </div>
    </section>

    <section id="about" class="about">
        <div class="container">
            <div class="section-title">
                <h2>Informasi</h2>
                <p>Selamat Datang di Restoran kami</p>
            </div>

            <div class="row content">
                <div class="col-lg-6">
                    @if ($profil && $profil->maps_link)
                        <iframe src="{{ $profil->maps_link }}" width="100%" height="450" style="border:0;"
                            allowfullscreen="" loading="lazy"></iframe>
                    @else
                        <h3>{{ $profil ? $profil->nama_usaha : 'Restoran kami' }} belum menambahkan google maps</h3>
                    @endif
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0">
                    <p>Informasi Mengenai Restoran</p>
                    <ul>
                        <li><i class="ri-check-double-line"></i> Jam Buka :
                            {{ $profil ? $profil->jambuka : 'Belum tersedia' }}</li>
                        <li><i class="ri-check-double-line"></i> Alamat :
                            {{ $profil ? $profil->alamat : 'Belum tersedia' }}</li>
                        <li><i class="ri-check-double-line"></i> No Telepon :
                            {{ $profil ? $profil->nomor_telepon : 'Belum tersedia' }}</li>
                        <li><i class="ri-check-double-line"></i> Instagram :
                            @if ($profil && $profil->instagram)
                                <a href="https://instagram.com/{{ $profil->instagram }}">{{ $profil->instagram }}</a>
                            @else
                                Belum tersedia
                            @endif
                        </li>
                        <li><i class="ri-check-double-line"></i> TikTok :
                            @if ($profil && $profil->tiktok)
                                <a href="https://tiktok.com/{{ $profil->tiktok }}">{{ $profil->tiktok }}</a>
                            @else
                                Belum tersedia
                            @endif
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section><!-- End My & Family Section -->


    <section id="fasilitas" class="fasilitas">
        <div class="container">
            <div class="section-title">
                <h2>Fasilitas Kami</h2>
                <p>Berikut adalah fasilitas yang tersedia di tempat kami</p>
            </div>

            <div class="row">
                @foreach ($fasilitas as $item)
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            {{-- Carousel --}}
                            @if ($item->gambar->count())
                                <div id="carouselFasilitas{{ $item->id }}" class="carousel slide"
                                    data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach ($item->gambar as $index => $g)
                                            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                                                <img src="{{ asset('storage/' . $g->gambar) }}" class="d-block w-100"
                                                    style="height: 300px; object-fit: cover;">
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($item->gambar->count() > 1)
                                        <button class="carousel-control-prev" type="button"
                                            data-bs-target="#carouselFasilitas{{ $item->id }}"
                                            data-bs-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Previous</span>
                                        </button>
                                        <button class="carousel-control-next" type="button"
                                            data-bs-target="#carouselFasilitas{{ $item->id }}"
                                            data-bs-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="visually-hidden">Next</span>
                                        </button>
                                    @endif
                                </div>
                            @else
                                <img src="{{ asset('images/no-image.jpg') }}" class="card-img-top"
                                    style="height: 300px; object-fit: cover;">
                            @endif

                            {{-- Deskripsi --}}
                            <div class="card-body">
                                <h5 class="card-title text-center">{{ $item->nama_fasilitas }}</h5>
                                <p class="card-text">{{ $item->deskripsi }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- ======= Features Section ======= -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-title">
                <h2>PELAYANAN ONLINE</h2>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 icon-box">
                    <div class="icon"><i class="bi bi-laptop"></i></div>
                    <h4 class="title"><a href="">Pemesanan</a></h4>
                    <p class="description">Layanan pemesanan meja dan menu secara online bisa Anda lakukan dari rumah.
                    </p>
                </div>
                <div class="col-lg-4 col-md-6 icon-box">
                    <div class="icon"><i class="bi bi-bar-chart"></i></div>
                    <h4 class="title"><a href="">Pembayaran</a></h4>
                    <p class="description">Pembayaran dapat dilakukan melalui E-Money atau transfer antar bank.</p>
                </div>
                <div class="col-lg-4 col-md-6 icon-box">
                    <div class="icon"><i class="bi bi-hand-thumbs-up"></i></div>
                    <h4 class="title"><a href="">Mudah Digunakan</a></h4>
                    <p class="description">Anda dapat memesan dan melihat tentang profil kami secara mudah dan cepat.
                    </p>
                </div>
            </div>
        </div>
    </section><!-- End Features Section -->

    <!-- ======= Recent Photos Section ======= -->
    <section id="recent-photos" class="recent-photos">
        <div class="container">

            <div class="section-title">
                <h2>MENU SPESIAL</h2>
                <p>Menyediakan menu makanan dan minuman yang berkualitas. Kini, siapapun bisa berwisata kuliner hanya
                    dengan mengunjungi restoran kami. Semua yang Anda cari ada di sini!</p>
            </div>

            <div class="recent-photos-slider swiper-container">
                <div class="swiper-wrapper align-items-center">
                    @foreach ($menus as $menu)
                        @foreach ($menu->gambar as $g)
                            <div class="swiper-slide" style="height: 100px;">
                                <a href="{{ asset('storage/gambar_menu/' . $g->gambar) }}" class="glightbox">
                                    <img src="{{ asset('storage/' . $g->gambar) }}" class="img-fluid"
                                        style="object-fit: cover;" alt="">
                                </a>
                            </div>
                        @endforeach
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>
            </div>

        </div>
    </section><!-- End Recent Photos Section -->

</main><!-- End #main -->

@include('home.layouts.footer')
