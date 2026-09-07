@extends('layouts.app')

@section('title', 'Dashboard Admin - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="mb-5">
            <span class="section-label">ADMIN</span>

            <h1 class="mt-2 mb-1">
                Dashboard Admin
            </h1>

            <p class="text-secondary mb-0">
                Kelola data dan aktivitas LocalSkill dari satu tempat.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.categories.index') }}" class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="bi bi-grid"></i>
                    </div>

                    <h5>Kelola Kategori</h5>

                    <p>
                        Tambah, ubah, dan hapus kategori layanan.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.skills.index') }}" class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="bi bi-lightning"></i>
                    </div>

                    <h5>Kelola Skill</h5>

                    <p>
                        Atur skill yang tersedia di LocalSkill.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.users.index') }}" class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h5>Kelola Pengguna</h5>

                    <p>
                        Lihat dan kelola pengguna LocalSkill.
                    </p>
                </a>
            </div>

                        <div class="col-md-6 col-lg-4">
                            <a href="{{ route('admin.providers.index') }}" class="dashboard-card">
                <div class="dashboard-icon">
                    <i class="bi bi-patch-check"></i>
                </div>

                <h5>Verifikasi Provider</h5>

                <p>
                    Periksa profil dan verifikasi provider yang terdaftar.
                </p>
            </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.services.index') }}" class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <h5>Kelola Layanan</h5>

                    <p>
                        Atur layanan yang tersedia di LocalSkill.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('admin.service-requests.index') }}" class="dashboard-card">
                    <div class="dashboard-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <h5>Service Request</h5>

                    <p>
                        Pantau service request yang masuk.
                    </p>
                </a>
            </div>

        </div>

    </div>
</section>

@endsection