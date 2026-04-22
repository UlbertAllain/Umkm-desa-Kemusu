@extends('layouts.app')

@section('content')
<main>
    <section class="hero" id="hero" style="height: 100vh; overflow: hidden;">
        <!-- Wrapper untuk slider -->
        <div class="swiper-container">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div
                    class="swiper-slide"
                    style="
                        background-image: url('https://lh5.googleusercontent.com/p/AF1QipNmnyYTpbdpEK7baV013W66e2DGVZOjEWgfVW52=w506-h240-k-no');
                        background-size: cover;
                        background-repeat: no-repeat;
                        background-position: center;
                        height: 100vh;
                    "
                ></div>
                <!-- Slide 2 -->
                <div
                    class="swiper-slide"
                    style="
                        background-image:  url('{{ asset('frontend/assets/images/bd.jpg') }}');
                        background-size: cover;
                        background-repeat: no-repeat;
                        background-position: center;
                        height: 100vh;
                    "
                ></div>
                <!-- Slide 3 -->
                <div
                    class="swiper-slide"
                    style="
                        background-image:  url('{{ asset('frontend/assets/images/bd2.jpg') }}');
                        background-size: cover; 
                        background-repeat: no-repeat;
                        background-position: center;
                        height: 100vh;
                    "
                ></div>
            </div>
            <!-- Tombol Navigasi -->
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>

        <div class="hero-content h-100 d-flex justify-content-center align-items-center flex-column" style="position: absolute; z-index: 10; width: 100%;">
    <h1
        class="text-center text-white display-4 fade-loop"
        style="animation: fade 3s infinite; font-family: 'Rubik Vinyl', sans-serif;"
    >
        Jelajah muter - muter Kemusu
    </h1>
</div>

    </section>
</main>
<script>
    // Inisialisasi Swiper
    const swiper = new Swiper('.swiper-container', {
        loop: true, // Slide berulang
        autoplay: {
            delay: 5000, // Delay antar slide (5 detik)
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
    });
</script>

<style>
.hero-content {
    position: absolute;
    z-index: 10; /* Prioritas lebih tinggi dari slider */
    top: 50%; /* Posisikan di tengah */
    left: 50%;
    transform: translate(-50%, -50%); /* Sentris */
    text-align: center;
}

.swiper-container {
    position: relative;
    z-index: 1; /* Slider berada di bawah hero-content */
}

.swiper-slide {
    height: 100vh; /* Pastikan slider tetap memenuhi layar */
}
</style>

<style>
/* Import font dari Google Fonts */
@import url('https://fonts.googleapis.com/css2?family=Rubik+Vinyl&display=swap');

/* Keyframes untuk fade in-out */
@keyframes fade {
    0%, 100% {
        opacity: 0; /* Hilang */
    }
    50% {
        opacity: 1; /* Timbul */
    }
}

/* Tambahkan class fade-loop */
.fade-loop {
    animation: fade 3s infinite; /* Durasi 3 detik dengan looping tak terbatas */
}
</style>

<!--=============== Why us ===============-->
<section class="container why-us text-center">
    <h2 class="section-title">Eh Tapi Kenapa Harus Kemusu</h2>
    <hr width="40" class="text-center" />
    <div class="row mt-5">
        <div class="col-lg-4 mb-3">
            <div class="card pt-4 pb-3 px-2">
                <div class="why-us-content">
                    <i class="bx bx-money why-us-icon mb-4"></i>
                    <h4 class="mb-3">Murah</h4>
                    <p>Jajanan? tentunya murah semua dan ramah dikantong</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="card pt-4 pb-3 px-2">
                <div class="why-us-content">
                    <i class="bx bxs-heart why-us-icon mb-4"></i>
                    <h4 class="mb-3">Pelayanan Ramah</h4>
                    <p>Warga yang sangat ramah, dan mudah berbaur</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="card pt-4 pb-3 px-2">
                <div class="why-us-content">
                    <i class="bx bx-timer why-us-icon mb-4"></i>
                    <h4 class="mb-3">Strategis</h4>
                    <p>
                        Lokasi Kemusu sangat strategis dan dekat dengan jalan raya, sehingga mudah diakses
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!--=============== UMKM Unggulan ===============-->
<section class="container text-center mt-5">
    <h2 class="section-title">UMKM Unggulan</h2>
    <hr width="40" class="text-center" />
    <div class="row mt-5 justify-content-center">
        @foreach ($featuredUmkms as $umkm)
        <div class="col-lg-6 mb-5">
    <div class="card shadow-lg border-0">
        <div class="row g-0">
            <!-- Gambar UMKM -->
            <div class="col-md-6">
                <a 
                    href="https://www.google.com/maps?q={{ $umkm->latitude }},{{ $umkm->longitude }}" 
                    target="_blank" 
                    class="d-block"
                >
                    <img 
                        src="{{ $umkm->image_url ? asset('storage/' . $umkm->image_url) : asset('images/default-placeholder.png') }}" 
                        class="img-fluid featured-image" 
                        alt="{{ $umkm->name ?? 'UMKM Unggulan' }}"
                    >
                </a>
            </div>
            <div class="col-md-6">
                <div class="card-body d-flex flex-column justify-content-center">
                    <h3 class="card-title text-primary fw-bold">
                        {{ $umkm->name ?? 'Nama UMKM Tidak Tersedia' }}
                    </h3>
                    <p class="card-text text-muted">
                        <strong>Pemilik:</strong> {{ $umkm->owner ?? 'Pemilik tidak tersedia.' }}
                    </p>
                    <p class="card-text">
                        <strong>Produk:</strong> {{ $umkm->product ?? 'Produk tidak tersedia' }}
                    </p>
                    <p class="card-text">
                        <strong>Lokasi:</strong> {{ $umkm->location ?? 'Lokasi tidak tersedia' }}
                    </p>
                    <a 
                        href="https://wa.me/{{ preg_replace('/\D/', '', $umkm->contact) }}?text={{ urlencode('Halo, saya tertarik dengan produk Anda!') }}" 
                        target="_blank" 
                        class="btn btn-primary mt-3"
                    >
                        Hubungi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

        @endforeach
    </div>
</section>


<!--=============== List UMKM ===============-->
<section class="container text-center mt-5">
    <h2 class="section-title">Apa aja sih yang ada di sini</h2>
    <hr width="40" class="text-center" />
    <div class="row mt-5">
        <!-- Cek apakah data UMKM tersedia -->
        @if ($filteredUmkms->isNotEmpty())
            @foreach ($filteredUmkms as $umkm)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card shadow">
                        <!-- Gambar UMKM -->
                        <img 
                            src="{{ $umkm->image_url }}" 
                            class="card-img-top" 
                            alt="{{ $umkm->name ?? 'UMKM' }}"
                        >
                        <div class="card-body">
                            <!-- Nama UMKM -->
                            <h5 class="card-title">{{ $umkm->name ?? 'Nama UMKM Tidak Tersedia' }}</h5>
                            <!-- Pemilik UMKM -->
                            <p class="card-text">
                                {{ $umkm->owner ?? 'Pemilik UMKM belum tersedia.' }}
                            </p>
                            <ul class="list-group list-group-flush text-start">
                                <!-- Detail Produk -->
                                <li class="list-group-item">
                                    <strong>Produk:</strong> {{ $umkm->product ?? 'Produk tidak tersedia' }}
                                </li>
                                <!-- Lokasi -->
                                <li class="list-group-item">
                                    <strong>Lokasi:</strong> {{ $umkm->location ?? 'Lokasi tidak tersedia' }}
                                </li>
                                <!-- Kontak -->
                                <li class="list-group-item">
                                    <strong>Kontak:</strong> 
                                    <a 
                                        href="https://wa.me/{{ preg_replace('/\D/', '', $umkm->contact) }}?text={{ urlencode('Halo, saya tertarik dengan produk Anda!') }}" 
                                        target="_blank" 
                                        class="text-decoration-none"
                                    >
                                        {{ $umkm->contact ?? 'Kontak tidak tersedia' }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <!-- Pesan fallback jika tidak ada data -->
            <p class="text-center">Belum ada data UMKM yang tersedia.</p>
        @endif
    </div>
</section>


<!--=============== Video ===============-->
<section class="container text-center mt-5">
    <h2 class="section-title">Profil Desa Kemusu</h2>
    <hr width="40" class="text-center" />
    <div class="row mt-5">
        <div class="col-12">
            <iframe
                width="100%"
                height="500px"
                  src="https://www.youtube.com/embed/fCEOi25XhfQ"
                allowfullscreen
            ></iframe>
        </div>
    </div>
</section>
</main>
@endsection
