@extends('layouts.app')

@section('title', 'Daftar - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="auth-card">

                    <div class="text-center mb-4">
                        <div class="auth-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>

                        <h1>
                            Buat Akun LocalSkill
                        </h1>

                        <p>
                            Daftar untuk menemukan layanan atau menawarkan
                            skill yang kamu miliki.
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

                    <form action="{{ url('/register') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="form-control"
                                value="{{ old('nama') }}"
                                required
                            >
                        </div>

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
                            >
                        </div>

                        <div class="mb-3">
                            <label for="no_telepon" class="form-label">
                                Nomor Telepon
                            </label>

                            <input
                                type="text"
                                id="no_telepon"
                                name="no_telepon"
                                class="form-control"
                                value="{{ old('no_telepon') }}"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">
                                Alamat
                            </label>

                            <textarea
                                id="alamat"
                                name="alamat"
                                class="form-control"
                                rows="3"
                            >{{ old('alamat') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">
                                Daftar Sebagai
                            </label>

                            <select
                                id="role"
                                name="role"
                                class="form-select"
                                required
                            >
                                <option value="">
                                    Pilih role
                                </option>

                                <option
                                    value="customer"
                                    {{ old('role') === 'customer' ? 'selected' : '' }}
                                >
                                    Customer
                                </option>

                                <option
                                    value="provider"
                                    {{ old('role') === 'provider' ? 'selected' : '' }}
                                >
                                    Provider
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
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

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password
                            </label>

                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                required
                            >
                        </div>

                        <button
                            type="submit"
                            class="btn localskill-btn-primary w-100"
                        >
                            Daftar
                        </button>
                    </form>

                    <p class="auth-footer-text text-center mt-4 mb-0">
                        Sudah punya akun?
                        <a href="{{ url('/login') }}">
                            Masuk
                        </a>
                    </p>

                </div>

            </div>
        </div>
    </div>
</section>

@endsection