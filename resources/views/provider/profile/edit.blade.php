@extends('layouts.app')

@section('title', 'Profil Provider - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="mb-4">
            <span class="section-label">PROVIDER</span>

            <h1 class="mt-2 mb-1">
                Profil Provider
            </h1>

            <p class="text-secondary mb-0">
                Lengkapi informasi diri dan bukti pendukung kompetensi kamu.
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

            <form action="{{ route('provider.profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">
                        Nama
                    </label>

                    <input type="text"
                           class="form-control"
                           value="{{ Auth::user()->nama }}"
                           disabled>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Email
                    </label>

                    <input type="email"
                           class="form-control"
                           value="{{ Auth::user()->email }}"
                           disabled>
                </div>

                <div class="mb-3">
                    <label for="bio" class="form-label">
                        Bio
                    </label>

                    <textarea name="bio"
                              id="bio"
                              rows="4"
                              class="form-control"
                              placeholder="Ceritakan tentang diri dan keahlian kamu">{{ old('bio', $profile?->bio) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="pengalaman" class="form-label">
                        Pengalaman
                    </label>

                    <textarea name="pengalaman"
                              id="pengalaman"
                              rows="4"
                              class="form-control"
                              placeholder="Contoh: 3 tahun sebagai teknisi laptop">{{ old('pengalaman', $profile?->pengalaman) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="area_layanan" class="form-label">
                        Area Layanan
                    </label>

                    <input type="text"
                           name="area_layanan"
                           id="area_layanan"
                           class="form-control"
                           value="{{ old('area_layanan', $profile?->area_layanan) }}"
                           placeholder="Contoh: Makassar">
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        Skill yang Dimiliki
                    </label>

                    @if (Auth::user()->skills->count())
                        <div class="d-flex flex-wrap gap-2">
                            @foreach (Auth::user()->skills as $skill)
                                <span class="user-role user-role-provider">
                                    {{ $skill->nama_skill }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-secondary mb-0">
                            Belum ada skill yang dipilih.
                        </p>
                    @endif

                    <div class="form-text">
                        Skill dapat dikelola melalui halaman Skill.
                    </div>
                </div>

                <div class="mb-4">
                    <label for="bukti" class="form-label">
                        Bukti Pendukung
                    </label>

                    <input type="file"
                           name="bukti"
                           id="bukti"
                           class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png">

                    <div class="form-text">
                        Upload sertifikat, portofolio, atau bukti kompetensi lainnya.
                        Maksimal 5 MB.
                    </div>

                    @if ($profile?->bukti)
                        <div class="mt-3">
                            <span class="text-secondary">
                                Bukti saat ini:
                            </span>

                            <a href="{{ asset('storage/' . $profile->bukti) }}"
                               target="_blank"
                               class="btn btn-sm btn-outline-secondary ms-2">
                                <i class="bi bi-file-earmark-text me-1"></i>
                                Lihat Bukti
                            </a>
                        </div>
                    @endif
                </div>

                <div class="mb-4">
                    <span class="text-secondary">
                        Status Verifikasi:
                    </span>

                    @if ($profile?->status_verifikasi === 'verified')
                        <span class="user-role user-role-provider ms-2">
                            Terverifikasi
                        </span>
                    @elseif ($profile?->status_verifikasi === 'rejected')
                        <span class="user-role user-role-admin ms-2">
                            Ditolak
                        </span>
                    @else
                        <span class="user-role user-role-customer ms-2">
                            Pending
                        </span>
                    @endif
                </div>

                <button type="submit"
                        class="btn localskill-btn-primary">
                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Profil
                </button>

            </form>

        </div>

    </div>
</section>

@endsection