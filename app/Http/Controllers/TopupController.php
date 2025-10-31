<?php

namespace App\Http\Controllers;

use App\Models\TopupRequest;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TopupController extends Controller
{
    public function index()
    {
        $topupRequests = TopupRequest::with('user')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('topup.index', compact('topupRequests'));
    }

    public function create()
    {
        return view('topup.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000|max:10000000',
            'notes' => 'nullable|string|max:500'
        ]);

        TopupRequest::create([
            'user_id' => auth()->id(),
            'amount' => $request->amount,
            'notes' => $request->notes,
            'status' => 'pending' // Status default adalah pending
        ]);

        return redirect()->route('topup.index')
            ->with('success', 'Permintaan topup berhasil dikirim dan menunggu approval dari bank.');
    }

    public function bankPending()
    {
        $pendingRequests = TopupRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('bank.topup_pending', compact('pendingRequests'));
    }

    public function bankMiniPending()
    {
        $pendingRequests = TopupRequest::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('bankmini.topup_pending', compact('pendingRequests'));
    }

    public function bankApprove(Request $request, $id)
    {
        $topupRequest = TopupRequest::findOrFail($id);

        if ($topupRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        DB::transaction(function () use ($topupRequest) {
            // Update status topup request
            $topupRequest->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

            // Update saldo wallet
            $wallet = Wallet::where('user_id', $topupRequest->user_id)->first();
            if ($wallet) {
                $wallet->increment('balance', $topupRequest->amount);
            } else {
                Wallet::create([
                    'user_id' => $topupRequest->user_id,
                    'balance' => $topupRequest->amount
                ]);
            }
        });

        return back()->with('success', 'Topup berhasil disetujui dan saldo telah ditambahkan.');
    }

    public function bankMiniApprove(Request $request, $id)
    {
        $topupRequest = TopupRequest::findOrFail($id);

        if ($topupRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        DB::transaction(function () use ($topupRequest) {
            // Update status topup request
            $topupRequest->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

            // Update saldo wallet
            $wallet = Wallet::where('user_id', $topupRequest->user_id)->first();
            if ($wallet) {
                $wallet->increment('balance', $topupRequest->amount);
            } else {
                Wallet::create([
                    'user_id' => $topupRequest->user_id,
                    'balance' => $topupRequest->amount
                ]);
            }
        });

        return back()->with('success', 'Topup berhasil disetujui dan saldo telah ditambahkan.');
    }

    public function bankReject(Request $request, $id)
    {
        $request->validate([
            'notes' => 'required|string|max:500'
        ]);

        $topupRequest = TopupRequest::findOrFail($id);

        if ($topupRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $topupRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Topup berhasil ditolak.');
    }

    public function bankMiniReject(Request $request, $id)
    {
        $request->validate([
            'notes' => 'required|string|max:500'
        ]);

        $topupRequest = TopupRequest::findOrFail($id);

        if ($topupRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses.');
        }

        $topupRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'notes' => $request->notes
        ]);

        return back()->with('success', 'Topup berhasil ditolak.');
    }

    public function bankHistory()
    {
        $allRequests = TopupRequest::with(['user', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('bank.topup_history', compact('allRequests'));
    }

    public function bankMiniHistory()
    {
        $allRequests = TopupRequest::with(['user', 'approver'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('bankmini.topup_history', compact('allRequests'));
    }
}
