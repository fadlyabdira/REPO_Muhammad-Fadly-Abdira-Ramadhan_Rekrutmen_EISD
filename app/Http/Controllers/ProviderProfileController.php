<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProviderProfileController extends Controller
{
    public function edit()
    {
        $profile = Auth::user()->providerProfile;

        return view('provider.profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = Auth::user()->providerProfile;

        $validated = $request->validate([
            'bio' => ['nullable', 'string'],
            'pengalaman' => ['nullable', 'string'],
            'area_layanan' => ['nullable', 'string', 'max:255'],
            'bukti' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ]);

        if ($request->hasFile('bukti')) {
            if ($profile->bukti) {
                Storage::disk('public')->delete($profile->bukti);
            }

            $validated['bukti'] = $request->file('bukti')
                ->store('bukti-provider', 'public');

            $validated['status_verifikasi'] = 'pending';
        }

        $profile->update($validated);

        return redirect()
            ->route('provider.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}