@extends('layouts.app')

@section('title', 'Cari Layanan - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-5">
            <span class="section-label">LAYANAN</span>

            <h1 class="mt-2 mb-2">
                Cari Layanan
            </h1>

            <p class="text-secondary mb-0">
                Temukan layanan sesuai kebutuhan dan skill yang kamu cari.
            </p>
        </div>

        {{-- Search & Filter --}}
        <div class="dashboard-card mb-4">

            <form action="{{ route('customer.services.index') }}"
                  method="GET">

                <div class="row g-3">

                    {{-- Search --}}
                    <div class="col-lg-3">

                        <label class="form-label">
                            Cari Layanan
                        </label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Contoh: Service Laptop"
                            value="{{ request('search') }}"
                        >

                    </div>

                    {{-- Category --}}
                    <div class="col-lg-3">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select name="category"
                                class="form-select">

                            <option value="">
                                Semua Kategori
                            </option>

                            @foreach ($categories as $category)

                                <option
                                    value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->nama_category }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Skill --}}
                    <div class="col-lg-3">

                        <label class="form-label">
                            Skill
                        </label>

                        <select name="skill"
                                class="form-select">

                            <option value="">
                                Semua Skill
                            </option>

                            @foreach ($skills as $skill)

                                <option
                                    value="{{ $skill->id }}"
                                    {{ request('skill') == $skill->id ? 'selected' : '' }}
                                >
                                    {{ $skill->nama_skill }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Area --}}
                    <div class="col-lg-3">

                        <label class="form-label">
                            Area
                        </label>

                        <input
                            type="text"
                            name="area"
                            class="form-control"
                            placeholder="Contoh: Bandung"
                            value="{{ request('area') }}"
                        >

                    </div>

                    {{-- Button --}}
                    <div class="col-12">

                        <button type="submit"
                                class="btn btn-primary">

                            <i class="bi bi-search me-1"></i>
                            Cari Layanan

                        </button>

                        @if (request()->hasAny([
                            'search',
                            'category',
                            'skill',
                            'area'
                        ]))

                            <a href="{{ route('customer.services.index') }}"
                               class="btn btn-outline-secondary ms-2">

                                Reset Filter

                            </a>

                        @endif

                    </div>

                </div>

            </form>

        </div>

        {{-- Service List --}}
        <div class="mb-3">

            <h5 class="fw-bold mb-0">
                Layanan Tersedia
            </h5>

        </div>

        <div class="row g-4">

            @forelse ($services as $service)

                <div class="col-md-6 col-lg-4">

                    <div class="dashboard-card h-100">

                        {{-- Category & Status --}}
                        <div class="d-flex justify-content-between
                                    align-items-start mb-3">

                            <span class="section-label">
                                {{ $service->category->nama_category }}
                            </span>

                            <span class="badge bg-success">
                                Aktif
                            </span>

                        </div>

                        {{-- Service Name --}}
                        <h5 class="fw-bold">
                            {{ $service->nama_service }}
                        </h5>

                        {{-- Description --}}
                        <p class="text-secondary mb-2">

                            {{ $service->deskripsi
                                ? \Illuminate\Support\Str::limit($service->deskripsi, 100)
                                : 'Tidak ada deskripsi.' }}

                        </p>

                        {{-- Price --}}
                        <div class="mb-3">

                            <strong>
                                Rp {{ number_format($service->harga, 0, ',', '.') }}
                            </strong>

                        </div>

                        {{-- Provider --}}
                        <div class="mb-3">

                            <small class="text-secondary d-block mb-1">
                                Provider
                            </small>

                            <strong>
                                {{ $service->provider->nama }}
                            </strong>

                            @if ($service->provider->providerProfile?->area_layanan)

                                <small class="text-secondary d-block">

                                    <i class="bi bi-geo-alt me-1"></i>

                                    {{ $service->provider->providerProfile->area_layanan }}

                                </small>

                            @endif

                        </div>

                        {{-- Skills --}}
                        @if ($service->skills->count())

                            <div class="d-flex flex-wrap gap-2 mb-4">

                                @foreach ($service->skills as $skill)

                                    <span class="user-role user-role-provider">
                                        {{ $skill->nama_skill }}
                                    </span>

                                @endforeach

                            </div>

                        @endif

                        {{-- Detail --}}
                        <a href="{{ route('customer.services.show', $service) }}"
                           class="btn btn-primary w-100">

                            Lihat Detail

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="dashboard-card text-center py-5">

                        <i class="bi bi-search fs-1 text-secondary"></i>

                        <h5 class="fw-bold mt-3">
                            Layanan tidak ditemukan
                        </h5>

                        <p class="text-secondary mb-0">
                            Coba gunakan kata kunci atau filter yang berbeda.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection