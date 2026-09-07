@extends('layouts.app')

@section('title', 'Tambah Layanan - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="mb-4">
            <span class="section-label">PROVIDER</span>

            <h1 class="mt-2 mb-1">
                Tambah Layanan
            </h1>

            <p class="text-secondary mb-0">
                Tambahkan jasa yang ingin kamu tawarkan kepada Customer.
            </p>
        </div>

        <div class="auth-card">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('provider.services.store') }}"
                  method="POST">

                @csrf

                <div class="mb-3">
                    <label for="nama_service" class="form-label">
                        Nama Layanan
                    </label>

                    <input type="text"
                           name="nama_service"
                           id="nama_service"
                           class="form-control"
                           value="{{ old('nama_service') }}"
                           placeholder="Contoh: Service Laptop"
                           required>
                </div>

                <div class="mb-3">
                    <label for="category_id" class="form-label">
                        Kategori
                    </label>

                    <select name="category_id"
                            id="category_id"
                            class="form-select"
                            required>

                        <option value="">
                            Pilih Kategori
                        </option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->nama_category }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Skill Terkait
                    </label>

                    <div class="row g-3">
                        @foreach ($skills as $skill)
                            <div class="col-md-6 col-lg-4">
                                <label class="skill-option">
                                    <input type="checkbox"
                                           name="skills[]"
                                           value="{{ $skill->id }}"
                                           {{ in_array($skill->id, old('skills', [])) ? 'checked' : '' }}>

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
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">
                        Deskripsi
                    </label>

                    <textarea name="deskripsi"
                              id="deskripsi"
                              rows="4"
                              class="form-control"
                              placeholder="Jelaskan layanan yang kamu tawarkan">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">
                        Harga
                    </label>

                    <input type="number"
                           name="harga"
                           id="harga"
                           class="form-control"
                           value="{{ old('harga') }}"
                           min="0"
                           step="0.01"
                           placeholder="Contoh: 150000"
                           required>
                </div>

                <div class="mb-4">
                    <label for="status" class="form-label">
                        Status
                    </label>

                    <select name="status"
                            id="status"
                            class="form-select"
                            required>

                        <option value="active"
                            {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="inactive"
                            {{ old('status') === 'inactive' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn localskill-btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Simpan
                    </button>

                    <a href="{{ route('provider.services.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </div>

    </div>
</section>

@endsection