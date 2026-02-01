<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;


class DashboardController extends Controller
{
    public function index()
    {
        $services = Service::with('credentials.endpoints')->latest()->get();
        return view('services.index', compact('services'));
    }
}
