@extends('layouts.app')

@section('title', 'Service Request')

@section('content')

<div class="container py-5">

    <div class="mb-4">
        <h1 class="fw-bold mb-1">Service Request</h1>
        <p class="text-secondary mb-0">
            Kelola permintaan layanan dari Customer.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @forelse ($serviceRequests as $request)

        <div class="dashboard-card mb-3">

            <div class="d-flex justify-content-between align-items-start mb-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        {{ $request->service->nama_service }}
                    </h5>

                    <p class="text-secondary mb-0">
                        Customer: {{ $request->customer->nama }}
                    </p>
                </div>

                <span class="badge bg-secondary">
                    {{ ucfirst(str_replace('_', ' ', $request->status)) }}
                </span>

            </div>

            <div class="mb-3">
                <strong>Deskripsi Kebutuhan</strong>
                <p class="text-secondary mb-0">
                    {{ $request->deskripsi_kebutuhan }}
                </p>
            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Metode Pelayanan
                    </small>

                    <strong>
                        {{ $request->metode_pelayanan === 'on_site'
                            ? 'Provider datang ke Customer'
                            : 'Customer datang ke Provider' }}
                    </strong>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Tanggal
                    </small>

                    <strong>
                        {{ $request->tanggal_pelayanan->format('d M Y') }}
                    </strong>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary d-block">
                        Waktu
                    </small>

                    <strong>
                        {{ $request->waktu_pelayanan->format('H:i') }}
                    </strong>
                </div>

            </div>

            @if ($request->lokasi_pelayanan)
                <div class="mb-3">
                    <small class="text-secondary d-block">
                        Lokasi Pelayanan
                    </small>

                    <strong>
                        {{ $request->lokasi_pelayanan }}
                    </strong>
                </div>
            @endif

            <div class="d-flex gap-2">

                @if ($request->status === 'pending')

                    <form
                        action="{{ route('provider.service-requests.accept', $request) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-primary">
                            Terima
                        </button>
                    </form>

                    <form
                        action="{{ route('provider.service-requests.reject', $request) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-outline-danger">
                            Tolak
                        </button>
                    </form>

                @elseif ($request->status === 'accepted')

                    <form
                        action="{{ route('provider.service-requests.start', $request) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-primary">
                            Mulai Layanan
                        </button>
                    </form>

                @elseif ($request->status === 'in_progress')

                    <form
                        action="{{ route('provider.service-requests.complete', $request) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-primary">
                            Selesaikan Layanan
                        </button>
                    </form>

                @elseif ($request->status === 'completed')

                    <span class="text-success fw-semibold">
                        Menunggu konfirmasi Customer
                    </span>

                @elseif ($request->status === 'confirmed')

                    <span class="text-success fw-semibold">
                        Layanan selesai dan dikonfirmasi
                    </span>

                @elseif ($request->status === 'rejected')

                    <span class="text-danger fw-semibold">
                        Request ditolak
                    </span>

                @elseif ($request->status === 'cancelled')

                    <span class="text-secondary fw-semibold">
                        Request dibatalkan
                    </span>

                @endif

            </div>

        </div>

    @empty

        <div class="dashboard-card text-center py-5">

            <i class="bi bi-inbox fs-1 text-secondary"></i>

            <h5 class="fw-bold mt-3">
                Belum ada Service Request
            </h5>

            <p class="text-secondary mb-0">
                Permintaan layanan dari Customer akan muncul di sini.
            </p>

        </div>

    @endforelse

</div>

@endsection