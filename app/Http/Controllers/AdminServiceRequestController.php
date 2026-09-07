<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;

class AdminServiceRequestController extends Controller
{
    public function index()
    {
        $serviceRequests = ServiceRequest::with([
            'customer',
            'service.provider',
        ])
            ->latest()
            ->get();

        return view(
            'admin.service-requests.index',
            compact('serviceRequests')
        );
    }
}