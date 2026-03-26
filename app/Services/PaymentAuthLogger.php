<?php
// app/Services/PaymentAuthLogger.php
namespace App\Services;

use App\PaymentAuthLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentAuthLogger
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function getFailedAttempts(int $userId): int
    {
        // Contar intentos fallidos del día actual
        return PaymentAuthLog::where('user_id', $userId)
            ->where('status', 'failed')
            ->whereDate('attempted_at', today())
            ->count();
    }


    public function logSuccess(int $userId): void
    {

        $this->writeToDatabase($userId, 'success', 0);
        $this->writeToFile($userId, 'success', 0);
    }

    public function logFailed(int $userId): void
    {
        // Leer acumulado real desde DB antes de guardar
        $attempts = $this->getFailedAttempts($userId) + 1;

        $this->writeToDatabase($userId, 'failed', $attempts);
        $this->writeToFile($userId, 'failed', $attempts);
    }


    protected function writeToDatabase(int $userId, string $status, int $attempts): void
    {
        PaymentAuthLog::create([
            'user_id' => $userId,
            'status' => $status,
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
            'failed_attempts' => $attempts,
            'attempted_at' => now(),
        ]);
    }

    protected function writeToFile(int $userId, string $status, int $attempts): void
    {
        $message = sprintf(
            '[2FA Payment Auth] status=%s | user_id=%d | ip=%s | agent=%s | attempts=%d',
            strtoupper($status),
            $userId,
            $this->request->ip(),
            $this->request->userAgent(),
            $attempts
        );

        if ($status === 'success') {
            Log::channel('payment_auth')->info($message);
        } else {
            Log::channel('payment_auth')->warning($message);
        }
    }
}
