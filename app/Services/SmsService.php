<?php

namespace App\Services;

use App\Models\SmsLog;

class SmsService
{
    /**
     * Send SMS through Semaphore API + update SMS log
     */
    public function send($number, $message, SmsLog $log = null)
    {
        $payload = [
            'apikey'     => env('SEMAPHORE_API_KEY'),         // ✔ CORRECT
            'number'     => $number,
            'message'    => $message,
            'sendername' => env('SEMAPHORE_SENDER', 'SEMAPHORE'),   // ✔ DEFAULT
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.semaphore.co/api/v4/messages");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $error    = curl_error($ch);

        curl_close($ch);

        // Decode API response
        $result = json_decode($response, true);

        /**
         * Update SMS Log Status
         */
        if ($log) {
            if ($error || (isset($result['error']) && $result['error'])) {
                $log->update([
                    'status'     => 'failed',
                    'api_result' => $response ?: $error,
                ]);
            } else {
                $log->update([
                    'status'     => 'sent',
                    'api_result' => $response,
                ]);
            }
        }

        return $response;
    }
}
