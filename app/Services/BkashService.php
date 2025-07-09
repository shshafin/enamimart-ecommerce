<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\BusinessSetting;

class BkashService
{
    protected $base_url;

    public function __construct()
    {
        $sandbox = (bool) BusinessSetting::where('type', 'bkash_sandbox')->value('value');
        $this->base_url = $sandbox
            ? 'https://checkout.sandbox.bka.sh/v1.2.0-beta'
            : 'https://checkout.pay.bka.sh/v1.2.0-beta';
    }

    public function getToken()
    {
        $url = $this->base_url . '/checkout/token/grant';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'username' => env('BKASH_CHECKOUT_USER_NAME'),
            'password' => env('BKASH_CHECKOUT_PASSWORD'),
        ])->post($url, [
            'app_key' => env('BKASH_CHECKOUT_APP_KEY'),
            'app_secret' => env('BKASH_CHECKOUT_APP_SECRET'),
        ]);

        if ($response->successful()) {
            return $response->json()['id_token'] ?? null;
        }

        return null;
    }

    public function createPayment($amount, $invoice)
    {
        $token = $this->getToken();

        if (!$token) {
            return null;
        }

        $url = $this->base_url . '/checkout/payment/create';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'authorization' => $token,
            'x-app-key' => env('BKASH_CHECKOUT_APP_KEY'),
        ])->post($url, [
            'mode' => '0011',
            'payerReference' => 'user' . rand(1000, 9999),
            'callbackURL' => route('bkash.callback'),
            'amount' => (string)$amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => (string)$invoice,
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }
}
