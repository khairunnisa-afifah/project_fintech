<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TopupRequest;
use App\Models\WithdrawalRequest;

class BankController extends Controller
{
    public function dashboard()
    {
        // Ambil topup requests yang pending
        $pendingTopups = TopupRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        // Ambil withdrawal requests yang pending
        $pendingWithdrawals = WithdrawalRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('bank.dashboard', compact('pendingTopups', 'pendingWithdrawals'));
    }
}
