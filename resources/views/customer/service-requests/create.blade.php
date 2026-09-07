@extends('layouts.app')

@section('title', 'Ajukan Service Request - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        {{-- Back --}}
        <div class="mb-4">
            <a href="{{ route('customer.services.show', $service) }}"
               class="text-decoration-none">

                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Detail Layanan

            </a>
        </div>

        <div class="mb-5">
            <span class="section-label">SERVICE REQUEST</span>

            <h1 class="mt-2 mb-2">
                Ajukan Service Request
            </h1>

            <p class="text-secondary mb-0">
                Isi informasi kebutuhan layanan yang ingin kamu ajukan.
            </p>
        </div>

        <div class="row g-4">

            {{-- Form --}}
            <div class="col-lg-8">

                <div class="dashboard-card">

                    <form
                        action="{{ route('customer.service-requests.store', $service) }}"
                        method="POST"
                    >

                        @csrf

                        {{-- Deskripsi Kebutuhan --}}
                        <div class="mb-4">

                            <label for="deskripsi_kebutuhan"
                                   class="form-label">

                                Deskripsi Kebutuhan
                                <span class="text-danger">*</span>

                            </label>

                            <textarea
                                id="deskripsi_kebutuhan"
                                name="deskripsi_kebutuhan"
                                class="form-control @error('deskripsi_kebutuhan') is-invalid @enderror"
                                rows="5"
                                placeholder="Jelaskan masalah atau kebutuhan layanan kamu..."
                                required
                            >{{ old('deskripsi_kebutuhan') }}</textarea>

                            @error('deskripsi_kebutuhan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Metode Pelayanan --}}
                        <div class="mb-4">

                            <label class="form-label">
                                Metode Pelayanan
                                <span class="text-danger">*</span>
                            </label>

                            <div class="row g-3">

                                {{-- Provider datang --}}
                                <div class="col-md-6">

                                    <label class="border rounded p-3 w-100 h-100"
                                           for="on_site"
                                           style="cursor: pointer;">

                                        <div class="form-check">

                                            <input
                                                class="form-check-input service-method"
                                                type="radio"
                                                name="metode_pelayanan"
                                                id="on_site"
                                                value="on_site"
                                                {{ old('metode_pelayanan') === 'on_site' ? 'checked' : '' }}
                                                required
                                            >

                                            <span class="form-check-label fw-semibold">
                                                Provider datang ke Customer
                                            </span>

                                        </div>

                                        <small class="text-secondary d-block mt-2">
                                            Provider datang ke lokasi yang kamu tentukan.
                                        </small>

                                    </label>

                                </div>


                                {{-- Customer datang --}}
                                <div class="col-md-6">

                                    <label class="border rounded p-3 w-100 h-100"
                                           for="at_provider"
                                           style="cursor: pointer;">

                                        <div class="form-check">

                                            <input
                                                class="form-check-input service-method"
                                                type="radio"
                                                name="metode_pelayanan"
                                                id="at_provider"
                                                value="at_provider"
                                                {{ old('metode_pelayanan') === 'at_provider' ? 'checked' : '' }}
                                            >

                                            <span class="form-check-label fw-semibold">
                                                Customer datang ke Provider
                                            </span>

                                        </div>

                                        <small class="text-secondary d-block mt-2">
                                            Kamu datang ke lokasi Provider.
                                        </small>

                                    </label>

                                </div>

                            </div>

                            @error('metode_pelayanan')
                                <div class="text-danger small mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Lokasi Pelayanan --}}
                        <div class="mb-4" id="locationField">

                            {{-- Provider datang ke Customer --}}
                            <div id="customerLocationField">

                                <label for="lokasi_pelayanan" class="form-label">

                                    Lokasi Pelayanan
                                    <span class="text-danger">*</span>

                                </label>

                                <textarea
                                    id="lokasi_pelayanan"
                                    name="lokasi_pelayanan"
                                    class="form-control @error('lokasi_pelayanan') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap lokasi pelayanan..."
                                >{{ old('lokasi_pelayanan') }}</textarea>

                                <div class="form-text">
                                    Masukkan lokasi tempat Provider akan datang.
                                </div>

                                @error('lokasi_pelayanan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Customer datang ke Provider --}}
                            <div id="providerLocationField" style="display: none;">

                                <label class="form-label">
                                    Lokasi Provider
                                </label>

                                <div class="border rounded p-3 bg-light">

                                    <div class="d-flex align-items-start gap-2">

                                        <i class="bi bi-geo-alt fs-5"></i>

                                        <div>

                                            <strong>
                                                {{ $service->provider->nama }}
                                            </strong>

                                            <p class="text-secondary mb-0">

                                                {{ $service->provider->providerProfile?->area_layanan
                                                    ?? 'Lokasi Provider belum tersedia.' }}

                                            </p>

                                        </div>

                                    </div>

                                </div>

                                <div class="form-text">
                                    Customer datang ke lokasi Provider.
                                </div>

                            </div>

                        </div>


                        {{-- Tanggal --}}
                        <div class="row g-3 mb-4">

                            <div class="col-md-6">

                                <label for="tanggal_pelayanan"
                                       class="form-label">

                                    Tanggal Pelayanan
                                    <span class="text-danger">*</span>

                                </label>

                                <input
                                    type="date"
                                    id="tanggal_pelayanan"
                                    name="tanggal_pelayanan"
                                    class="form-control @error('tanggal_pelayanan') is-invalid @enderror"
                                    value="{{ old('tanggal_pelayanan') }}"
                                    required
                                >

                                @error('tanggal_pelayanan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Waktu --}}
                            <div class="col-md-6">

                                <label for="waktu_pelayanan"
                                       class="form-label">

                                    Waktu Pelayanan
                                    <span class="text-danger">*</span>

                                </label>

                                <input
                                    type="time"
                                    id="waktu_pelayanan"
                                    name="waktu_pelayanan"
                                    class="form-control @error('waktu_pelayanan') is-invalid @enderror"
                                    value="{{ old('waktu_pelayanan') }}"
                                    required
                                >

                                @error('waktu_pelayanan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- Button --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('customer.services.show', $service) }}"
                               class="btn btn-outline-secondary">

                                Batal

                            </a>

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-send me-1"></i>
                                Ajukan Service Request

                            </button>

                        </div>

                    </form>

                </div>

            </div>


            {{-- Service Summary --}}
            <div class="col-lg-4">

                <div class="dashboard-card">

                    <h5 class="fw-bold mb-4">
                        Layanan yang Dipilih
                    </h5>

                    <div class="mb-3">

                        <small class="text-secondary d-block mb-1">
                            Layanan
                        </small>

                        <strong>
                            {{ $service->nama_service }}
                        </strong>

                    </div>

                    <div class="mb-3">

                        <small class="text-secondary d-block mb-1">
                            Provider
                        </small>

                        <strong>
                            {{ $service->provider->nama }}
                        </strong>

                    </div>

                    <div class="mb-3">

                        <small class="text-secondary d-block mb-1">
                            Kategori
                        </small>

                        <strong>
                            {{ $service->category->nama_category }}
                        </strong>

                    </div>

                    <div class="mb-4">

                        <small class="text-secondary d-block mb-1">
                            Harga
                        </small>

                        <strong class="fs-5">
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </strong>

                    </div>

                    @if ($service->skills->count())

                        <div>

                            <small class="text-secondary d-block mb-2">
                                Skill
                            </small>

                            <div class="d-flex flex-wrap gap-2">

                                @foreach ($service->skills as $skill)

                                    <span class="user-role user-role-provider">
                                        {{ $skill->nama_skill }}
                                    </span>

                                @endforeach

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</section>

@endsection


@push('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const onSite = document.getElementById('on_site');
        const atProvider = document.getElementById('at_provider');

        const customerLocationField =
            document.getElementById('customerLocationField');

        const providerLocationField =
            document.getElementById('providerLocationField');

        const locationInput =
            document.getElementById('lokasi_pelayanan');

        function updateLocationField() {

            if (onSite.checked) {

                customerLocationField.style.display = 'block';
                providerLocationField.style.display = 'none';

                locationInput.required = true;

            } else if (atProvider.checked) {

                customerLocationField.style.display = 'none';
                providerLocationField.style.display = 'block';

                locationInput.required = false;
                locationInput.value = '';

            } else {

                customerLocationField.style.display = 'block';
                providerLocationField.style.display = 'none';

                locationInput.required = false;

            }
        }

        onSite.addEventListener('change', updateLocationField);
        atProvider.addEventListener('change', updateLocationField);

        updateLocationField();
    });
</script>

@endpush