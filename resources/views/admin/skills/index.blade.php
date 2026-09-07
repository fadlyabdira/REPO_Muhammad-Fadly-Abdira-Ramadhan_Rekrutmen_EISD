@extends('layouts.app')

@section('title', 'Kelola Skill - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="section-label">ADMIN</span>

                <h1 class="mt-2 mb-1">
                    Kelola Skill
                </h1>

                <p class="text-secondary mb-0">
                    Atur skill yang tersedia di LocalSkill.
                </p>
            </div>

            <a href="{{ route('admin.skills.create') }}" class="btn localskill-btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Skill
            </a>
        </div>

        <div class="auth-card p-0 overflow-hidden">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">no</th>
                            <th>Nama Skill</th>
                            <th>Deskripsi</th>
                            <th class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($skills as $skill)
                            <tr>
                                <td class="px-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>{{ $skill->nama_skill }}</strong>
                                </td>

                                <td class="text-secondary">
                                    {{ $skill->deskripsi ?: '-' }}
                                </td>

                                <td class="text-end px-4">
                                    <a href="{{ route('admin.skills.edit', $skill) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.skills.destroy', $skill) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Yakin ingin menghapus skill ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-secondary">
                                    Belum ada skill.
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