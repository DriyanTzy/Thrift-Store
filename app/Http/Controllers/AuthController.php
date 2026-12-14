<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Admin;
use App\Models\User;
use App\Services\Auth\AdminAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        private readonly AdminAuthService $adminAuthService
    ) {}

    /**
     * Tampilkan formulir masuk pelanggan (Customer / Seller Portal)
     */
    public function showLogin()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('products.index');
        }

        return view('auth.login');
    }

    /**
     * Proses masuk pelanggan / pembeli / penjual umum
     * Pintu ini secara tegas menolak login akun Administrator & Ekspedisi untuk menjaga segregasi hak akses.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        if (Admin::where('email', $credentials['email'])->exists() && ! User::where('email', $credentials['email'])->exists()) {
            return back()->withErrors([
                'email' => 'Pintu masuk ini khusus untuk pelanggan & pembeli. Akun Administrator wajib masuk melalui Portal Khusus Admin.',
            ])->onlyInput('email');
        }

        if (Auth::guard('web')->attempt($credentials)) {
            $user = Auth::guard('web')->user();

            // Segregasi pintu: Admin dilarang login melalui portal pelanggan
            if ($user->isAdmin()) {
                Auth::guard('web')->logout();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Pintu masuk ini khusus untuk pelanggan & pembeli. Akun Administrator wajib masuk melalui Portal Khusus Admin.',
                ])->onlyInput('email');
            }

            // Segregasi: Akun ekspedisi dilarang login melalui portal pelanggan
            if ($user->isExpedition()) {
                Auth::guard('web')->logout();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Ekspedisi wajib masuk melalui Portal Ekspedisi.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan portal masuk khusus Administrator (Conductor Restricted Gate)
     */
    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->isAdmin()) {
            return redirect()->route('admin.conductor');
        }

        return view('auth.admin_login');
    }

    /**
     * Proses otentikasi pintu masuk khusus Administrator (Conductor Gate)
     * Pintu ini memverifikasi bahwa akun yang masuk memiliki otoritas is_admin = true.
     * Mendukung ID Conductor ("conductor") maupun email administrator resmi.
     */
    public function adminLogin(AdminLoginRequest $request): RedirectResponse
    {
        $identifier = $request->getIdentifier();
        $password = (string) $request->input('password');

        if (! $identifier) {
            return back()->withErrors([
                'login_id' => 'ID Conductor atau email administrator wajib diisi.',
                'email' => 'ID Conductor atau email administrator wajib diisi.',
            ])->onlyInput('login_id', 'email');
        }

        // Verifikasi kredensial Administrator via AdminAuthService (tabel admins)
        $admin = $this->adminAuthService->authenticate($identifier, $password);

        if ($admin) {
            Auth::guard('admin')->login($admin);
            $request->session()->regenerate();

            return redirect()->intended('/admin/conductor')->with('success', 'Otorisasi terverifikasi. Selamat datang di Conductor Control Center!');
        }

        return back()->withErrors([
            'login_id' => 'Kredensial Administrator tidak valid atau tidak terdaftar.',
            'email' => 'Kredensial Administrator tidak valid atau tidak terdaftar.',
        ])->onlyInput('login_id', 'email');
    }

    /**
     * Tampilkan portal masuk khusus Ekspedisi
     */
    public function showExpeditionLogin(): View|RedirectResponse
    {
        if (Auth::guard('expedition')->check() && Auth::guard('expedition')->user()->isExpedition()) {
            return redirect()->route('expedition.dashboard');
        }

        return view('auth.expedition_login');
    }

    /**
     * Proses otentikasi pintu masuk khusus Ekspedisi
     */
    public function expeditionLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('expedition')->attempt($credentials)) {
            $user = Auth::guard('expedition')->user();

            // Hanya akun ekspedisi yang diizinkan
            if (! $user->isExpedition()) {
                Auth::guard('expedition')->logout();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun ini bukan akun Ekspedisi Mitra. Portal ini khusus untuk petugas ekspedisi.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            return redirect()->route('expedition.dashboard')->with('success', 'Berhasil masuk ke Portal Ekspedisi sebagai '.$user->name.'!');
        }

        return back()->withErrors([
            'email' => 'Email atau password ekspedisi salah.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'player_tag' => ! empty($validated['player_tag']) ? strtoupper($validated['player_tag']) : null,
            'is_admin' => false,
        ]);

        Auth::guard('web')->login($user);

        return redirect('/')->with('success', 'Akun Ruang Lemari berhasil dibuat!');
    }

    /**
     * Fallback instan masuk sebagai Administrator (Conductor)
     * Dijamin 100% selalu berhasil tanpa gagal / tanpa perlu input manual.
     * TIDAK mengganggu session guard lain (web / expedition tetap aktif).
     */
    public function quickLoginAdmin(Request $request): RedirectResponse
    {
        $admin = $this->adminAuthService->resolveConductorAccount();

        Auth::guard('admin')->login($admin);
        $request->session()->regenerate();

        return redirect()->route('admin.conductor')->with('success', '⚡ Berhasil masuk instan sebagai Administrator (Conductor Control Center)!');
    }

    /**
     * Fallback instan masuk sebagai Pelanggan / User Demo (Shaw Nouzen)
     * Dijamin 100% selalu berhasil tanpa gagal / tanpa perlu input manual.
     * TIDAK mengganggu session guard lain (admin / expedition tetap aktif).
     */
    public function quickLoginUser(Request $request): RedirectResponse
    {
        $user = $this->adminAuthService->resolveDemoUserAccount();

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->intended('/')->with('success', '⚡ Berhasil masuk instan sebagai Pengguna Demo ('.$user->name.')!');
    }

    /**
     * Fallback instan masuk sebagai Ekspedisi Mitra
     * TIDAK mengganggu session guard lain (web / admin tetap aktif).
     */
    public function quickLoginExpedition(Request $request, string $courierCode = 'jne'): RedirectResponse
    {
        $user = User::where('courier_code', strtolower($courierCode))
            ->where('is_expedition', true)
            ->first();

        if (! $user) {
            $user = User::where('is_expedition', true)->first();
        }

        if (! $user) {
            // Auto-create fallback expedition account
            $user = User::updateOrCreate(
                ['email' => 'jne@ruanglemari.com'],
                [
                    'name' => 'JNE Express Officer',
                    'password' => Hash::make('password123'),
                    'player_tag' => 'jne',
                    'is_admin' => false,
                    'is_expedition' => true,
                    'courier_code' => 'jne',
                    'store_name' => 'JNE Express Logistics',
                ]
            );
        }

        Auth::guard('expedition')->login($user);
        $request->session()->regenerate();

        return redirect()->route('expedition.dashboard', ['courier' => $user->courier_code])
            ->with('success', '⚡ Berhasil masuk instan sebagai Ekspedisi: '.$user->name.'!');
    }

    /**
     * Logout User (Customer / Seller) — hanya guard 'web'
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Logout Admin — hanya guard 'admin'
     */
    public function adminLogout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Sesi Administrator berhasil diakhiri.');
    }

    /**
     * Logout Ekspedisi — hanya guard 'expedition'
     */
    public function expeditionLogout(Request $request): RedirectResponse
    {
        Auth::guard('expedition')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('expedition.login')->with('success', 'Sesi Ekspedisi berhasil diakhiri.');
    }
}
