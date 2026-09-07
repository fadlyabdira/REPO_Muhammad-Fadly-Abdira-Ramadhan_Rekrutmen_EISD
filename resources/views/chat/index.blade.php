@extends('layouts.app')

@section('title', 'Chat - LocalSkill')

@section('content')

<section class="dashboard-section">

    <div class="container py-5">

        <div class="mb-5">

            <span class="section-label">
                CHAT
            </span>

            <h1 class="mt-2 mb-2">
                Chat
            </h1>

            <p class="text-secondary mb-0">
                Konsultasikan kebutuhan layanan dengan
                {{ auth()->user()->role === 'customer'
                    ? 'Provider.'
                    : 'Customer.' }}
            </p>

        </div>


        <div class="row g-4">

            @forelse ($conversations as $conversation)

                @php
                    $otherUser = auth()->id() === $conversation->customer_id
                        ? $conversation->provider
                        : $conversation->customer;
                @endphp

                <div class="col-md-6 col-lg-4">

                    <a
                        href="{{ route('chat.show', $conversation) }}"
                        class="dashboard-card dashboard-card-link"
                    >

                        <div class="dashboard-icon">
                            <i class="bi bi-chat"></i>
                        </div>

                        <h5 class="fw-bold">
                            {{ $otherUser->nama }}
                        </h5>

                        <p class="text-secondary mb-0">

                            @if (auth()->user()->role === 'customer')
                                Provider
                            @else
                                Customer
                            @endif

                        </p>

                    </a>

                </div>

            @empty

                <div class="col-12">

                    <div class="dashboard-card text-center py-5">

                        <i class="bi bi-chat fs-1 text-secondary"></i>

                        <h5 class="fw-bold mt-3">
                            Belum Ada Percakapan
                        </h5>

                        <p class="text-secondary mb-0">
                            Belum ada percakapan yang tersedia.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </div>

</section>

@endsection