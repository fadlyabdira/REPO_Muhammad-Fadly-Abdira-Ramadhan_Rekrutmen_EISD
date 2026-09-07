@extends('layouts.app')

@section('title', 'Service Request - LocalSkill')

@section('content')

<section class="auth-section">
    <div class="container py-5">

        <div class="mb-4">
            <span class="section-label">ADMIN</span>

            <h1 class="mt-2 mb-1">
                Service Request
            </h1>

            <p class="text-secondary mb-0">
                Pantau service request yang masuk ke LocalSkill.
            </p>
        </div>

        <div class="auth-card p-0 overflow-hidden">

            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">#</th>
                            <th>Customer</th>
                            <th>Layanan</th>
                            <th>Provider</th>
                            <th>Metode</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($serviceRequests as $request)
                            <tr>
                                <td class="px-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $request->customer->nama }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $request->service->nama_service }}
                                </td>

                                <td>
                                    {{ $request->service->provider->nama }}
                                </td>

                                <td>
                                    @if ($request->metode_pelayanan === 'on_site')
                                        Provider datang
                                    @else
                                        Customer datang
                                    @endif
                                </td>

                                <td>
                                    {{ $request->tanggal_pelayanan?->format('d M Y') }}
                                </td>

                                <td>
                                    @switch($request->status)
                                        @case('pending')
                                            <span class="user-role user-role-customer">
                                                Pending
                                            </span>
                                            @break

                                        @case('accepted')
                                            <span class="user-role user-role-provider">
                                                Diterima
                                            </span>
                                            @break

                                        @case('rejected')
                                            <span class="user-role user-role-admin">
                                                Ditolak
                                            </span>
                                            @break

                                        @case('in_progress')
                                            <span class="user-role user-role-provider">
                                                Diproses
                                            </span>
                                            @break

                                        @case('completed')
                                            <span class="user-role user-role-provider">
                                                Selesai
                                            </span>
                                            @break

                                        @case('confirmed')
                                            <span class="user-role user-role-provider">
                                                Dikonfirmasi
                                            </span>
                                            @break

                                        @default
                                            <span class="user-role user-role-admin">
                                                Dibatalkan
                                            </span>
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7"
                                    class="text-center py-5 text-secondary">
                                    Belum ada service request.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</section>

@endsection