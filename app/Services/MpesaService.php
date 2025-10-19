<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MpesaService
{
    private $consumerKey;
    private $consumerSecret;
    private $baseUrl;
    private $shortcode;
    private $passkey;
    private $callbackUrl;

    public function __construct()
    {
        $this->consumerKey = env('MPESA_CONSUMER_KEY', 'leGPazaocNegAI4PyYreLT2xjP4puSkwDGGr6EoM4dNZ1WnP');
        $this->consumerSecret = env('MPESA_CONSUMER_SECRET', 'Agej4f5GxbrQxuKWM82xtHxXNs8LaqLDvr07KXknNJZXZO64A3GnOkpZBF2mBIIn');
        $this->baseUrl = env('MPESA_BASE_URL', 'https://sandbox.safaricom.co.ke');
        $this->shortcode = env('MPESA_SHORTCODE', '174379'); // Test shortcode
        $this->passkey = env('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'); // Sandbox passkey
        $this->callbackUrl = env('MPESA_CALLBACK_URL', url('/mpesa/callback'));
    }

    /**
     * Get access token for M-Pesa API
     */
    public function getAccessToken()
    {
        try {
            $url = $this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials';
            
            $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
                ->get($url);

            if ($response->successful()) {
                $data = $response->json();
                return $data['access_token'];
            }

            Log::error('M-Pesa Access Token Error: ' . $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error('M-Pesa Access Token Exception: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Initiate STK Push for payment
     */
    public function stkPush($phone, $amount, $accountReference, $transactionDesc)
    {
        try {
            $accessToken = $this->getAccessToken();
            
            if (!$accessToken) {
                throw new \Exception('Failed to get access token');
            }

            $timestamp = date('YmdHis');
            $password = base64_encode($this->shortcode . $this->passkey . $timestamp);

            // Format phone number (remove + and ensure 254 format)
            $formattedPhone = $this->formatPhoneNumber($phone);

            $payload = [
                'BusinessShortCode' => $this->shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $formattedPhone,
                'PartyB' => $this->shortcode,
                'PhoneNumber' => $formattedPhone,
                'CallBackURL' => $this->callbackUrl,
                'AccountReference' => $accountReference,
                'TransactionDesc' => $transactionDesc
            ];

            $url = $this->baseUrl . '/mpesa/stkpush/v1/processrequest';

            $response = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, $payload);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['ResponseCode']) && $responseData['ResponseCode'] == '0') {
                Log::info('M-Pesa STK Push initiated: ' . json_encode($responseData));
                return [
                    'success' => true,
                    'checkout_request_id' => $responseData['CheckoutRequestID'],
                    'response_code' => $responseData['ResponseCode'],
                    'response_description' => $responseData['ResponseDescription'],
                    'customer_message' => $responseData['CustomerMessage']
                ];
            } else {
                Log::error('M-Pesa STK Push Error: ' . json_encode($responseData));
                return [
                    'success' => false,
                    'error' => $responseData['errorMessage'] ?? $responseData['ResponseDescription'] ?? 'Unknown error'
                ];
            }

        } catch (\Exception $e) {
            Log::error('M-Pesa STK Push Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Check transaction status
     */
    public function checkTransactionStatus($checkoutRequestId)
    {
        try {
            $accessToken = $this->getAccessToken();
            
            if (!$accessToken) {
                throw new \Exception('Failed to get access token');
            }

            $timestamp = date('YmdHis');
            $password = base64_encode($this->shortcode . $this->passkey . $timestamp);

            $payload = [
                'BusinessShortCode' => $this->shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'CheckoutRequestID' => $checkoutRequestId
            ];

            $url = $this->baseUrl . '/mpesa/stkpushquery/v1/query';

            $response = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($url, $payload);

            $responseData = $response->json();

            if ($response->successful()) {
                return [
                    'success' => true,
                    'result_code' => $responseData['ResultCode'] ?? null,
                    'result_desc' => $responseData['ResultDesc'] ?? null,
                    'data' => $responseData
                ];
            } else {
                Log::error('M-Pesa Transaction Status Error: ' . json_encode($responseData));
                return [
                    'success' => false,
                    'error' => $responseData['errorMessage'] ?? 'Unknown error'
                ];
            }

        } catch (\Exception $e) {
            Log::error('M-Pesa Transaction Status Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number for M-Pesa
     */
    private function formatPhoneNumber($phone)
    {
        // Remove any non-digit characters
        $phone = preg_replace('/\D/', '', $phone);
        
        // If starts with 0, replace with 254
        if (substr($phone, 0, 1) === '0') {
            $phone = '254' . substr($phone, 1);
        }
        
        // If starts with +254, remove the +
        if (substr($phone, 0, 4) === '+254') {
            $phone = substr($phone, 1);
        }
        
        // Ensure it's exactly 12 digits
        if (strlen($phone) === 12 && substr($phone, 0, 3) === '254') {
            return $phone;
        }
        
        throw new \Exception('Invalid phone number format: ' . $phone);
    }

    /**
     * Validate M-Pesa credentials
     */
    public function validateCredentials()
    {
        try {
            $token = $this->getAccessToken();
            return !empty($token);
        } catch (\Exception $e) {
            Log::error('M-Pesa Credentials Validation Error: ' . $e->getMessage());
            return false;
        }
    }
}