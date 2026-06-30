<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\SEOSetting;

class ServicesController extends Controller
{
    public function index()
    {
        $seo = SEOSetting::where('id', 3)->first();

        $services = Service::where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('Home.service', compact('seo', 'services'));
    }

    public function show(Service $service)
    {
        abort_unless($service->is_active, 404);

        $servicesMenu = Service::where('is_active', 1)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->select('title', 'slug')
            ->get();

        return view('Home.services-detail', compact('service', 'servicesMenu'));
    }
}
