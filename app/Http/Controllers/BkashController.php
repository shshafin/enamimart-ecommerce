<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\CustomerPackage;
use App\SellerPackage;
use App\CombinedOrder;
use App\BusinessSetting;
use App\Seller;
use Session;

class BkashController extends Controller
{
    private $base_url;

    public function __construct()
    {
        if (get_setting('bkash_sandbox', 0)) {
            $this->base_url = "https://tokenized.sandbox.bka.sh/v1.2.0-beta/";
        } else {
            $this->base_url = "https://tokenized.pay.bka.sh/v1.2.0-beta/";
        }
    }

    public function getAccessToken()
    {
        \Log::info('getAccessToken called');
        // Step 1: Check cache first
        if (cache()->has('bkash_access_token')) {
            return cache()->get('bkash_access_token');
        }

        // Step 2: Token request only if not cached
        $url = "https://tokenized.pay.bka.sh/v1.2.0-beta/tokenized/checkout/token/grant";
        $payload = json_encode([
            'app_key' => env('BKASH_CHECKOUT_APP_KEY'),
            'app_secret' => env('BKASH_CHECKOUT_APP_SECRET'),
        ]);

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'username: ' . env('BKASH_CHECKOUT_USER_NAME'),
            'password: ' . env('BKASH_CHECKOUT_PASSWORD'),
        ];

        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT => 10,
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);

        if ($response === false) {
            throw new \Exception("Curl error: $curlError");
        }

        if ($httpCode === 429) {
            throw new \Exception("Rate limit hit (HTTP 429): Please reduce token requests.");
        }

        $data = json_decode($response, true);
        if (!isset($data['id_token'])) {
            throw new \Exception("Invalid response: " . $response);
        }

        // Step 3: Cache the token for 55 minutes (or duration bKash recommends)
        cache()->put('bkash_access_token', $data['id_token'], now()->addMinutes(55));

        return $data['id_token'];
    }




    public function bkash_token()
    {
        $header = [
            'Content-Type:application/json',
            'username:' . env('BKASH_CHECKOUT_USER_NAME'),
            'password:' . env('BKASH_CHECKOUT_PASSWORD')
        ];

        $body_data = [
            'app_key' => env('BKASH_CHECKOUT_APP_KEY'),
            'app_secret' => env('BKASH_CHECKOUT_APP_SECRET')
        ];
        $body_data_json = json_encode($body_data);

        $response = $this->curlWithBody('tokenized/checkout/token/grant', 'POST', $header, $body_data_json);
        $responseData = json_decode($response, true);

        if (isset($responseData['id_token'])) {
            return $responseData['id_token'];
        } else {
            Log::error('bKash Token Request Failed', ['response' => $responseData]);
            $combined_order_id = Session::get('combined_order_id');
            return response()->view('frontend.order_confirmed', ['combined_order' => $combined_order])
                ->header('Refresh', '5;url=' . route('home'));
        }
    }

    private function add_styles($message, $link_text = 'Try again', $route = 'home', $status = 'error')
    {
        $styles = [
            'error' => [
                'background' => '#ffecec',
                'color' => '#d8000c',
                'border' => '#f5c2c2'
            ],
            'success' => [
                'background' => '#e6ffed',
                'color' => '#2e7d32',
                'border' => '#a5d6a7'
            ],
            'info' => [
                'background' => '#e7f3fe',
                'color' => '#31708f',
                'border' => '#bce8f1'
            ]
        ];

        $style = $styles[$status] ?? $styles['error'];
        $url = route($route);

        echo '
        <div style="
            background:' . $style['background'] . ';
            color:' . $style['color'] . ';
            padding:15px;
            border:1px solid ' . $style['border'] . ';
            border-radius:5px;
            font-family:sans-serif;
            margin:20px 0;
            text-align:center;">
            ' . htmlspecialchars($message) . ' —
            <a href="' . $url . '" style="color:#0056b3; text-decoration:underline; font-weight:bold;">' . $link_text . '</a>
        </div>';
    }



    public function callback()
    {

        $allRequest = $_GET;

        if (isset($allRequest['status']) && $allRequest['status'] == 'failure') {

            //$this->add_styles($allRequest['status'], 'Try again(Failure)', 'home', 'error');
            return redirect()->route('home')->with('error', 'Try again Server Error');
        } else if (isset($allRequest['status']) && $allRequest['status'] == 'cancel') {

            //$this->add_styles($allRequest['status'], 'Try again(Cancelled)', 'home', 'error');
            return redirect()->route('home')->with('error', 'Try again Payment Cancelled');

        } else {
            $response = $this->executePayment($allRequest['paymentID']);
            $arr = json_decode($response, true);

            if (is_array($arr) && array_key_exists("statusCode", $arr) && $arr['statusCode'] != '0000') {

                //$this->add_styles($arr['statusMessage'], 'Try again Error Status Code', 'home', 'error');
                return redirect()->route('home')->with('error', 'Try again Server Error');
                // die();

            } else if (is_array($arr) && array_key_exists("message", $arr)) {
                // if execute api failed to response
                sleep(1);
                $query = $this->queryPayment($allRequest['paymentID']);
                return view('CheckoutURL.success')->with([
                    'response' => $query
                ]);
            }

            if (isset($allRequest['status']) && $allRequest['status'] == 'success') {
                $this->success($allRequest['paymentID']);
            } else {
                // payment failed: display message to customer
                set_alert('error', "Something went wrong!");
                //redirect(config('app.url'));
            }
            return redirect()->route('home')->with('success', 'Order has been placed successfully.');


            return redirect()->route('home')->with('error', 'Try again Server Error');
            // $this->add_styles($response, 'Try again Server Error', 'home', 'error');

        }
    }

    public function createPayment($combined_order_id)
    {
        // Resolve CombinedOrder model
        $combined_order = is_numeric($combined_order_id)
            ? \App\CombinedOrder::findOrFail($combined_order_id)
            : $combined_order_id;

        $amount = round($combined_order->grand_total);
        if (!$amount)
            dd('Amount Not Set');

        $accessToken = $this->getAccessToken();

        $headers = [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $accessToken,
            'X-APP-Key: ' . 'mTRPFJF5ESpPkZOCs1hrtTbXtc', // Keep this hardcoded or fetch from env
        ];

        $body = json_encode([
            'mode' => '0011',
            'payerReference' => uniqid(),
            'callbackURL' => config('app.url') . '/bkash/callback',
            'amount' => $amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => uniqid()
        ]);

        $response = $this->curlWithBody('tokenized/checkout/create', 'POST', $headers, $body);
        $responseData = json_decode($response, true);

        if (isset($responseData['bkashURL'])) {
            return redirect($responseData['bkashURL']);
        }

        return redirect()->route('home')->with('success', 'Order #' . $combined_order->id . ' has been placed successfully.');




    }


    public function executePayment($paymentID)
    {

        $header = $this->authHeaders();

        $body_data = array(
            'paymentID' => $paymentID
        );
        $body_data_json = json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/execute', 'POST', $header, $body_data_json);
        $responseData = json_decode($response, true); // Decode as an associative array

        if (isset($responseData['status']) && $responseData['status'] === 'success') {
            return $response; // Return the response if successful
        } else {
            // Handle the error scenario

        }
    }


    public function refund_request()
    {
        $this->load->view('welcome_message');
    }


    public function refundPayment()
    {

        $paymentID = $this->input->post('paymentID');
        $trxID = $this->input->post('trxID');
        $amount = $this->input->post('amount');
        $sku = "84jgbdjs";
        $reason = "test";
        $header = $this->authHeaders();

        $body_data = array(
            'paymentID' => $paymentID,
            'trxID' => $trxID,
            'amount' => $amount,
            'sku' => $sku,
            'reason' => $reason,
        );
        $body_data_json = json_encode($body_data);

        $response = $this->curlWithBody('/tokenized/checkout/payment/refund', 'POST', $header, $body_data_json);


        echo $response;
    }

    public function pay()
    {
        $amount = 0;
        if (Session::has('payment_type')) {
            if (Session::get('payment_type') == 'cart_payment') {
                $combined_order = CombinedOrder::findOrFail(Session::get('combined_order_id'));
                $amount = round($combined_order->grand_total);
            } elseif (Session::get('payment_type') == 'wallet_payment') {
                $amount = round(Session::get('payment_data')['amount']);
            } elseif (Session::get('payment_type') == 'customer_package_payment') {
                $customer_package = CustomerPackage::findOrFail(Session::get('payment_data')['customer_package_id']);
                $amount = round($customer_package->amount);
            } elseif (Session::get('payment_type') == 'seller_package_payment') {
                $seller_package = SellerPackage::findOrFail(Session::get('payment_data')['seller_package_id']);
                $amount = round($seller_package->amount);
            }
        }

        $request_data = array('app_key' => env('BKASH_CHECKOUT_APP_KEY'), 'app_secret' => env('BKASH_CHECKOUT_APP_SECRET'));

        $url = curl_init($this->base_url . 'checkout/token/grant');
        $request_data_json = json_encode($request_data);

        $header = array(
            'Content-Type:application/json',
            'username:' . env('BKASH_CHECKOUT_USER_NAME'),
            'password:' . env('BKASH_CHECKOUT_PASSWORD')
        );
        curl_setopt($url, CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url, CURLOPT_POSTFIELDS, $request_data_json);
        curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);

        $resultdata = curl_exec($url);

        curl_close($url);

        $token = json_decode($resultdata)->id_token;

        Session::put('bkash_token', $token);
        Session::put('payment_amount', $amount);

        return view('frontend.bkash.index');
    }

    public function checkout(Request $request)
    {
        $auth = Session::get('bkash_token');

        $requestbody = array(
            'amount' => Session::get('payment_amount'),
            'currency' => 'BDT',
            'intent' => 'sale'
        );
        $url = curl_init($this->base_url . 'checkout/payment/create');
        $requestbodyJson = json_encode($requestbody);

        $header = array(
            'Content-Type:application/json',
            'Authorization:' . $auth,
            'X-APP-Key:' . env('BKASH_CHECKOUT_APP_KEY')
        );

        curl_setopt($url, CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url, CURLOPT_POSTFIELDS, $requestbodyJson);
        curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($url, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        $resultdata = curl_exec($url);
        curl_close($url);

        return $resultdata;
    }

    public function excecute(Request $request)
    {
        $paymentID = $request->paymentID;
        $auth = Session::get('bkash_token');

        $url = curl_init($this->base_url . 'checkout/payment/execute/' . $paymentID);
        $header = array(
            'Content-Type:application/json',
            'Authorization:' . $auth,
            'X-APP-Key:' . env('BKASH_CHECKOUT_APP_KEY')
        );

        curl_setopt($url, CURLOPT_HTTPHEADER, $header);
        curl_setopt($url, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($url, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($url, CURLOPT_FOLLOWLOCATION, 1);
        $resultdata = curl_exec($url);
        curl_close($url);

        return $resultdata;
    }

    public function success($paymentID)
    {
        $payment_type = Session::get('payment_type');

        if ($payment_type == 'cart_payment') {
            $checkoutController = new CheckoutController;
            return $checkoutController->checkout_done(Session::get('combined_order_id'), $paymentID);
        }

        if ($payment_type == 'wallet_payment') {
            $walletController = new WalletController;
            return $walletController->wallet_payment_done(Session::get('payment_data'), $paymentID);
        }

        if ($payment_type == 'customer_package_payment') {
            $customer_package_controller = new CustomerPackageController;
            return $customer_package_controller->purchase_payment_done(Session::get('payment_data'), $paymentID);
        }
        if ($payment_type == 'seller_package_payment') {
            $seller_package_controller = new SellerPackageController;
            return $seller_package_controller->purchase_payment_done(Session::get('payment_data'), $paymentID);
        }
    }
    public function curlWithBody($url, $method, $header, $body_data_json)
    {
        $curl = curl_init($this->base_url . $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, $body_data_json);
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
        curl_setopt($curl, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        // Disable SSL verification for debugging only (remove in production)
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
            curl_close($curl);
            dd('Curl error: ' . $error_msg);
        }

        curl_close($curl);
        return $response;
    }


    public function authHeaders()
    {
        return array(
            'Content-Type:application/json',
            'Authorization:' . $this->bkash_token(),
            'X-APP-Key:' . config('bkash.checkout_app_key')
        );
    }
}
