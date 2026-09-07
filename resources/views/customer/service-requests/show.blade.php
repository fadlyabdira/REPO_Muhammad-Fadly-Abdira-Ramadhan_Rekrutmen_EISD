@extends('layouts.app')

@section('title', 'Detail Service Request - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-4">
            <a href="{{ route('customer.service-requests.index') }}"
               class="text-decoration-none">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Request Saya

            </a>
        </div>

        <div class="mb-5">

            <span class="section-label">
                SERVICE REQUEST
            </span>

            <h1 class="mt-2 mb-2">
                Detail Service Request
            </h1>

            <p class="text-secondary mb-0">
                Lihat informasi dan perkembangan request layanan kamu.
            </p>

        </div>

        <div class="row g-4">

            {{-- Informasi Request --}}
            <div class="col-lg-8">

                <div class="dashboard-card mb-4">

                    <div class="d-flex justify-content-between
                                align-items-start mb-4">

                        <div>

                            <small class="text-secondary d-block mb-1">
                                Layanan
                            </small>

                            <h3 class="fw-bold mb-0">
                                {{ $serviceRequest->service->nama_service }}
                            </h3>

                        </div>

                        @switch($serviceRequest->status)

                            @case('pending')
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                                @break

                            @case('accepted')
                                <span class="badge bg-primary">
                                    Diterima
                                </span>
                                @break

                            @case('rejected')
                                <span class="badge bg-danger">
                                    Ditolak
                                </span>
                                @break

                            @case('in_progress')
                                <span class="badge bg-info text-dark">
                                    Sedang Dikerjakan
                                </span>
                                @break

                            @case('completed')
                                <span class="badge bg-success">
                                    Menunggu Konfirmasi
                                </span>
                                @break

                            @case('confirmed')
                                <span class="badge bg-success">
                                    Selesai
                                </span>
                                @break

                            @case('cancelled')
                                <span class="badge bg-secondary">
                                    Dibatalkan
                                </span>
                                @break

                        @endswitch

                    </div>


                    {{-- Status --}}
                    <div class="mb-4">

                        <h5 class="fw-bold mb-3">
                            Status Request
                        </h5>

                        <div class="border rounded p-3">

                            <div class="d-flex align-items-center gap-3">

                                <div class="dashboard-icon mb-0">
                                    <i class="bi bi-clock-history"></i>
                                </div>

                                <div>

                                    <strong>

                                        @switch($serviceRequest->status)

                                            @case('pending')
                                                Menunggu Provider
                                                @break

                                            @case('accepted')
                                                Request diterima Provider
                                                @break

                                            @case('rejected')
                                                Request ditolak Provider
                                                @break

                                            @case('in_progress')
                                                Layanan sedang dikerjakan
                                                @break

                                            @case('completed')
                                                Layanan selesai, menunggu konfirmasi
                                                @break

                                            @case('confirmed')
                                                Layanan telah dikonfirmasi selesai
                                                @break

                                            @case('cancelled')
                                                Request dibatalkan
                                                @break

                                        @endswitch

                                    </strong>

                                    <small class="text-secondary d-block mt-1">

                                        @switch($serviceRequest->status)

                                            @case('pending')
                                                Provider belum memberikan keputusan.
                                                @break

                                            @case('accepted')
                                                Provider telah menerima permintaan layanan.
                                                @break

                                            @case('rejected')
                                                Provider tidak dapat menerima permintaan layanan.
                                                @break

                                            @case('in_progress')
                                                Provider sedang mengerjakan layanan.
                                                @break

                                            @case('completed')
                                                Silakan konfirmasi setelah layanan selesai.
                                                @break

                                            @case('confirmed')
                                                Service Request telah selesai.
                                                @break

                                            @case('cancelled')
                                                Service Request ini telah dibatalkan.
                                                @break

                                        @endswitch

                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Detail Kebutuhan --}}
                    <div class="mb-4">

                        <h5 class="fw-bold mb-3">
                            Kebutuhan Layanan
                        </h5>

                        <div class="border rounded p-3">

                            <p class="mb-0">
                                {{ $serviceRequest->deskripsi_kebutuhan }}
                            </p>

                        </div>

                    </div>


                    {{-- Metode Pelayanan --}}
                    <div class="mb-4">

                        <h5 class="fw-bold mb-3">
                            Metode Pelayanan
                        </h5>

                        <div class="border rounded p-3">

                            @if ($serviceRequest->metode_pelayanan === 'on_site')

                                <div class="d-flex gap-3">

                                    <i class="bi bi-house-door fs-4"></i>

                                    <div>

                                        <strong>
                                            Provider datang ke Customer
                                        </strong>

                                        <small class="text-secondary d-block mt-1">
                                            Provider akan datang ke lokasi yang ditentukan.
                                        </small>

                                    </div>

                                </div>

                            @else

                                <div class="d-flex gap-3">

                                    <i class="bi bi-geo-alt fs-4"></i>

                                    <div>

                                        <strong>
                                            Customer datang ke Provider
                                        </strong>

                                        <small class="text-secondary d-block mt-1">
                                            Customer datang ke lokasi Provider.
                                        </small>

                                    </div>

                                </div>

                            @endif

                        </div>

                    </div>


                    {{-- Lokasi --}}
                    <div class="mb-4">

                        <h5 class="fw-bold mb-3">
                            Lokasi Pelayanan
                        </h5>

                        <div class="border rounded p-3">

                            <div class="d-flex gap-3">

                                <i class="bi bi-geo-alt fs-4"></i>

                                <div>

                                    @if ($serviceRequest->metode_pelayanan === 'on_site')

                                        <strong>
                                            Lokasi Customer
                                        </strong>

                                        <p class="text-secondary mb-0 mt-1">
                                            {{ $serviceRequest->lokasi_pelayanan }}
                                        </p>

                                    @else

                                        <strong>
                                            Lokasi Provider
                                        </strong>

                                        <p class="text-secondary mb-0 mt-1">
                                            {{ $serviceRequest->service
                                                ->provider
                                                ->providerProfile
                                                ?->area_layanan
                                                ?? 'Lokasi Provider belum tersedia.' }}
                                        </p>

                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Jadwal --}}
                    <div>

                        <h5 class="fw-bold mb-3">
                            Jadwal Pelayanan
                        </h5>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <div class="border rounded p-3">

                                    <small class="text-secondary d-block mb-1">
                                        Tanggal
                                    </small>

                                    <strong>
                                        {{ $serviceRequest->tanggal_pelayanan->format('d M Y') }}
                                    </strong>

                                </div>

                            </div>

                            <div class="col-md-6">

                                <div class="border rounded p-3">

                                    <small class="text-secondary d-block mb-1">
                                        Waktu
                                    </small>

                                    <strong>
                                        {{ $serviceRequest->waktu_pelayanan->format('H:i') }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Sidebar --}}
            <div class="col-lg-4">

                {{-- Provider --}}
                <div class="dashboard-card mb-4">

                    <h5 class="fw-bold mb-4">
                        Provider
                    </h5>

                    <div class="mb-3">

                        <small class="text-secondary d-block">
                            Nama
                        </small>

                        <strong>
                            {{ $serviceRequest->service->provider->nama }}
                        </strong>

                    </div>

                    @if ($serviceRequest->service->provider->providerProfile?->area_layanan)

                        <div class="mb-3">

                            <small class="text-secondary d-block">
                                Area Layanan
                            </small>

                            <strong>
                                <i class="bi bi-geo-alt me-1"></i>
                                {{ $serviceRequest->service
                                    ->provider
                                    ->providerProfile
                                    ->area_layanan }}
                            </strong>

                        </div>

                    @endif

                    <div>

                        <small class="text-secondary d-block">
                            Layanan
                        </small>

                        <strong>
                            {{ $serviceRequest->service->nama_service }}
                        </strong>

                    </div>

                </div>


                {{-- Harga --}}
                <div class="dashboard-card mb-4">

                    <h5 class="fw-bold mb-4">
                        Ringkasan Layanan
                    </h5>

                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-secondary">
                            Kategori
                        </span>

                        <strong>
                            {{ $serviceRequest->service->category->nama_category }}
                        </strong>

                    </div>

                    <div class="d-flex justify-content-between">

                        <span class="text-secondary">
                            Harga
                        </span>

                        <strong>
                            Rp {{ number_format(
                                $serviceRequest->service->harga,
                                0,
                                ',',
                                '.'
                            ) }}
                        </strong>

                    </div>

                </div>


                {{-- Action --}}
                @if ($serviceRequest->status === 'pending')

                    <div class="dashboard-card">

                        <h5 class="fw-bold mb-2">
                            Batalkan Request
                        </h5>

                        <p class="text-secondary small">
                            Kamu masih dapat membatalkan request selama
                            Provider belum memprosesnya.
                        </p>

                        <form
                            action="{{ route(
                                'customer.service-requests.cancel',
                                $serviceRequest
                            ) }}"
                            method="POST"
                        >

                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn btn-outline-danger w-100"
                                onclick="return confirm('Yakin ingin membatalkan Service Request ini?')"
                            >
                                <i class="bi bi-x-circle me-1"></i>
                                Batalkan Request
                            </button>

                        </form>

                    </div>

                    @elseif ($serviceRequest->status === 'completed')

                        <div class="dashboard-card">

                            <h5 class="fw-bold mb-2">
                                Layanan Selesai
                            </h5>

                            <p class="text-secondary small mb-3">
                                Provider telah menyelesaikan layanan.
                                Silakan lakukan konfirmasi setelah memastikan
                                layanan sudah selesai.
                            </p>

                            <form
                                action="{{ route(
                                    'customer.service-requests.confirm',
                                    $serviceRequest
                                ) }}"
                                method="POST"
                            >

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="btn btn-primary w-100"
                                    onclick="return confirm('Apakah kamu yakin layanan sudah selesai?')"
                                >
                                    <i class="bi bi-check-circle me-1"></i>
                                    Konfirmasi Penyelesaian
                                </button>

                            </form>

                        </div>


                    @elseif ($serviceRequest->status === 'confirmed')

                        <div class="dashboard-card">

                            <h5 class="fw-bold mb-2">
                                Layanan Telah Selesai
                            </h5>

                            <p class="text-secondary small mb-3">
                                Service Request ini telah dikonfirmasi selesai.
                                Terima kasih telah menggunakan LocalSkill.
                            </p>

                            @if (!$serviceRequest->review)

                                <a
                                    href="{{ route(
                                        'customer.reviews.create',
                                        $serviceRequest
                                    ) }}"
                                    class="btn btn-primary w-100"
                                >
                                    <i class="bi bi-star me-1"></i>
                                    Berikan Review
                                </a>

                            @else

                                <div class="border rounded p-3">

                                    <small class="text-secondary d-block mb-1">
                                        Review Kamu
                                    </small>

                                    <div class="mb-2">
                                        @for ($i = 1; $i <= 5; $i++)

                                            @if ($i <= $serviceRequest->review->rating)
                                                ⭐
                                            @else
                                                ☆
                                            @endif

                                        @endfor
                                    </div>

                                    @if ($serviceRequest->review->komentar)

                                        <p class="mb-0 text-secondary">
                                            "{{ $serviceRequest->review->komentar }}"
                                        </p>

                                    @endif

                                </div>

                            @endif

                        </div>

                    @endif

            </div>

        </div>

    </div>

</section>

@endsection