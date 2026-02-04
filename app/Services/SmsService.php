<?php

namespace App\Services;

use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;

class SmsService
{
    /**
     * Send SMS through Semaphore API + update SMS log
     */
    public function send($number, $message, SmsLog $log = null)
    {
        // Track attempts if column exists
        if ($log) {
            try {
                if (isset($log->attempts)) {
                    $log->increment('attempts');
                }
            } catch (\Throwable $e) {
                // ignore if column doesn't exist
            }
        }

        $payload = [
            'apikey'     => config('services.semaphore.api_key', env('SEMAPHORE_API_KEY')),
            'number'     => $number,
            'message'    => $message,
            'sendername' => config('services.semaphore.sender', env('SEMAPHORE_SENDER_NAME', 'EBMC')),
        ];

        try {
            $response = Http::timeout(10)
                ->retry(2, 500)
                ->asForm()
                ->post('https://api.semaphore.co/api/v4/messages', $payload);

            $rawBody = $response->body();
            $json = $response->json();

            // Semaphore usually returns an array of message objects on success
            $providerId = null;
            if (is_array($json) && isset($json[0]) && is_array($json[0])) {
                $providerId = $json[0]['message_id'] ?? $json[0]['id'] ?? null;
            }

            if ($log) {
                $update = [
                    'status'     => $response->successful() ? 'sent' : 'failed',
                    'api_result' => $rawBody,
                ];

                if ($providerId && array_key_exists('provider_message_id', $log->getAttributes())) {
                    $update['provider_message_id'] = $providerId;
                }

                if (!$response->successful()) {
                    if (array_key_exists('error_message', $log->getAttributes())) {
                        $update['error_message'] = $rawBody;
                    }
                } else {
                    if (array_key_exists('error_message', $log->getAttributes())) {
                        $update['error_message'] = null;
                    }
                }

                $log->update($update);
            }

            return $rawBody;

        } catch (\Throwable $e) {

            if ($log) {
                $update = [
                    'status'     => 'failed',
                    'api_result' => $e->getMessage(),
                ];

                if (array_key_exists('error_message', $log->getAttributes())) {
                    $update['error_message'] = $e->getMessage();
                }

                $log->update($update);
            }

            throw $e;
        }
    }
}
