<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;

class TwoFactorController extends Controller
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    // Mostrar QR para activar 2FA
    public function setup(Request $request)
    {
        $user = $request->user();

        // Generar secret si no tiene uno
        if (!$user->google2fa_secret) {
            $user->google2fa_secret = $this->google2fa->generateSecretKey(32);
            $user->save();
        }

        $qrCodeUrl = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('auth.2fa.setup', compact('qrCodeUrl', 'user'));
    }

    // Activar 2FA confirmando el código
    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric',
        ]);

        $user = $request->user();

        $valid = $this->google2fa->verifyKey(
            $user->google2fa_secret,
            $request->code
        );

        if (!$valid) {
            return back()->withErrors(['code' => 'Código inválido. Intenta de nuevo.']);
        }

        // Marcar 2FA como activado (puedes agregar columna `google2fa_enabled`)
        session(['2fa_verified' => true]);

        $user->google2fa_enabled = true;
        $user->save();

        return redirect()->route('home')->with('success', '2FA activado correctamente.');
    }

    // Desactivar
    public function disable(Request $request)
    {
        $request->user()->update([
            'google2fa_enabled' => false,
            'google2fa_secret' => null, // opcional: limpiar el secret
        ]);

        return redirect()->back()->with('success', '2FA desactivado.');
    }
    // Mostrar formulario de verificación (login)
    public function showVerify()
    {
        return view('auth.2fa.verify');
    }

    // Verificar código al hacer login
    public function verify(Request $request)
    {
        $request->validate([
            'one_time_password' => 'required|numeric',
        ]);

        // El middleware maneja la verificación automáticamente
        return redirect()->intended('/home');
    }
}
