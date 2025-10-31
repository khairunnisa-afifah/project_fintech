<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the existing enum column
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            // Recreate the enum column with the new values
            $table->enum('role', ['administrator', 'bankmini', 'toko', 'siswa', 'bank'])->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the column
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            // Recreate the original enum column
            $table->enum('role', ['administrator', 'bankmini', 'toko', 'siswa'])->after('password');
        });
    }
};
