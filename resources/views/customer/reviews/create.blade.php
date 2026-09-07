@extends('layouts.app')

@section('title', 'Berikan Review - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-4">

            <a href="{{ route(
                'customer.service-requests.show',
                $serviceRequest
            ) }}"
               class="text-decoration-none">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Detail Request

            </a>

        </div>

        <div class="mb-5">

            <span class="section-label">
                REVIEW
            </span>

            <h1 class="mt-2 mb-2">
                Berikan Review
            </h1>

            <p class="text-secondary mb-0">
                Bagikan pengalaman kamu setelah menggunakan layanan.
            </p>

        </div>

        <div class="row g-4">

            {{-- Form Review --}}
            <div class="col-lg-8">

                <div class="dashboard-card">

                    <form
                        action="{{ route(
                            'customer.reviews.store',
                            $serviceRequest
                        ) }}"
                        method="POST"
                    >

                        @csrf

                        {{-- Rating --}}
                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Rating
                                <span class="text-danger">*</span>
                            </label>

                            <div class="d-flex gap-2">

                                @for ($i = 1; $i <= 5; $i++)

                                    <label
                                        class="rating-option"
                                        for="rating-{{ $i }}"
                                    >

                                        <input
                                            type="radio"
                                            name="rating"
                                            id="rating-{{ $i }}"
                                            value="{{ $i }}"
                                            {{ old('rating') == $i ? 'checked' : '' }}
                                        >

                                        <span class="rating-star">
                                            ★
                                        </span>

                                        <span class="rating-number">
                                            {{ $i }}
                                        </span>

                                    </label>

                                @endfor

                            </div>

                            @error('rating')

                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Komentar --}}
                        <div class="mb-4">

                            <label
                                for="komentar"
                                class="form-label fw-semibold"
                            >
                                Komentar
                            </label>

                            <textarea
                                id="komentar"
                                name="komentar"
                                rows="5"
                                class="form-control @error('komentar') is-invalid @enderror"
                                placeholder="Ceritakan pengalaman kamu menggunakan layanan ini..."
                            >{{ old('komentar') }}</textarea>

                            @error('komentar')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>


                        {{-- Button --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a
                                href="{{ route(
                                    'customer.service-requests.show',
                                    $serviceRequest
                                ) }}"
                                class="btn btn-outline-secondary"
                            >
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                <i class="bi bi-star me-1"></i>
                                Kirim Review
                            </button>

                        </div>

                    </form>

                </div>

            </div>


            {{-- Service Information --}}
            <div class="col-lg-4">

                <div class="dashboard-card">

                    <h5 class="fw-bold mb-4">
                        Layanan
                    </h5>

                    <div class="mb-3">

                        <small class="text-secondary d-block">
                            Nama Layanan
                        </small>

                        <strong>
                            {{ $serviceRequest->service->nama_service }}
                        </strong>

                    </div>

                    <div class="mb-3">

                        <small class="text-secondary d-block">
                            Provider
                        </small>

                        <strong>
                            {{ $serviceRequest->service->provider->nama }}
                        </strong>

                    </div>

                    <div>

                        <small class="text-secondary d-block">
                            Status
                        </small>

                        <span class="badge bg-success">
                            Selesai
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection