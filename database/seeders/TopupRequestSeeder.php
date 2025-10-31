<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TopupRequest;
use App\Models\User;

class TopupRequestSeeder extends Seeder
{
    public function run(): void
    {
        // Get some students
        $students = User::where('role', 'siswa')->take(3)->get();
        
        if ($students->count() > 0) {
            foreach ($students as $student) {
                // Create some pending requests
                TopupRequest::create([
                    'user_id' => $student->id,
                    'amount' => rand(50000, 200000),
                    'status' => 'pending',
                    'notes' => 'Permintaan topup untuk keperluan sekolah'
                ]);
                
                // Create some approved requests
                TopupRequest::create([
                    'user_id' => $student->id,
                    'amount' => rand(30000, 150000),
                    'status' => 'approved',
                    'notes' => 'Topup untuk jajan di kantin',
                    'approved_by' => User::where('role', 'bankmini')->first()->id ?? 1,
                    'approved_at' => now()->subDays(rand(1, 7))
                ]);
                
                // Create some rejected requests
                TopupRequest::create([
                    'user_id' => $student->id,
                    'amount' => rand(100000, 500000),
                    'status' => 'rejected',
                    'notes' => 'Permintaan topup untuk keperluan sekolah',
                    'approved_by' => User::where('role', 'bankmini')->first()->id ?? 1,
                    'approved_at' => now()->subDays(rand(1, 7))
                ]);
            }
        }
    }
} 