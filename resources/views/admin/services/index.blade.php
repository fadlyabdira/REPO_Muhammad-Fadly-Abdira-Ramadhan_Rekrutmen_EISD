@extends('layouts.app')

@section('title', 'Kelola Layanan - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="section-label">ADMIN</span>

                <h1 class="mt-2 mb-1">
                    Kelola Layanan
                </h1>

                <p class="text-secondary mb-0">
                    Atur layanan yang tersedia di LocalSkill.
                </p>
            </div>

            <a href="{{ route('admin.services.create') }}"
               class="btn localskill-btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Layanan
            </a>
        </div>

        <div class="auth-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th>Nama Layanan</th>
                            <th>Provider</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($services as $service)
                            <tr>
                                <td class="px-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $service->nama_service }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $service->provider->nama }}
                                </td>

                                <td>
                                    {{ $service->category->nama_category }}
                                </td>

                                <td>
                                    Rp {{ number_format($service->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($service->status === 'active')
                                        <span class="user-role user-role-provider">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="user-role user-role-admin">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end px-4">
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.services.destroy', $service) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Yakin ingin menghapus layanan ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-5 text-secondary">
                                    Belum ada layanan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

@endsection