<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Outlet;
use Illuminate\Http\Request;

class OutletController extends Controller
{
    // Form info outlet milik pengelola
    // URL: GET /staff/outlet  (variabel: $outlet)
    public function edit()
    {
        $outlet = Outlet::findOrFail($this->outletId());

        return view('staff.outlet', compact('outlet'));
    }

    // Simpan perubahan info outlet
    // URL: PUT /staff/outlet
    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'open_hours' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        Outlet::findOrFail($this->outletId())->update($data);

        return redirect()->route('staff.outlet')
            ->with('success', 'Info outlet diperbarui.');
    }

    private function outletId(): int
    {
        $outletId = auth()->user()->outlet_id;

        abort_unless($outletId, 403);

        return (int) $outletId;
    }
}
