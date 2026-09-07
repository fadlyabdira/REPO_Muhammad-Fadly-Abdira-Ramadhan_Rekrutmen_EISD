@extends('layouts.app')

@section('title', 'Skill Provider - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="mb-4">
            <span class="section-label">PROVIDER</span>

            <h1 class="mt-2 mb-1">
                Skill Saya
            </h1>

            <p class="text-secondary mb-0">
                Pilih skill yang kamu kuasai untuk ditampilkan di profil.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="auth-card">

            @if ($skills->count())
                <form action="{{ route('provider.skills.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        @foreach ($skills as $skill)
                            <div class="col-md-6 col-lg-4">

                                <label class="skill-option">
                                    <input type="checkbox"
                                           name="skills[]"
                                           value="{{ $skill->id }}"
                                           {{ in_array($skill->id, $selectedSkills) ? 'checked' : '' }}>

                                    <span>
                                        <strong>
                                            {{ $skill->nama_skill }}
                                        </strong>

                                        @if ($skill->deskripsi)
                                            <small>
                                                {{ $skill->deskripsi }}
                                            </small>
                                        @endif
                                    </span>
                                </label>

                            </div>
                        @endforeach

                    </div>

                    <div class="mt-4">
                        <button type="submit"
                                class="btn localskill-btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            Simpan Skill
                        </button>
                    </div>

                </form>
            @else
                <div class="text-center py-5">
                    <p class="text-secondary mb-0">
                        Belum ada skill yang tersedia.
                    </p>
                </div>
            @endif

        </div>

    </div>
</section>

@endsection