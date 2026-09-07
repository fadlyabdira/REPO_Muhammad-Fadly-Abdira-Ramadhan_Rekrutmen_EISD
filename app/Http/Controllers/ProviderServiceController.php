<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProviderServiceController extends Controller
{
    public function index()
    {
        $services = Service::where('provider_id', Auth::id())
            ->with(['category', 'skills'])
            ->latest()
            ->get();

        return view('provider.services.index', compact('services'));
    }

    public function create()
    {
        $categories = Category::latest()->get();
        $skills = Skill::latest()->get();

        return view('provider.services.create', compact(
            'categories',
            'skills'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'nama_service' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['exists:skills,id'],
        ]);

        $service = Service::create([
            'provider_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'nama_service' => $validated['nama_service'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'status' => $validated['status'],
        ]);

        $service->skills()->sync($validated['skills']);

        return redirect()
            ->route('provider.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $this->authorizeService($service);

        $categories = Category::latest()->get();
        $skills = Skill::latest()->get();

        $selectedSkills = $service->skills
            ->pluck('id')
            ->toArray();

        return view('provider.services.edit', compact(
            'service',
            'categories',
            'skills',
            'selectedSkills'
        ));
    }

    public function update(Request $request, Service $service)
    {
        $this->authorizeService($service);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'nama_service' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'skills' => ['required', 'array', 'min:1'],
            'skills.*' => ['exists:skills,id'],
        ]);

        $service->update([
            'category_id' => $validated['category_id'],
            'nama_service' => $validated['nama_service'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'harga' => $validated['harga'],
            'status' => $validated['status'],
        ]);

        $service->skills()->sync($validated['skills']);

        return redirect()
            ->route('provider.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $this->authorizeService($service);

        $service->delete();

        return redirect()
            ->route('provider.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    private function authorizeService(Service $service): void
    {
        abort_unless(
            $service->provider_id === Auth::id(),
            403
        );
    }
}