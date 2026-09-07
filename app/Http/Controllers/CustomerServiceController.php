<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Http\Request;

class CustomerServiceController extends Controller
{
    public function index(Request $request)
    {
       $services = Service::where('status', 'active')
            ->whereHas('provider.providerProfile', function ($query) {
                $query->where('status_verifikasi', 'verified');
            })
            ->with([
                'provider.providerProfile',
                'category',
                'skills',
            ]);

        // Search layanan atau nama Provider
        if ($request->filled('search')) {
            $search = $request->search;

            $services->where(function ($query) use ($search) {
                $query->where('nama_service', 'like', "%{$search}%")
                    ->orWhereHas('provider', function ($query) use ($search) {
                        $query->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $services->where('category_id', $request->category);
        }

        // Filter berdasarkan skill
        if ($request->filled('skill')) {
            $services->whereHas('skills', function ($query) use ($request) {
                $query->where('skills.id', $request->skill);
            });
        }

        // Filter berdasarkan area Provider
        if ($request->filled('area')) {
            $services->whereHas('provider.providerProfile', function ($query) use ($request) {
                $query->where(
                    'area_layanan',
                    'like',
                    '%' . $request->area . '%'
                );
            });
        }

        $services = $services
            ->latest()
            ->get();

        $categories = Category::latest()->get();
        $skills = Skill::latest()->get();

        return view(
            'customer.services.index',
            compact(
                'services',
                'categories',
                'skills'
            )
        );
    }

    public function show(Service $service)
    {
        abort_unless(
            $service->status === 'active',
            404
        );

        $service->load([
            'provider.providerProfile',
            'provider.skills',
            'category',
            'skills',
        ]);

        return view(
            'customer.services.show',
            compact('service')
        );
    }
}