@extends('layouts.app')

@section('title', 'Beranda — The Forest Island Purwokerto')

@section('content')

{{-- 1. HERO SECTION --}}
<section class="py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>
                    AIR PEGUNUNGAN ALAMI &bull; BUKA 07.00 - 16.00 WIB
                </span>

                <h1 class="display-5 fw-bold text-forest mb-3">
                    Nikmati Kesegaran Berenang di Tengah Sejuknya Air Pegunungan
                </h1>

                <p class="text-secondary mb-4">
                    Rasakan kesegaran kolam renang alami dengan pemandangan hutan asri di Baturraden. Pesan tiket harian dan paket keluarga dengan mudah via WhatsApp.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ url('/promo') }}" class="btn btn-light border px-4 py-2 rounded-3 fw-semibold">
                        Lihat Promo
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-forest px-4 py-2 rounded-3 fw-semibold">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi Kami
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4 pt-3 border-top small text-secondary fw-medium">
                    <span><i class="bi bi-snow text-forest me-1"></i> Udara Sejuk 24&deg;C</span>
                    <span><i class="bi bi-droplet text-forest me-1"></i> Sumber Mata Air Asli</span>
                    <span><i class="bi bi-people text-forest me-1"></i> Ramah Keluarga</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="position-relative rounded-4 overflow-hidden shadow-lg bg-secondary-subtle" style="aspect-ratio: 4/3;">
                    <img src="{{ asset('images/hero.jpg') }}" alt="The Forest Island Purwokerto"
                         class="w-100 h-100 object-fit-cover"
                         style="object-position: center 55%;">
                    <div class="position-absolute bottom-0 start-0 end-0 m-3 bg-white bg-opacity-95 rounded-4 p-3 shadow-sm d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase fw-bold text-success" style="font-size: 0.65rem; letter-spacing: 1px;">
                                The Forest Island Purwokerto
                            </div>
                            <div class="fw-bold text-dark small">Kolam Renang dengan Taman Dinosaurus</div>
                        </div>
                        <span class="badge rounded-3 bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-50 px-3 py-2 fw-bold">
                            <i class="bi bi-star-fill text-warning me-1"></i> 4.2/5
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. SECTION VIDEO / KESERUAN --}}
<section class="bg-white py-5 border-top border-bottom">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                @php
                    // Sesuaikan jumlah dan nama file sesuai yang ada di public/videos/
                    $videos = [
                        ['file' => 'videos/video1.mp4', 'label' => 'Suasana Kolam Utama'],
                        ['file' => 'videos/video2.mp4', 'label' => 'Taman Dinosaurus'],
                        ['file' => 'videos/video3.mp4', 'label' => 'Area Bermain Anak'],
                        // Tambah baris di bawah ini jika ada video 4 & 5:
                        // ['file' => 'videos/video4.mp4', 'label' => 'Gazebo & Cafe'],
                        // ['file' => 'videos/video5.mp4', 'label' => 'Pemandangan Hutan'],
                    ];
                @endphp

                <div class="d-flex align-items-center justify-content-center gap-3">
                    {{-- Tombol Panah Kiri (Previous) --}}
                    <button type="button"
                            class="btn btn-light border shadow-sm rounded-circle d-flex align-items-center justify-content-center shrink-0"
                            style="width: 42px; height: 42px;"
                            data-bs-target="#videoCarousel"
                            data-bs-slide="prev"
                            aria-label="Video Sebelumnya">
                        <i class="bi bi-chevron-left text-forest fw-bold"></i>
                    </button>

                    {{-- Carousel Video 9:16 --}}
                    <div id="videoCarousel" class="carousel slide" data-bs-interval="false" data-bs-touch="false" style="width: 100%; max-width: 280px;">
                        <div class="carousel-inner rounded-4 overflow-hidden bg-dark border shadow" style="aspect-ratio: 9/16;">
                            @foreach ($videos as $index => $vid)
                                <div class="carousel-item h-100 {{ $index === 0 ? 'active' : '' }}">
                                    <video controls
                                           muted
                                           playsinline
                                           preload="auto"
                                           {{ $index === 0 ? 'autoplay' : '' }}
                                           class="w-100 h-100 object-fit-cover">
                                        <source src="{{ route('video.stream', ['filename' => basename($vid['file'])]) }}" type="video/mp4">
                                        Browser Anda tidak mendukung pemutar video.
                                    </video>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tombol Panah Kanan (Next) --}}
                    <button type="button"
                            class="btn btn-light border shadow-sm rounded-circle d-flex align-items-center justify-content-center shrink-0"
                            style="width: 42px; height: 42px;"
                            data-bs-target="#videoCarousel"
                            data-bs-slide="next"
                            aria-label="Video Berikutnya">
                        <i class="bi bi-chevron-right text-forest fw-bold"></i>
                    </button>
                </div>

                {{-- Penanda Urutan Video (Contoh: Video 1 dari 3) --}}
                <div class="text-center mt-3">
                    <span class="badge rounded-pill bg-light text-secondary border px-3 py-2 fw-medium">
                        Video <span id="videoCounter">1</span> dari {{ count($videos) }}
                    </span>
                </div>
            </div>

            <div class="col-lg-7">
                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 mb-3 fw-semibold">
                    DESTINASI KELUARGA &bull; BATURRADEN
                </span>
                <h2 class="fw-bold text-forest mb-3">Nikmati Keseruan!</h2>
                <p class="text-secondary mb-4">
                    Rasakan kesegaran kolam alami dengan pemandangan hutan asri, area bermain anak, hingga wahana Taman Dinosaurus. Pesan tiket harian dan paket rombongan dengan mudah via WhatsApp.
                </p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ url('/promo') }}" class="btn btn-light border px-4 py-2 rounded-3 fw-semibold">Lihat Promo</a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-forest px-4 py-2 rounded-3 fw-semibold">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi Kami
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 pt-3 border-top small text-secondary fw-medium">
                    <span><i class="bi bi-snow text-forest me-1"></i> Udara Sejuk</span>
                    <span><i class="bi bi-tree text-forest me-1"></i> Nuansa Hutan Asli</span>
                    <span><i class="bi bi-geo-alt text-forest me-1"></i> Akses Mudah</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Script Autoplay, Auto-Next saat Video Selesai, & Update Counter --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const videoCarousel = document.getElementById('videoCarousel');
        const videoCounter = document.getElementById('videoCounter');

        if (!videoCarousel) return;

        const carouselInstance = bootstrap.Carousel.getOrCreateInstance(videoCarousel, {
            interval: false,
            wrap: true
        });

        const videos = videoCarousel.querySelectorAll('video');

        // 1. Jika video selesai diputar, otomatis lanjut ke slide/video berikutnya
        videos.forEach(function (vid) {
            vid.addEventListener('ended', function () {
                carouselInstance.next();
            });
        });

        // 2. Saat mulai bergeser: pause & reset semua video, lalu update counter
        videoCarousel.addEventListener('slide.bs.carousel', function (event) {
            videos.forEach(function (vid) {
                vid.pause();
                vid.currentTime = 0;
            });
            if (videoCounter) {
                videoCounter.textContent = event.to + 1;
            }
        });

        // 3. Setelah selesai bergeser: otomatis putar video yang sedang aktif
        videoCarousel.addEventListener('slid.bs.carousel', function () {
            const activeVideo = videoCarousel.querySelector('.carousel-item.active video');
            if (activeVideo) {
                activeVideo.play().catch(function () {});
            }
        });

        // 4. Pastikan video pertama langsung jalan saat halaman dibuka
        const firstVideo = videoCarousel.querySelector('.carousel-item.active video');
        if (firstVideo) {
            firstVideo.play().catch(function () {});
        }
    });
</script>

{{-- 3. FASILITAS & KENYAMANAN --}}
<section class="py-5 text-center">
    <div class="container">
        <h2 class="fw-bold text-forest">Fasilitas &amp; Kenyamanan</h2>
        <p class="text-secondary small">Fasilitas Utama, Ruang Santai, Toilet, Gazebo, dan Area Parkir.</p>

        <div class="d-flex justify-content-center gap-2 mt-3 mb-5">
            <a href="{{ url('/wahana') }}" class="btn btn-light border rounded-pill px-4 py-2 small fw-semibold">Lihat Wahana</a>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-forest rounded-pill px-4 py-2 small fw-semibold">
                Tanya Fasilitas via WhatsApp
            </a>
        </div>

        @php
            $fasilitas = [
                ['icon' => 'bi-cup-hot', 'color' => 'text-primary bg-primary', 'title' => 'Area Santai', 'desc' => 'Area duduk & suasana nyaman'],
                ['icon' => 'bi-droplet-half', 'color' => 'text-success bg-success', 'title' => 'Ruang Bilas & Ganti', 'desc' => 'Tempat bilas bersih'],
                ['icon' => 'bi-house-heart', 'color' => 'text-warning bg-warning', 'title' => 'Gazebo', 'desc' => 'Tempat berkumpul keluarga'],
                ['icon' => 'bi-p-square', 'color' => 'text-info bg-info', 'title' => 'Area Parkir', 'desc' => 'Kendaraan lebih terarah'],
                ['icon' => 'bi-shield-check', 'color' => 'text-success bg-success', 'title' => 'Toilet & Kebersihan', 'desc' => 'Fasilitas selalu terjaga'],
                ['icon' => 'bi-water', 'color' => 'text-warning bg-warning', 'title' => 'Mata Air Alami', 'desc' => 'Kualitas air segar dijaga'],
                ['icon' => 'bi-people', 'color' => 'text-danger bg-danger', 'title' => 'Ramah Keluarga', 'desc' => 'Aman untuk segala usia'],
                ['icon' => 'bi-geo-alt', 'color' => 'text-primary bg-primary', 'title' => 'Akses Mudah', 'desc' => 'Tepi Jl. Raya Baturraden'],
            ];
        @endphp

        <div class="row g-4">
            @foreach ($fasilitas as $item)
                <div class="col-6 col-md-3">
                    <div class="d-flex flex-column align-items-center">
                        <div class="rounded-circle {{ $item['color'] }} bg-opacity-10 d-flex align-items-center justify-content-center mb-2" style="width: 56px; height: 56px;">
                            <i class="bi {{ $item['icon'] }} fs-4"></i>
                        </div>
                        <small class="text-secondary fw-semibold">{{ $item['title'] }}</small>
                        <div class="fw-bold text-dark small">{{ $item['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 4. LOKASI GOOGLE MAPS --}}
<section id="lokasi" class="pb-5">
    <div class="container">
        <div class="rounded-4 overflow-hidden shadow-sm border bg-white">
            <iframe
                src="https://www.google.com/maps?q=The+Forest+Island+Purwokerto&output=embed"
                width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </div>
</section>

{{-- 5. ALAMAT, JAM BUKA, & FAQ --}}
<section class="py-4">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-forest">Alamat, Jam Buka, dan Yang Sering Ditanyakan</h2>
            <p class="text-secondary small">Informasi ringkas supaya calon pengunjung dapat cepat mengambil keputusan.</p>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-forest rounded-pill px-4 py-2 small fw-semibold mt-2">
                <i class="bi bi-whatsapp me-1"></i> Hubungi Kami
            </a>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                    <h6 class="fw-bold mb-1">Alamat</h6>
                    <p class="small text-secondary mb-0">Jl. Raya Baturaden No. Km. 6, Dusun I Pandak, Kec. Baturaden, Kab. Banyumas, Jawa Tengah. Lokasi mudah dijangkau dengan area parkir luas.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                    <h6 class="fw-bold mb-1">Jam Buka</h6>
                    <p class="small text-secondary mb-0">Buka setiap hari pukul 07.00 - 16.00 WIB (Jumat tutup untuk pemeliharaan rutin kolam dan fasilitas).</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                    <h6 class="fw-bold mb-1">Sering Ditanyakan: Tiket Bisa Online?</h6>
                    <p class="small text-secondary mb-0">Bisa reservasi rombongan atau tanya info tiket langsung melalui WhatsApp resmi, serta pembelian langsung di loket (Tunai &amp; QRIS).</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                    <h6 class="fw-bold mb-1">Sering Ditanyakan: Sudah Termasuk Fasilitas?</h6>
                    <p class="small text-secondary mb-0">Tiket masuk sudah mencakup akses kolam renang utama dan area wisata. Untuk sewa aula atau paket khusus dapat menghubungi WhatsApp kami.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                    <h6 class="fw-bold mb-1">Sering Ditanyakan: Batas Usia Kolam Anak?</h6>
                    <p class="small text-secondary mb-0">Tersedia beberapa kolam anak yang ramah dan aman dengan pengawasan tim penyelamat kolam, cocok untuk balita hingga usia 12 tahun.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3">
                    <h6 class="fw-bold mb-1">Sering Ditanyakan: Apa yang Harus Dibawa?</h6>
                    <p class="small text-secondary mb-0">Bawa pakaian renang yang nyaman, handuk, baju ganti, dan perlengkapan pribadi lainnya untuk kenyamanan selama berwisata.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection