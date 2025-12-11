<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class RateController extends Controller
{
    public function edit()
    {
        $rate = Setting::usdRate();
        return view('admin.rate.edit', compact('rate'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'rate' => ['required', 'numeric', 'min:0.0001'],
        ]);

        Setting::putValue('usd_rate', ['rate' => (float) $data['rate']]);

        return redirect()
            ->route('admin.rate.edit')
            ->with('ok', 'Tasa actualizada.');
    }
}
