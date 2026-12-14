<?php

use App\Models\Admin;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('admins')) {
            return;
        }

        // Pastikan akun administrator Conductor tersedia di tabel admins
        Admin::updateOrCreate(
            ['email' => 'conductor@ruanglemari.com'],
            [
                'name' => 'Conductor Control Admin',
                'player_tag' => 'conductor',
                'password' => Hash::make('takutyadek'),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
