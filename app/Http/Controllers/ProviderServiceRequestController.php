<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class ProviderServiceRequestController extends Controller
{
    public function index()
    {
        $serviceRequests = ServiceRequest::whereHas('service', function ($query) {
            $query->where('provider_id', Auth::id());
        })
            ->with(['customer', 'service'])
            ->latest()
            ->get();

        return view(
            'provider.service-requests.index',
            compact('serviceRequests')
        );
    }

    public function accept(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        $serviceRequest->update([
            'status' => 'accepted',
        ]);

        return redirect()
            ->route('provider.service-requests.index')
            ->with('success', 'Service Request berhasil diterima.');
    }

    public function reject(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        $serviceRequest->update([
            'status' => 'rejected',
        ]);

        return redirect()
            ->route('provider.service-requests.index')
            ->with('success', 'Service Request berhasil ditolak.');
    }

    public function start(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        $serviceRequest->update([
            'status' => 'in_progress',
        ]);

        return redirect()
            ->route('provider.service-requests.index')
            ->with('success', 'Layanan berhasil dimulai.');
    }

    public function complete(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        $serviceRequest->update([
            'status' => 'completed',
        ]);

        return redirect()
            ->route('provider.service-requests.index')
            ->with('success', 'Layanan berhasil diselesaikan.');
    }

    private function authorizeRequest(ServiceRequest $serviceRequest): void
    {
        abort_unless(
            $serviceRequest->service->provider_id === Auth::id(),
            403
        );
    }
}