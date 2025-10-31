<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WithdrawalRequest;
use App\Models\User;
use App\Models\Wallet;

class WithdrawalRequestSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing users
        $students = User::where('role', 'siswa')->get();
        $kantins = User::where('role', 'toko')->get();
        $banks = User::where('role', 'bankmini')->get();

        if ($students->count() > 0) {
            // Create withdrawal requests for students
            foreach ($students as $student) {
                // Create wallet if not exists
                $wallet = Wallet::firstOrCreate(
                    ['user_id' => $student->id],
                    ['balance' => 500000]
                );

                // Create some withdrawal requests
                WithdrawalRequest::create([
                    'user_id' => $student->id,
                    'amount' => 50000,
                    'status' => 'pending',
                    'notes' => 'Untuk keperluan sekolah'
                ]);

                WithdrawalRequest::create([
                    'user_id' => $student->id,
                    'amount' => 100000,
                    'status' => 'approved',
                    'approved_by' => $banks->first()->id ?? null,
                    'approved_at' => now()->subDays(2),
                    'notes' => 'Untuk jajan'
                ]);

                WithdrawalRequest::create([
                    'user_id' => $student->id,
                    'amount' => 75000,
                    'status' => 'rejected',
                    'approved_by' => $banks->first()->id ?? null,
                    'approved_at' => now()->subDays(1),
                    'notes' => 'Saldo tidak mencukupi'
                ]);
            }
        }

        if ($kantins->count() > 0) {
            // Create withdrawal requests for kantins
            foreach ($kantins as $kantin) {
                // Create wallet if not exists
                $wallet = Wallet::firstOrCreate(
                    ['user_id' => $kantin->id],
                    ['balance' => 2000000]
                );

                // Create some withdrawal requests
                WithdrawalRequest::create([
                    'user_id' => $kantin->id,
                    'amount' => 500000,
                    'status' => 'pending',
                    'notes' => 'Untuk restock bahan makanan'
                ]);

                WithdrawalRequest::create([
                    'user_id' => $kantin->id,
                    'amount' => 300000,
                    'status' => 'approved',
                    'approved_by' => $banks->first()->id ?? null,
                    'approved_at' => now()->subDays(3),
                    'notes' => 'Untuk pembayaran supplier'
                ]);
            }
        }
    }
} 