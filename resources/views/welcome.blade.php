@extends('layouts.app')

@section('title', 'LocalSkill - Dari Skill Menjadi Peluang Ekonomi')

@section('content')

{{-- =========================================================
    HERO
========================================================= --}}
<section class="localskill-hero">

    <div class="container">

        <div class="row align-items-center min-vh-75">

            <div class="col-lg-7">

                <span class="hero-label">
                    PLATFORM LAYANAN LOKAL
                </span>

                <h1 class="hero-title mt-3">
                    Temukan Skill,
                    <br>
                    Temukan Solusi.
                </h1>

                <p class="hero-description mt-4">
                    Temukan layanan dari orang-orang dengan skill
                    yang kamu butuhkan. Atau ubah skill yang kamu punya
                    menjadi peluang ekonomi.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">

                    <a
                        href="#layanan"
                        class="btn localskill-btn-primary"
                    >
                        Cari Layanan
                    </a>

                    <a
                        href="{{ url('/register') }}"
                        class="btn localskill-btn-outline"
                    >
                        Jadi Provider
                    </a>

                </div>

            </div>

            <div class="col-lg-5">

                <div class="hero-card">

                    <div class="hero-card-icon">
                        <i class="bi bi-person-check"></i>
                    </div>

                    <h5>
                        Skill Lokal, Peluang Nyata
                    </h5>

                    <p>
                        Hubungkan kebutuhan masyarakat dengan provider lokal
                        yang memiliki skill sesuai.
                    </p>

                    <div class="hero-card-items">

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            Provider terverifikasi
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            Layanan berbasis skill
                        </div>

                        <div>
                            <i class="bi bi-check-circle-fill"></i>
                            Mendukung ekonomi lokal
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    KATEGORI
========================================================= --}}
<section
    class="localskill-categories"
    id="kategori"
>

    <div class="container">

        <div class="section-heading">

            <span class="section-label">
                TEMUKAN SESUAI KEBUTUHAN
            </span>

            <h2>
                Kategori Populer
            </h2>

            <p>
                Temukan berbagai layanan berdasarkan kategori
                dan skill yang kamu butuhkan.
            </p>

        </div>

         <div class="row g-4">

        @forelse ($categories as $category)

            <div class="col-6 col-lg-4">

                <a
                    href="{{ auth()->check() && auth()->user()->role === 'customer'
                        ? route('customer.services.index', ['category' => $category->id])
                        : route('login') }}"
                    class="category-card"
                >

                    <div class="category-icon category-icon-lavender">

                        @if ($loop->index === 0)
                            <i class="bi bi-pc-display"></i>
                        @elseif ($loop->index === 1)
                            <i class="bi bi-lightning-charge"></i>
                        @elseif ($loop->index === 2)
                            <i class="bi bi-tools"></i>
                        @elseif ($loop->index === 3)
                            <i class="bi bi-palette"></i>
                        @elseif ($loop->index === 4)
                            <i class="bi bi-book"></i>
                        @else
                            <i class="bi bi-grid"></i>
                        @endif

                    </div>

                    <h5>
                        {{ $category->nama_category }}
                    </h5>

                    <p>
                        {{ $category->deskripsi ?? 'Temukan layanan sesuai kategori ini.' }}
                    </p>

                </a>

            </div>

        @empty

            <div class="col-12">

                <div class="text-center py-5">

                    <p class="text-secondary mb-0">
                        Belum ada kategori layanan.
                    </p>

                </div>

            </div>

        @endforelse

    </div>

    </div>

</section>


{{-- =========================================================
    LAYANAN
========================================================= --}}
<section
    class="localskill-services"
    id="layanan"
>

    <div class="container">

        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 section-heading"
        >

            <div>

                <span class="section-label">
                    LAYANAN UNTUK KEBUTUHANMU
                </span>

                <h2>
                    Layanan Populer
                </h2>

                <p>
                    Temukan provider lokal dengan skill yang sesuai
                    untuk membantu kebutuhanmu.
                </p>

            </div>

            <a
                href="{{ auth()->check() && auth()->user()->role === 'customer'
                    ? route('customer.services.index')
                    : route('login') }}"
                class="localskill-text-link"
            >
                Lihat Semua
                <i class="bi bi-arrow-right"></i>
            </a>

        </div>


        <div class="row g-4">

            @forelse ($services as $service)

                <div class="col-md-6 col-lg-4">

                    <a
                        href="{{ auth()->check() && auth()->user()->role === 'customer'
                            ? route('customer.services.show', $service)
                            : route('login') }}"
                        class="service-card text-decoration-none d-block"
                    >

                        <div class="service-card-top">

                            <span class="service-category">
                                {{ $service->category->nama_category }}
                            </span>

                            <span class="service-status">
                                Tersedia
                            </span>

                        </div>

                        <h5>
                            {{ $service->nama_service }}
                        </h5>

                        <p>
                            {{ $service->deskripsi
                                ? \Illuminate\Support\Str::limit(
                                    $service->deskripsi,
                                    100
                                )
                                : 'Tidak ada deskripsi.'
                            }}
                        </p>

                        <div class="service-provider">

                            <div class="provider-avatar">
                                {{ strtoupper(substr($service->provider->nama, 0, 2)) }}
                            </div>

                            <div>

                                <strong>
                                    {{ $service->provider->nama }}
                                </strong>

                                <span>
                                    <i class="bi bi-geo-alt"></i>

                                    {{ $service->provider->providerProfile->area_layanan ?? '-' }}
                                </span>

                            </div>

                        </div>

                        <div class="service-divider"></div>

                        <div class="service-bottom">

                            <span>
                                Mulai dari
                            </span>

                            <strong>
                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                            </strong>

                        </div>

                    </a>

                </div>

            @empty

                <div class="col-12">

                    <div class="dashboard-card text-center py-5">

                        <i class="bi bi-search fs-1 text-secondary"></i>

                        <h5 class="fw-bold mt-3">
                            Belum Ada Layanan
                        </h5>

                        <p class="text-secondary mb-0">
                            Belum ada layanan aktif yang tersedia.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>


{{-- =========================================================
    CARA KERJA
========================================================= --}}
<section
    class="localskill-how-it-works"
    id="cara-kerja"
>

    <div class="container">

        <div class="section-heading text-center mx-auto">

            <span class="section-label">
                CARA KERJA
            </span>

            <h2>
                Mendapatkan Layanan Jadi Lebih Mudah
            </h2>

            <p>
                LocalSkill membantu kamu menemukan provider yang tepat
                dan mengajukan layanan dengan langkah yang sederhana.
            </p>

        </div>


        <div class="row g-4">

            {{-- Step 1 --}}
            <div class="col-md-6 col-lg-3">

                <div class="how-it-works-card">

                    <span class="step-number">
                        01
                    </span>

                    <div class="how-it-works-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h5>
                        Cari Layanan
                    </h5>

                    <p>
                        Cari layanan berdasarkan kebutuhan, skill,
                        kategori, atau area layanan.
                    </p>

                </div>

            </div>


            {{-- Step 2 --}}
            <div class="col-md-6 col-lg-3">

                <div class="how-it-works-card">

                    <span class="step-number">
                        02
                    </span>

                    <div class="how-it-works-icon">
                        <i class="bi bi-person-check"></i>
                    </div>

                    <h5>
                        Pilih Provider
                    </h5>

                    <p>
                        Lihat detail layanan dan profil provider
                        sebelum menentukan pilihan.
                    </p>

                </div>

            </div>


            {{-- Step 3 --}}
            <div class="col-md-6 col-lg-3">

                <div class="how-it-works-card">

                    <span class="step-number">
                        03
                    </span>

                    <div class="how-it-works-icon">
                        <i class="bi bi-send"></i>
                    </div>

                    <h5>
                        Ajukan Request
                    </h5>

                    <p>
                        Masukkan kebutuhan, metode pelayanan,
                        lokasi, serta waktu yang diinginkan.
                    </p>

                </div>

            </div>


            {{-- Step 4 --}}
            <div class="col-md-6 col-lg-3">

                <div class="how-it-works-card">

                    <span class="step-number">
                        04
                    </span>

                    <div class="how-it-works-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>

                    <h5>
                        Selesaikan Layanan
                    </h5>

                    <p>
                        Provider menyelesaikan layanan dan Customer
                        mengonfirmasi penyelesaiannya.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =========================================================
    PROVIDER CTA
========================================================= --}}
<section class="localskill-provider-cta">

    <div class="container">

        <div class="provider-cta-card">

            <div class="row align-items-center g-4">

                <div class="col-lg-8">

                    <span class="section-label">
                        PUNYA SKILL?
                    </span>

                    <h2>
                        Ubah Skill Kamu Menjadi Peluang Ekonomi.
                    </h2>

                    <p>
                        Bagikan keahlianmu, tawarkan layanan kepada masyarakat,
                        dan kembangkan peluang dari skill yang kamu miliki.
                    </p>

                </div>

                <div class="col-lg-4 text-lg-end">

                    <a
                        href="{{ url('/register') }}"
                        class="btn localskill-btn-primary"
                    >
                        Jadi Provider
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection