@extends('layouts.app')

@section('title', 'Masuk - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">

                <div class="auth-card">

                    <div class="text-center mb-4">
                        <div class="auth-icon">
                            <i class="bi bi-box-arrow-in-right"></i>
                        </div>

                        <h1>
                            Selamat Datang Kembali
                        </h1>

                        <p>
                            Masuk ke akun LocalSkill untuk melanjutkan.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn localskill-btn-primary w-100"
                        >
                            Masuk
                        </button>
                    </form>

                    <p class="auth-footer-text text-center mt-4 mb-0">
                        Belum punya akun?
                        <a href="{{ url('/register') }}">
                            Daftar
                        </a>
                    </p>

                </div>

            </div>
        </div>
    </div>
</section>

@endsection