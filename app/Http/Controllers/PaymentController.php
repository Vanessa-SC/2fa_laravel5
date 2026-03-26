<?php

namespace App\Http\Controllers;

use App\Services\PaymentAuthLogger;
use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;

class PaymentController extends Controller
{
    protected $google2fa;
    protected $logger;

    public function __construct(Request $request)
    {
        $this->google2fa = new Google2FA();
        $this->logger    = new PaymentAuthLogger($request);
    }

    // Mostrar formulario de pago (incluye campo para código 2FA)
    public function showPaymentForm(Request $request)
    {
        $user = $request->user();

        return view('payments.confirm', [
            'requires2fa' => $user->google2fa_enabled,
        ]);
    }

    // Procesar el pago
    public function processPayment(Request $request)
    {
        $user = $request->user();

        // Validar datos del pago + código 2FA si está habilitado
        $rules = [
            'amount' => 'required|numeric|min:1',
            'recipient' => 'required|string',
        ];

        if ($user->google2fa_enabled) {
            $rules['otp_code'] = 'required|digits:6';
        }

        $request->validate($rules);

        // Verificar código 2FA antes de procesar
        if ($user->google2fa_enabled) {

            if ($user->google2fa_last_used_token === $request->otp_code) {
                $this->logger->logFailed($user->id);
                return back()->withErrors(['otp_code' => 'Este código ya fue utilizado.']);
            }

            // verifyKeyNewer recibe el último timestamp usado
            // retorna false si es inválido, o el nuevo timestamp si es válido
            $newTimestamp = $this->google2fa->verifyKeyNewer(
                $user->google2fa_secret,
                $request->otp_code,
                $user->google2fa_ts,  // último timestamp registrado
                0
            );

            if ($newTimestamp === false) {
                $this->logger->logFailed($user->id);
                return back()
                    ->withInput()
                    ->withErrors(['otp_code' => 'Código inválido o ya utilizado.']);
            }

            // Después de validar exitosamente
            $user->update([
                'google2fa_last_used_token' => $request->otp_code,
                'google2fa_ts' => $newTimestamp,
            ]);
            $this->logger->logSuccess($user->id);
        }

        // ✅ Código válido — procesar el pago aquí
        // Payment::create([...]);

        return redirect()->route('home')->with('success', 'Pago autorizado correctamente.');
    }

    public function backWithSuccess()
    {
        return redirect()->route('home')->with('success', 'Pago autorizado correctamente.');
    }
}
