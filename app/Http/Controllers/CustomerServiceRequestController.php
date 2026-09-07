<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerServiceRequestController extends Controller
{
    public function index()
    {
        $serviceRequests = ServiceRequest::where('customer_id', Auth::id())
            ->with([
                'service.provider',
                'service.category',
            ])
            ->latest()
            ->get();

        return view(
            'customer.service-requests.index',
            compact('serviceRequests')
        );
    }

    public function create(Service $service)
    {
        abort_unless(
            $service->status === 'active'
            && $service->provider->providerProfile?->status_verifikasi === 'verified',
            404
        );

        $service->load([
            'provider.providerProfile',
            'category',
            'skills',
        ]);

        return view(
            'customer.service-requests.create',
            compact('service')
        );
    }

    public function store(Request $request, Service $service)
    {
        abort_unless(
            $service->status === 'active'
            && $service->provider->providerProfile?->status_verifikasi === 'verified',
            404
        );

        $validated = $request->validate([
            'deskripsi_kebutuhan' => [
                'required',
                'string',
            ],
            'metode_pelayanan' => [
                'required',
                'in:on_site,at_provider',
            ],
            'lokasi_pelayanan' => [
                'nullable',
                'string',
                'required_if:metode_pelayanan,on_site',
            ],
            'tanggal_pelayanan' => [
                'required',
                'date',
            ],
            'waktu_pelayanan' => [
                'required',
                'date_format:H:i',
            ],
        ]);

        if ($validated['metode_pelayanan'] === 'at_provider') {
            $validated['lokasi_pelayanan'] = null;
        }

        ServiceRequest::create([
            'customer_id' => Auth::id(),
            'service_id' => $service->id,
            'deskripsi_kebutuhan' => $validated['deskripsi_kebutuhan'],
            'metode_pelayanan' => $validated['metode_pelayanan'],
            'lokasi_pelayanan' => $validated['lokasi_pelayanan'] ?? null,
            'tanggal_pelayanan' => $validated['tanggal_pelayanan'],
            'waktu_pelayanan' => $validated['waktu_pelayanan'],
            'status' => 'pending',
        ]);

        return redirect()
            ->route('customer.service-requests.index')
            ->with(
                'success',
                'Service Request berhasil diajukan.'
            );
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        $serviceRequest->load([
            'service.provider.providerProfile',
            'service.category',
            'service.skills',
            'review',
        ]);

        return view(
            'customer.service-requests.show',
            compact('serviceRequest')
        );
    }

    public function cancel(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        abort_unless(
            $serviceRequest->status === 'pending',
            403,
            'Service Request yang sudah diproses tidak dapat dibatalkan.'
        );

        $serviceRequest->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('customer.service-requests.index')
            ->with(
                'success',
                'Service Request berhasil dibatalkan.'
            );
    }

    private function authorizeRequest(
        ServiceRequest $serviceRequest
    ): void {
        abort_unless(
            $serviceRequest->customer_id === Auth::id(),
            403
        );
    }

    public function confirm(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        abort_unless(
            $serviceRequest->status === 'completed',
            403,
            'Service Request belum dapat dikonfirmasi.'
        );

        $serviceRequest->update([
            'status' => 'confirmed',
        ]);

        return redirect()
            ->route('customer.service-requests.show', $serviceRequest)
            ->with(
                'success',
                'Layanan berhasil dikonfirmasi selesai.'
            );
    }
}

