<?php

namespace App\Http\Controllers;

use App\Models\Credential;
use App\Models\Service;
use Illuminate\Http\Request;

class CredentialController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'client_id' => 'required',
            'client_secret' => 'required',
            'auth_type' => 'required|string',
            'redirect_url' => 'nullable|url',
        ]);

        Credential::create($validated);

        return redirect()->back()->with('success', 'Credential berhasil ditambahkan.');
    }

    public function update(Request $request, Credential $credential)
    {
        $validated = $request->validate([
            'client_id' => 'required',
            'client_secret' => 'required',
            'auth_type' => 'required|string',
            'redirect_url' => 'nullable|url',
        ]);

        $credential->update($validated);

        return redirect()->back()->with('success', 'Credential berhasil diperbarui.');
    }

    public function destroy(Credential $credential)
    {
        $credential->delete();
        return redirect()->back();
    }
}
