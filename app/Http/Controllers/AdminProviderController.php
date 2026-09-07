<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminProviderController extends Controller
{
    public function index()
    {
        $providers = User::where('role', 'provider')
            ->with([
                'providerProfile',
                'skills',
                'services',
            ])
            ->latest()
            ->get();

        return view('admin.providers.index', compact('providers'));
    }

    public function verify(User $user)
    {
        $user->providerProfile()->update([
            'status_verifikasi' => 'verified',
        ]);

        return redirect()
            ->route('admin.providers.index')
            ->with('success', 'Provider berhasil diverifikasi.');
    }

    public function reject(User $user)
    {
        $user->providerProfile()->update([
            'status_verifikasi' => 'rejected',
        ]);

        return redirect()
            ->route('admin.providers.index')
            ->with('success', 'Provider berhasil ditolak.');
    }
}