@extends('layouts.app')

@section('title', 'Dashboard Provider - LocalSkill')

@section('content')

<section class="dashboard-section">
    <div class="container py-5">

        <div class="mb-5">
            <span class="section-label">PROVIDER</span>

            <h1 class="mt-2 mb-2">
                Dashboard Provider
            </h1>

            <p class="text-secondary mb-0">
                Kelola profil, skill, layanan, dan permintaan layanan kamu.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('provider.profile.edit') }}"
                   class="dashboard-card">

                    <div class="dashboard-icon">
                        <i class="bi bi-person"></i>
                    </div>

                    <h5>Profil</h5>

                    <p>
                        Kelola informasi profil dan bukti kompetensi.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('provider.skills.index') }}"
                class="dashboard-card">

                    <div class="dashboard-icon">
                        <i class="bi bi-lightning"></i>
                    </div>

                    <h5>Skill</h5>

                    <p>
                        Kelola skill yang kamu miliki.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('provider.services.index') }}"
                class="dashboard-card">

                    <div class="dashboard-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <h5>Layanan</h5>

                    <p>
                        Kelola layanan yang kamu tawarkan.
                    </p>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="{{ route('provider.service-requests.index') }}"
                    class="dashboard-card">


                    <div class="dashboard-icon">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                    <h5>Service Request</h5>

                    <p>
                        Lihat dan kelola permintaan layanan dari Customer.
                    </p>
                </a>
            </div>

                <div class="col-md-6 col-lg-4">

                    <a
                        href="{{ route('chat.index') }}"
                        class="dashboard-card dashboard-card-link"
                    >

                        <div class="dashboard-icon">
                            <i class="bi bi-chat"></i>
                        </div>

                        <h5>Chat</h5>

                        <p>
                            Berkomunikasi dengan Customer.
                        </p>

                    </a>

                </div>

        </div>

    </div>
</section>

@endsection