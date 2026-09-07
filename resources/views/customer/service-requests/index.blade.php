@extends('layouts.app')

@section('title', 'Request Saya - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-5">

            <span class="section-label">
                SERVICE REQUEST
            </span>

            <h1 class="mt-2 mb-2">
                Request Saya
            </h1>

            <p class="text-secondary mb-0">
                Lihat dan kelola permintaan layanan yang kamu ajukan.
            </p>

        </div>


        {{-- Service Requests --}}
        <div class="row g-4">

            @forelse ($serviceRequests as $serviceRequest)

                <div class="col-md-6 col-lg-4">

                    <div class="dashboard-card h-100">

                        {{-- Header --}}
                        <div class="d-flex justify-content-between
                                    align-items-start mb-3">

                            <span class="section-label">

                                {{ $serviceRequest->service->category->nama_category }}

                            </span>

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


                        {{-- Service --}}
                        <h5 class="fw-bold mb-2">

                            {{ $serviceRequest->service->nama_service }}

                        </h5>


                        {{-- Provider --}}
                        <div class="mb-3">

                            <small class="text-secondary d-block">
                                Provider
                            </small>

                            <strong>
                                {{ $serviceRequest->service->provider->nama }}
                            </strong>

                        </div>


                        {{-- Method --}}
                        <div class="mb-3">

                            <small class="text-secondary d-block">
                                Metode Pelayanan
                            </small>

                            <strong>

                                {{ $serviceRequest->metode_pelayanan === 'on_site'
                                    ? 'Provider datang ke Customer'
                                    : 'Customer datang ke Provider' }}

                            </strong>

                        </div>


                        {{-- Schedule --}}
                        <div class="mb-3">

                            <small class="text-secondary d-block">
                                Jadwal Pelayanan
                            </small>

                            <strong>

                                {{ $serviceRequest->tanggal_pelayanan->format('d M Y') }}

                                ·

                                {{ $serviceRequest->waktu_pelayanan->format('H:i') }}

                            </strong>

                        </div>


                        {{-- Location --}}
                        @if ($serviceRequest->metode_pelayanan === 'on_site')

                            <div class="mb-4">

                                <small class="text-secondary d-block">
                                    Lokasi
                                </small>

                                <span>
                                    {{ $serviceRequest->lokasi_pelayanan }}
                                </span>

                            </div>

                        @else

                            <div class="mb-4">

                                <small class="text-secondary d-block">
                                    Lokasi Provider
                                </small>

                                <span>

                                    {{ $serviceRequest->service->provider
                                        ->providerProfile?->area_layanan
                                        ?? 'Lokasi belum tersedia.' }}

                                </span>

                            </div>

                        @endif


                        {{-- Action --}}
                        <a href="{{ route(
                            'customer.service-requests.show',
                            $serviceRequest
                        ) }}"
                           class="btn btn-primary w-100">

                            Lihat Detail

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="dashboard-card text-center py-5">

                        <i class="bi bi-file-earmark-text fs-1 text-secondary"></i>

                        <h5 class="fw-bold mt-3">
                            Belum Ada Service Request
                        </h5>

                        <p class="text-secondary mb-4">
                            Kamu belum mengajukan permintaan layanan.
                        </p>

                        <a href="{{ route('customer.services.index') }}"
                           class="btn btn-primary">

                            <i class="bi bi-search me-1"></i>
                            Cari Layanan

                        </a>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection