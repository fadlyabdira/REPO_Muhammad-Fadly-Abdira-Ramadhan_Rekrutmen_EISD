@extends('layouts.app')

@section('title', 'Chat - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-4">

            <a
                href="{{ route('chat.index') }}"
                class="text-decoration-none"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke Chat
            </a>

        </div>

        @php
            $otherUser = auth()->id() === $conversation->customer_id
                ? $conversation->provider
                : $conversation->customer;
        @endphp

        <div class="dashboard-card">

            <div class="border-bottom pb-3 mb-4">

                <h4 class="fw-bold mb-1">
                    {{ $otherUser->nama }}
                </h4>

                <small class="text-secondary">

                    @if ($otherUser->role === 'provider')
                        Provider
                    @else
                        Customer
                    @endif

                </small>

            </div>

            <div
                class="chat-messages mb-4"
                style="min-height: 350px; max-height: 500px; overflow-y: auto;"
            >

                @forelse ($conversation->messages as $message)

                    @if ($message->sender_id === auth()->id())

                        <div class="d-flex justify-content-end mb-3">

                            <div
                                class="border rounded p-3"
                                style="max-width: 70%;"
                            >

                                <p class="mb-1">
                                    {{ $message->isi_pesan }}
                                </p>

                                <small class="text-secondary">
                                    {{ $message->waktu_kirim->format('d M Y H:i') }}
                                </small>

                            </div>

                        </div>

                    @else

                        <div class="d-flex justify-content-start mb-3">

                            <div
                                class="border rounded p-3"
                                style="max-width: 70%;"
                            >

                                <p class="mb-1">
                                    {{ $message->isi_pesan }}
                                </p>

                                <small class="text-secondary">
                                    {{ $message->waktu_kirim->format('d M Y H:i') }}
                                </small>

                            </div>

                        </div>

                    @endif

                @empty

                    <div class="text-center text-secondary py-5">

                        <i class="bi bi-chat fs-1"></i>

                        <p class="mt-3 mb-0">
                            Belum ada pesan.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- Form Kirim Pesan --}}
            <form
                action="{{ route('chat.send', $conversation) }}"
                method="POST"
            >

                @csrf

                <div class="input-group">

                    <input
                        type="text"
                        name="isi_pesan"
                        class="form-control @error('isi_pesan') is-invalid @enderror"
                        placeholder="Tulis pesan..."
                        value="{{ old('isi_pesan') }}"
                        required
                        maxlength="1000"
                    >

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="bi bi-send me-1"></i>
                        Kirim
                    </button>

                </div>

                @error('isi_pesan')

                    <div class="text-danger small mt-2">
                        {{ $message }}
                    </div>

                @enderror

            </form>

        </div>

    </div>

</section>

@endsection