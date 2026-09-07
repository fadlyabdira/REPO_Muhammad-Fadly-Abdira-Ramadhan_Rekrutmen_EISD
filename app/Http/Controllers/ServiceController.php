<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with(['provider', 'category'])
            ->latest()
            ->get();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $providers = User::where('role', 'provider')->get();
        $categories = Category::latest()->get();

        return view('admin.services.create', compact(
            'providers',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'nama_service' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Service::create($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        $providers = User::where('role', 'provider')->get();
        $categories = Category::latest()->get();

        return view('admin.services.edit', compact(
            'service',
            'providers',
            'categories'
        ));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'provider_id' => ['required', 'exists:users,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'nama_service' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $service->update($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}