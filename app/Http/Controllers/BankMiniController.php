<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\TopupRequest;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ReportController;

class BankMiniController extends Controller
{
    public function dashboard()
    {
        // Ambil semua pengguna (siswa dan toko)
        $users = \App\Models\User::whereIn('role', ['siswa', 'toko'])->get();

        // Ambil topup requests yang pending
        $pendingTopups = TopupRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        // Kirim data ke view
        return view('bankmini.dashboard', compact('users', 'pendingTopups'));
    }

    public function history()
    {
        $reports = \App\Models\Report::whereIn('type', ['topup', 'withdrawal'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('bankmini.history', compact('reports'));
    }

    public function topupPending()
    {
        $pendingRequests = TopupRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('bankmini.topup_pending', compact('pendingRequests'));
    }

    public function topupHistory()
    {
        $allRequests = TopupRequest::with(['user', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('bankmini.topup_history', compact('allRequests'));
    }
}
