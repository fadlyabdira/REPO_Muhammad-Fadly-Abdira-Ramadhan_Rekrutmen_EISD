@extends('layouts.app')

@section('title', 'Layanan Saya - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="section-label">PROVIDER</span>

                <h1 class="mt-2 mb-1">
                    Layanan Saya
                </h1>

                <p class="text-secondary mb-0">
                    Kelola layanan yang kamu tawarkan kepada Customer.
                </p>
            </div>

            <a href="{{ route('provider.services.create') }}"
               class="btn localskill-btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Layanan
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">

            @forelse ($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="auth-card h-100">

                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <h5 class="mb-0">
                                {{ $service->nama_service }}
                            </h5>

                            @if ($service->status === 'active')
                                <span class="user-role user-role-provider">
                                    Aktif
                                </span>
                            @else
                                <span class="user-role user-role-admin">
                                    Tidak Aktif
                                </span>
                            @endif
                        </div>

                        <p class="text-secondary small mb-2">
                            {{ $service->category->nama_category }}
                        </p>

                        <p class="mb-3">
                            {{ $service->deskripsi ?: 'Tidak ada deskripsi.' }}
                        </p>

                        <h6 class="mb-3">
                            Rp {{ number_format($service->harga, 0, ',', '.') }}
                        </h6>

                        <div class="mb-4">
                            <small class="text-secondary d-block mb-2">
                                Skill terkait
                            </small>

                            <div class="d-flex flex-wrap gap-2">
                                @forelse ($service->skills as $skill)
                                    <span class="user-role user-role-provider">
                                        {{ $skill->nama_skill }}
                                    </span>
                                @empty
                                    <span class="text-secondary small">
                                        Belum ada skill.
                                    </span>
                                @endforelse
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('provider.services.edit', $service) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil me-1"></i>
                                Edit
                            </a>

                            <form action="{{ route('provider.services.destroy', $service) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Yakin ingin menghapus layanan ini?')">
                                    <i class="bi bi-trash me-1"></i>
                                    Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="auth-card text-center py-5">
                        <p class="text-secondary mb-3">
                            Kamu belum memiliki layanan.
                        </p>

                        <a href="{{ route('provider.services.create') }}"
                           class="btn localskill-btn-primary">
                            Tambah Layanan
                        </a>
                    </div>
                </div>
            @endforelse

        </div>

    </div>
</section>

@endsection