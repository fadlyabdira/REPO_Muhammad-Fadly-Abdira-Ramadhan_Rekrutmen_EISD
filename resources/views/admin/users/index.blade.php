@extends('layouts.app')

@section('title', 'Kelola Pengguna - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="section-label">ADMIN</span>

                <h1 class="mt-2 mb-1">
                    Kelola Pengguna
                </h1>

                <p class="text-secondary mb-0">
                    Lihat dan kelola pengguna yang terdaftar di LocalSkill.
                </p>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="auth-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Role</th>
                            <th class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>{{ $user->nama }}</strong>
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td class="text-secondary">
                                    {{ $user->no_telepon ?: '-' }}
                                </td>

                                <td>
                                    @if ($user->role === 'admin')
                                        <span class="user-role user-role-admin">
                                            Admin
                                        </span>
                                    @elseif ($user->role === 'provider')
                                        <span class="user-role user-role-provider">
                                            Provider
                                        </span>
                                    @else
                                        <span class="user-role user-role-customer">
                                            Customer
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end px-4">
                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-secondary small">
                                            Akun Anda
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-secondary">
                                    Belum ada pengguna.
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