@extends('layouts.app')

@section('title', $service->nama_service . ' - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-4">
            <a href="{{ route('customer.services.index') }}"
               class="text-decoration-none">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Layanan

            </a>
        </div>

        <div class="row g-4">

            {{-- Service Information --}}
            <div class="col-lg-8">

                <div class="dashboard-card mb-4">

                    <div class="d-flex justify-content-between
                                align-items-start mb-3">

                        <span class="section-label">
                            {{ $service->category->nama_category }}
                        </span>

                        <span class="badge bg-success">
                            Aktif
                        </span>

                    </div>

                    <h1 class="fw-bold mb-3">
                        {{ $service->nama_service }}
                    </h1>

                    <div class="mb-4">

                        <span class="fs-4 fw-bold">
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </span>

                    </div>

                    <div class="mb-4">

                        <h5 class="fw-bold">
                            Deskripsi Layanan
                        </h5>

                        <p class="text-secondary mb-0">
                            {{ $service->deskripsi ?: 'Tidak ada deskripsi.' }}
                        </p>

                    </div>

                    {{-- Service Skills --}}
                    <div>

                        <h5 class="fw-bold mb-3">
                            Skill yang Dibutuhkan
                        </h5>

                        @if ($service->skills->count())

                            <div class="d-flex flex-wrap gap-2">

                                @foreach ($service->skills as $skill)

                                    <span class="user-role user-role-provider">
                                        {{ $skill->nama_skill }}
                                    </span>

                                @endforeach

                            </div>

                        @else

                            <p class="text-secondary mb-0">
                                Belum ada skill yang ditentukan.
                            </p>

                        @endif

                    </div>

                </div>

            </div>


            {{-- Provider Information --}}
            <div class="col-lg-4">

                <div class="dashboard-card">

                    <h5 class="fw-bold mb-4">
                        Tentang Provider
                    </h5>

                    <div class="mb-3">

                        <small class="text-secondary d-block">
                            Nama
                        </small>

                        <strong>
                            {{ $service->provider->nama }}
                        </strong>

                    </div>

                    @if ($service->provider->providerProfile)

                        <div class="mb-3">

                            <small class="text-secondary d-block">
                                Status
                            </small>

                            @if ($service->provider->providerProfile->status_verifikasi === 'verified')

                                <span class="badge bg-success">
                                    <i class="bi bi-patch-check me-1"></i>
                                    Terverifikasi
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ ucfirst($service->provider->providerProfile->status_verifikasi) }}
                                </span>

                            @endif

                        </div>

                        @if ($service->provider->providerProfile->area_layanan)

                            <div class="mb-3">

                                <small class="text-secondary d-block">
                                    Area Layanan
                                </small>

                                <strong>
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $service->provider->providerProfile->area_layanan }}
                                </strong>

                            </div>

                        @endif

                        @if ($service->provider->providerProfile->pengalaman)

                            <div class="mb-3">

                                <small class="text-secondary d-block">
                                    Pengalaman
                                </small>

                                <p class="text-secondary mb-0">
                                    {{ $service->provider->providerProfile->pengalaman }}
                                </p>

                            </div>

                        @endif

                        @if ($service->provider->providerProfile->bio)

                            <div class="mb-4">

                                <small class="text-secondary d-block">
                                    Tentang Provider
                                </small>

                                <p class="text-secondary mb-0">
                                    {{ $service->provider->providerProfile->bio }}
                                </p>

                            </div>

                        @endif

                    @endif

                    {{-- Provider Skills --}}
                    <div class="mb-4">

                        <small class="text-secondary d-block mb-2">
                            Skill Provider
                        </small>

                        @if ($service->provider->skills->count())

                            <div class="d-flex flex-wrap gap-2">

                                @foreach ($service->provider->skills as $skill)

                                    <span class="user-role user-role-provider">
                                        {{ $skill->nama_skill }}
                                    </span>

                                @endforeach

                            </div>

                        @else

                            <p class="text-secondary mb-0">
                                Belum ada skill.
                            </p>

                        @endif

                    </div>

                    {{-- Chat Provider --}}
                        <a
                            href="{{ route('chat.start', $service->provider) }}"
                            class="btn btn-outline-primary w-100 mb-2"
                        >
                            <i class="bi bi-chat me-1"></i>
                            Chat Provider
                        </a>

                        {{-- Request Button --}}
                        <a
                            href="{{ route('customer.service-requests.create', $service) }}"
                            class="btn btn-primary w-100"
                        >
                            <i class="bi bi-file-earmark-plus me-1"></i>
                            Ajukan Service Request
                        </a>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection