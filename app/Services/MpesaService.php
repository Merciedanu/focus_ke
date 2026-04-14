<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class MpesaService
{
    protected $consumerKey;
    protected $consumerSecret;
    protected $passkey;
    protected $shortcode;
    protected $baseUrl;
    protected $environment;

    public function __construct()
    {
        $this->environment = config('mpesa.environment', 'sandbox');
        $config = config('mpesa.' . $this->environment);

        $this->consumerKey = $config['consumer_key'];
        $this->consumerSecret = $config['consumer_secret'];
        $this->passkey = $config['passkey'];
        $this->shortcode = $config['shortcode'];
        $this->baseUrl = $config['base_url'];
    }

    /**
     * Generate OAuth Access Token
     */
    public function generateToken()
    {
        $cacheKey = 'mpesa_access_token';

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        $url = $this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials';

        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->get($url);

        if ($response->successful()) {
            $token = $response->json()['access_token'];
            $expiresIn = $response->json()['expires_in'] ?? 3600;
            Cache::put($cacheKey, $token, $expiresIn - 60);
            return $token;
        }

        Log::error('M-PESA Token Generation Failed', [
            'response' => $response->json()
        ]);

        return null;
    }

    /**
     * STK Push (Lipa Na M-PESA Online)
     */
    public function stkPush($phoneNumber, $amount, $accountReference, $transactionDesc, $callbackUrl = null)
    {
        $token = $this->generateToken();

        if (!$token) {
            return [
                'success' => false,
                'message' => 'Failed to generate access token'
            ];
        }

        // Format phone number to 254XXXXXXXXX
        $phoneNumber = $this->formatPhoneNumber($phoneNumber);

        $timestamp = $this->getTimestamp();
        $password = $this->generatePassword($timestamp);

        $url = $this->baseUrl . '/mpesa/stkpush/v1/processrequest';

        $payload = [
            'BusinessShortCode' => (int)$this->shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => 'CustomerPayBillOnline',
            'Amount' => (int)$amount,
            'PartyA' => $phoneNumber,
            'PartyB' => (int)$this->shortcode,
            'PhoneNumber' => $phoneNumber,
            'CallBackURL' => $callbackUrl ?? config('mpesa.' . $this->environment . '.callback_url'),
            'AccountReference' => $accountReference,
            'TransactionDesc' => $transactionDesc,
        ];

        $response = Http::withToken($token)
            ->post($url, $payload);

        $responseData = $response->json();

        Log::info('M-PESA STK Push Request', [
            'payload' => $payload,
            'response' => $responseData
        ]);

        if ($response->successful() && isset($responseData['ResponseCode']) && $responseData['ResponseCode'] == '0') {
            return [
                'success' => true,
                'message' => $responseData['CustomerMessage'],
                'checkout_request_id' => $responseData['CheckoutRequestID'],
                'merchant_request_id' => $responseData['MerchantRequestID'],
                'response_code' => $responseData['ResponseCode']
            ];
        }

        return [
            'success' => false,
            'message' => $responseData['errorMessage'] ?? 'STK Push failed',
            'response_code' => $responseData['ResponseCode'] ?? 'Unknown'
        ];
    }

    /**
     * Query STK Push Status
     */
    public function queryStatus($checkoutRequestId)
    {
        $token = $this->generateToken();

        if (!$token) {
            return [
                'success' => false,
                'message' => 'Failed to generate access token'
            ];
        }

        $timestamp = $this->getTimestamp();
        $password = $this->generatePassword($timestamp);

        $url = $this->baseUrl . '/mpesa/stkpushquery/v1/query';

        $payload = [
            'BusinessShortCode' => (int)$this->shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'CheckoutRequestID' => $checkoutRequestId
        ];

        $response = Http::withToken($token)
            ->post($url, $payload);

        $responseData = $response->json();

        Log::info('M-PESA Status Query', [
            'checkout_request_id' => $checkoutRequestId,
            'response' => $responseData
        ]);

        if ($response->successful()) {
            $resultCode = $responseData['ResultCode'] ?? null;

            if ($resultCode == '0') {
                return [
                    'success' => true,
                    'completed' => true,
                    'message' => $responseData['ResultDesc'] ?? 'Payment successful',
                    'mpesa_receipt_number' => $responseData['MpesaReceiptNumber'] ?? null,
                    'transaction_date' => $responseData['TransactionDate'] ?? null,
                ];
            } elseif ($resultCode == '1037') {
                return [
                    'success' => true,
                    'completed' => false,
                    'pending' => true,
                    'message' => 'Payment is being processed'
                ];
            } else {
                return [
                    'success' => false,
                    'completed' => false,
                    'message' => $responseData['ResultDesc'] ?? 'Payment failed',
                    'result_code' => $resultCode
                ];
            }
        }

        return [
            'success' => false,
            'message' => 'Failed to query payment status'
        ];
    }

    /**
     * Generate Password for STK Push
     */
    protected function generatePassword($timestamp)
    {
        $str = $this->shortcode . $this->passkey . $timestamp;
        return base64_encode($str);
    }

    /**
     * Get Current Timestamp
     */
    protected function getTimestamp()
    {
        return date('YmdHis');
    }

    /**
     * Format Phone Number to 254XXXXXXXXX
     */
    protected function formatPhoneNumber($phone)
    {
        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Remove leading 0 or +254
        if (substr($phone, 0, 1) == '0') {
            $phone = '254' . substr($phone, 1);
        } elseif (substr($phone, 0, 4) == '254') {
            $phone = $phone;
        } elseif (substr($phone, 0, 3) == '+254') {
            $phone = '254' . substr($phone, 4);
        }

        return $phone;
    }
}
