<?php

namespace App\Http\Controllers\Cajera;

use App\Http\Controllers\Controller;
use App\Models\CashierSession;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $openSession = CashierSession::query()
            ->where('user_id', $user->id)
            ->whereNull('closed_at')
            ->latest('opened_at')
            ->with('closer')
            ->first();

        $lastClosed = CashierSession::query()
            ->where('user_id', $user->id)
            ->whereNotNull('closed_at')
            ->latest('closed_at')
            ->with('closer')
            ->first();

        return view('cajera.dashboard', compact('openSession', 'lastClosed'));
    }
}