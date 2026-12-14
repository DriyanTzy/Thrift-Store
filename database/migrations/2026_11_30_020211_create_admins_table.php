<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('player_tag')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Migrasikan akun admin yang sudah ada di tabel users (jika ada) ke tabel admins
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'is_admin')) {
            $existingAdmins = DB::table('users')->where('is_admin', true)->get();

            foreach ($existingAdmins as $user) {
                DB::table('admins')->updateOrInsert(
                    ['email' => $user->email],
                    [
                        'name' => $user->name,
                        'password' => $user->password,
                        'player_tag' => $user->player_tag,
                        'avatar' => $user->avatar,
                        'created_at' => $user->created_at ?? now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }

        // Pastikan akun default Conductor selalu tersedia di tabel admins
        DB::table('admins')->updateOrInsert(
            ['email' => 'conductor@ruanglemari.com'],
            [
                'name' => 'Conductor Control Admin',
                'player_tag' => 'conductor',
                'password' => Hash::make('takutyadek'),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
