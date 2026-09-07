@extends('layouts.app')

@section('title', 'Dashboard Customer - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-5">
            <span class="section-label">CUSTOMER</span>

            <h1 class="mt-2 mb-2">
                Dashboard Customer
            </h1>

            <p class="text-secondary mb-0">
                Temukan layanan dan kelola permintaan layanan kamu.
            </p>
        </div>

        <div class="row g-4">

            {{-- Cari Layanan --}}
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('customer.services.index') }}"
                   class="dashboard-card">

                    <div class="dashboard-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h5>Cari Layanan</h5>

                    <p>
                        Temukan layanan berdasarkan skill, kategori, dan area.
                    </p>

                </a>
            </div>

            {{-- Request Saya --}}
            <div class="col-md-6 col-lg-4">

                <a href="{{ route('customer.service-requests.index') }}"
                class="dashboard-card dashboard-card-link">

                    <div class="dashboard-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <h5>Request Saya</h5>

                    <p>
                        Lihat permintaan layanan yang kamu ajukan.
                    </p>

                </a>

            </div>

            {{-- Chat --}}
            <div class="col-md-6 col-lg-4">
                <div class="dashboard-card">

                    <div class="dashboard-icon">
                        <i class="bi bi-chat"></i>
                    </div>

                    <h5>Chat</h5>

                    <p>
                        Berkomunikasi dengan Provider.
                    </p>

                </div>
            </div>

        </div>

    </div>

</section>

@endsection