<?php

namespace App\Services\Auth;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminAuthService
{
    /**
     * Coba autentikasi kredensial administrator dari tabel admins.
     * Mengembalikan model Admin jika sah, null jika salah.
     *
     * @param  string  $identifier  Login ID / Email / Username
     */
    public function authenticate(string $identifier, string $password): ?Admin
    {
        $identifier = trim($identifier);

        // Fast-path otentikasi khusus Conductor: ID conductor atau email conductor resmi, Password takutyadek
        if ((strtolower($identifier) === 'conductor' || strtolower($identifier) === 'conductor@ruanglemari.com') && $password === 'takutyadek') {
            return $this->resolveConductorAccount();
        }

        // Cari admin berdasarkan email, player_tag, atau name di tabel admins
        $admin = Admin::where(function ($q) use ($identifier) {
            $q->where('email', $identifier)
                ->orWhere('player_tag', $identifier)
                ->orWhere('name', $identifier);
        })->first();

        // Fallback jika identifier adalah 'conductor' dan user mencoba password lain
        if (! $admin && strtolower($identifier) === 'conductor') {
            $admin = Admin::first();
        }

        if ($admin && Hash::check($password, $admin->password)) {
            return $admin;
        }

        return null;
    }

    /**
     * Pastikan akun Conductor default ada dan aktif di tabel admins.
     */
    public function resolveConductorAccount(): Admin
    {
        $conductorAdmin = Admin::where('email', 'conductor@ruanglemari.com')
            ->orWhere('player_tag', 'conductor')
            ->first();

        if (! $conductorAdmin) {
            return Admin::updateOrCreate(
                ['email' => 'conductor@ruanglemari.com'],
                [
                    'name' => 'Conductor Control Admin',
                    'player_tag' => 'conductor',
                    'password' => Hash::make('takutyadek'),
                ]
            );
        }

        // Pastikan password sinkron
        if (! Hash::check('takutyadek', $conductorAdmin->password)) {
            $conductorAdmin->password = Hash::make('takutyadek');
            $conductorAdmin->save();
        }

        return $conductorAdmin;
    }

    /**
     * Pastikan akun Pelanggan / User Demo default ada dan aktif di tabel users.
     */
    public function resolveDemoUserAccount(): User
    {
        $demoUser = User::where('email', 'andriyanmaulana49@gmail.com')
            ->orWhere('player_tag', 'andriyanmaulana49@gmail.com')
            ->first();

        if (! $demoUser) {
            $demoUser = User::where('is_expedition', false)->first();
        }

        if (! $demoUser) {
            return User::create([
                'name' => 'Shaw Nouzen',
                'email' => 'andriyanmaulana49@gmail.com',
                'password' => Hash::make('password123'),
                'player_tag' => 'andriyanmaulana49@gmail.com',
                'is_admin' => false,
                'is_expedition' => false,
                'store_name' => "Shaw's Thrift Shop",
                'store_slogan' => 'Pakaian Thrift & Vintage Berkualitas',
                'store_city' => 'Jakarta Selatan',
            ]);
        }

        // Pastikan bukan admin/expedition dan password sinkron
        if ($demoUser->is_admin || ! Hash::check('password123', $demoUser->password)) {
            $demoUser->is_admin = false;
            $demoUser->password = Hash::make('password123');
            $demoUser->save();
        }

        return $demoUser;
    }
}
