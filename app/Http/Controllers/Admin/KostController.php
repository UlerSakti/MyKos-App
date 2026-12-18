<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use Illuminate\Http\Request;

class KostController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'gender_type' => ['required', 'string', 'in:Putra,Putri,Campur'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'distance_km' => ['required', 'numeric', 'min:0'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        Kost::create([
            'name' => $validated['name'],
            'gender_type' => $validated['gender_type'],
            'monthly_price' => (int) $validated['monthly_price'],
            'distance_km' => (float) $validated['distance_km'],
            'address' => $validated['address'],
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Data kos baru berhasil ditambahkan.');
    }

    public function update(Request $request, Kost $kost)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'gender_type' => ['required', 'string', 'in:Putra,Putri,Campur'],
            'monthly_price' => ['required', 'numeric', 'min:0'],
            'distance_km' => ['required', 'numeric', 'min:0'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $kost->update([
            'name' => $validated['name'],
            'gender_type' => $validated['gender_type'],
            'monthly_price' => (int) $validated['monthly_price'],
            'distance_km' => (float) $validated['distance_km'],
            'address' => $validated['address'],
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Data kos berhasil diperbarui.');
    }

    public function destroy(Kost $kost)
    {
        $kost->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Data kos berhasil dihapus.');
    }
}
