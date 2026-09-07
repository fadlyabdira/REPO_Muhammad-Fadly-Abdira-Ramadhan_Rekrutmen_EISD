@extends('layouts.app')

@section('title', 'Verifikasi Provider - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="mb-4">
            <span class="section-label">ADMIN</span>

            <h1 class="mt-2 mb-1">
                Verifikasi Provider
            </h1>

            <p class="text-secondary mb-0">
                Periksa profil, skill, layanan, dan bukti provider sebelum melakukan verifikasi.
            </p>
        </div>

        <div class="row g-4">

            @forelse ($providers as $provider)

                <div class="col-12">
                    <div class="auth-card">

                        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">

                            <div>
                                <h5 class="mb-1">
                                    {{ $provider->nama }}
                                </h5>

                                <p class="text-secondary mb-1">
                                    {{ $provider->email }}
                                </p>

                                <p class="text-secondary mb-0">
                                    {{ $provider->providerProfile?->area_layanan ?: 'Area layanan belum diisi.' }}
                                </p>
                            </div>

                            <div>
                                @if ($provider->providerProfile?->status_verifikasi === 'verified')
                                    <span class="user-role user-role-provider">
                                        Terverifikasi
                                    </span>
                                @elseif ($provider->providerProfile?->status_verifikasi === 'rejected')
                                    <span class="user-role user-role-admin">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="user-role user-role-customer">
                                        Pending
                                    </span>
                                @endif
                            </div>

                        </div>

                        <hr>

                        <div class="row g-4">

                            <div class="col-md-6">

                                <h6>Profil Provider</h6>

                                <p class="mb-2">
                                    <strong>Bio:</strong><br>
                                    {{ $provider->providerProfile?->bio ?: '-' }}
                                </p>

                                <p class="mb-2">
                                    <strong>Pengalaman:</strong><br>
                                    {{ $provider->providerProfile?->pengalaman ?: '-' }}
                                </p>

                                <p class="mb-0">
                                    <strong>Area Layanan:</strong><br>
                                    {{ $provider->providerProfile?->area_layanan ?: '-' }}
                                </p>

                            </div>

                            <div class="col-md-6">

                                <h6>Skill</h6>

                                @if ($provider->skills->count())
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($provider->skills as $skill)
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

                                <h6 class="mt-4">
                                    Bukti Pendukung
                                </h6>

                                @if ($provider->providerProfile?->bukti)
                                    <a href="{{ asset('storage/' . $provider->providerProfile->bukti) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-file-earmark-text me-1"></i>
                                        Lihat Bukti
                                    </a>
                                @else
                                    <p class="text-secondary mb-0">
                                        Provider belum mengunggah bukti.
                                    </p>
                                @endif

                            </div>

                        </div>

                        <hr>

                        <div>
                            <h6>Layanan yang Ditawarkan</h6>

                            @if ($provider->services->count())
                                <div class="table-responsive">
                                    <table class="table mb-0 align-middle">
                                        <thead>
                                            <tr>
                                                <th>Nama Layanan</th>
                                                <th>Harga</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($provider->services as $service)
                                                <tr>
                                                    <td>
                                                        {{ $service->nama_service }}
                                                    </td>

                                                    <td>
                                                        Rp {{ number_format($service->harga, 0, ',', '.') }}
                                                    </td>

                                                    <td>
                                                        {{ $service->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-secondary mb-0">
                                    Belum ada layanan.
                                </p>
                            @endif
                        </div>

                        @if ($provider->providerProfile?->status_verifikasi !== 'verified')
                            <hr>

                            <div class="d-flex gap-2 justify-content-end">

                                <form action="{{ route('admin.providers.verify', $provider) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn localskill-btn-primary">
                                        <i class="bi bi-check-lg me-1"></i>
                                        Verifikasi
                                    </button>
                                </form>

                                @if ($provider->providerProfile?->status_verifikasi !== 'rejected')
                                    <form action="{{ route('admin.providers.reject', $provider) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-outline-danger"
                                                onclick="return confirm('Yakin ingin menolak provider ini?')">
                                            <i class="bi bi-x-lg me-1"></i>
                                            Tolak
                                        </button>
                                    </form>
                                @endif

                            </div>
                        @endif

                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="auth-card text-center py-5">
                        <p class="text-secondary mb-0">
                            Belum ada provider yang terdaftar.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>
</section>

@endsection