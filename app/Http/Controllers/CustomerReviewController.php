<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerReviewController extends Controller
{
    public function create(ServiceRequest $serviceRequest)
    {
        $this->authorizeRequest($serviceRequest);

        abort_unless(
            $serviceRequest->status === 'confirmed',
            403,
            'Service Request belum dapat diberikan review.'
        );

        abort_if(
            $serviceRequest->review()->exists(),
            403,
            'Service Request ini sudah diberikan review.'
        );

        $serviceRequest->load([
            'service.provider',
        ]);

        return view(
            'customer.reviews.create',
            compact('serviceRequest')
        );
    }

    public function store(
        Request $request,
        ServiceRequest $serviceRequest
    ) {
        $this->authorizeRequest($serviceRequest);

        abort_unless(
            $serviceRequest->status === 'confirmed',
            403,
            'Service Request belum dapat diberikan review.'
        );

        abort_if(
            $serviceRequest->review()->exists(),
            403,
            'Service Request ini sudah diberikan review.'
        );

        $validated = $request->validate([
            'rating' => [
                'required',
                'integer',
                'between:1,5',
            ],
            'komentar' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        Review::create([
            'customer_id' => Auth::id(),
            'service_request_id' => $serviceRequest->id,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'] ?? null,
        ]);

        return redirect()
            ->route(
                'customer.service-requests.show',
                $serviceRequest
            )
            ->with(
                'success',
                'Review berhasil diberikan. Terima kasih!'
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
}