<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Service;


class ApiController extends Controller
{
    public function getCredentials($serviceName)
    {
        $service = Service::where('name', $serviceName)->with('credentials.endpoints')->firstOrFail();

        return response()->json([
            'service' => $service->name,
            'logo' => $service->logo,
            'credentials' => $service->credentials,
        ]);
    }
}
