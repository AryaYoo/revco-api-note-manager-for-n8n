<?php

namespace App\Http\Controllers;

use App\Models\Endpoint;
use Illuminate\Http\Request;

class EndpointController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'credential_id' => 'required|exists:credentials,id',
            'name' => 'required|string',
            'url' => 'required|url',
            'method' => 'required|string',
        ]);

        Endpoint::create($validated);

        return redirect()->back();
    }

    public function destroy(Endpoint $endpoint)
    {
        $endpoint->delete();
        return redirect()->back();
    }
}
