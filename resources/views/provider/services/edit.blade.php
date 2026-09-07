@extends('layouts.app')

@section('title', 'Edit Layanan - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="mb-4">
            <span class="section-label">PROVIDER</span>

            <h1 class="mt-2 mb-1">
                Edit Layanan
            </h1>

            <p class="text-secondary mb-0">
                Perbarui informasi layanan yang kamu tawarkan.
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

            <form action="{{ route('provider.services.update', $service) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_service" class="form-label">
                        Nama Layanan
                    </label>

                    <input type="text"
                           name="nama_service"
                           id="nama_service"
                           class="form-control"
                           value="{{ old('nama_service', $service->nama_service) }}"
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

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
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
                                           {{ in_array($skill->id, old('skills', $selectedSkills)) ? 'checked' : '' }}>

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
                              class="form-control">{{ old('deskripsi', $service->deskripsi) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="harga" class="form-label">
                        Harga
                    </label>

                    <input type="number"
                           name="harga"
                           id="harga"
                           class="form-control"
                           value="{{ old('harga', $service->harga) }}"
                           min="0"
                           step="0.01"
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
                            {{ old('status', $service->status) === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="inactive"
                            {{ old('status', $service->status) === 'inactive' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>

                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn localskill-btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Simpan Perubahan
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