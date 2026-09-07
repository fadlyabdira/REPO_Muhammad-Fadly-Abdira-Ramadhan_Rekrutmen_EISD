@extends('layouts.app')

@section('title', 'Edit Skill - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="auth-card">

                    <div class="mb-4">
                        <span class="section-label">ADMIN</span>

                        <h1 class="mt-2 mb-1">
                            Edit Skill
                        </h1>

                        <p>
                            Perbarui informasi skill LocalSkill.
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

                    <form action="{{ route('admin.skills.update', $skill) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_skill" class="form-label">
                                Nama Skill
                            </label>

                            <input type="text"
                                   id="nama_skill"
                                   name="nama_skill"
                                   class="form-control"
                                   value="{{ old('nama_skill', $skill->nama_skill) }}"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label">
                                Deskripsi
                            </label>

                            <textarea id="deskripsi"
                                      name="deskripsi"
                                      class="form-control"
                                      rows="4">{{ old('deskripsi', $skill->deskripsi) }}</textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.skills.index') }}"
                               class="btn btn-outline-secondary">
                                Batal
                            </a>

                            <button type="submit" class="btn localskill-btn-primary">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>

    </div>
</section>

@endsection