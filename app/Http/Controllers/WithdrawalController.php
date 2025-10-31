<?php

namespace App\Http\Controllers;

use App\Models\WithdrawalRequest;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WithdrawalController extends Controller
{
    public function index()
    {
        $withdrawalRequests = WithdrawalRequest::with('user')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('withdrawal.index', compact('withdrawalRequests'));
    }

    public function create()
    {
        return view('withdrawal.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000|max:10000000',
            'notes' => 'nullable|string|max:500'
        ]);

        // Cek saldo wallet
        $wallet = Wallet::where('user_id', auth()->id())->first();
        if (!$wallet || $wallet->balance < $request->amount) {
            return back()->withErrors(['amount' => 'Saldo tidak mencukupi untuk withdrawal ini.']);
        }

        WithdrawalRequest::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'notes' => $request->notes,
            'status' => 'pending'
        ]);

        return redirect()->route('withdrawal.index')
            ->with('success', 'Permintaan withdrawal berhasil dikirim dan menunggu approval dari bank.');
    }

    public function bankPending()
    {
        $pendingRequests = WithdrawalRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('bank.withdrawal_pending', compact('pendingRequests'));
    }

    public function bankApprove(Request $request, $id)
    {
        $withdrawalRequest = WithdrawalRequest::findOrFail($id);
        
        if ($withdrawalRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        DB::transaction(function () use ($withdrawalRequest) {
            // Cek saldo wallet
            $wallet = Wallet::where('user_id', $withdrawalRequest->user_id)->first();
            if (!$wallet || $wallet->balance < $withdrawalRequest->amount) {
                throw new \Exception('Saldo tidak mencukupi untuk withdrawal ini.');
            }

            // Update status withdrawal request
            $withdrawalRequest->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

            // Kurangi saldo wallet
            $wallet->decrement('balance', $withdrawalRequest->amount);
        });

        return back()->with('success', 'Withdrawal berhasil disetujui dan saldo telah dikurangi.');
    }

    public function bankReject(Request $request, $id)
    {
        $request->validate([
            'notes' => 'required|string|max:500'
        ]);

        $withdrawalRequest = WithdrawalRequest::findOrFail($id);
        
        if ($withdrawalRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $withdrawalRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Withdrawal berhasil ditolak.');
    }

    public function bankHistory()
    {
        $allRequests = WithdrawalRequest::with(['user', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('bank.withdrawal_history', compact('allRequests'));
    }
} 