<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProviderSkillController extends Controller
{
    public function index()
    {
        $provider = Auth::user();

        $skills = Skill::latest()->get();

        $selectedSkills = $provider->skills
            ->pluck('id')
            ->toArray();

        return view('provider.skills.index', compact(
            'skills',
            'selectedSkills'
        ));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'skills' => ['nullable', 'array'],
            'skills.*' => ['exists:skills,id'],
        ]);

        Auth::user()->skills()->sync(
            $validated['skills'] ?? []
        );

        return redirect()
            ->route('provider.skills.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }
}