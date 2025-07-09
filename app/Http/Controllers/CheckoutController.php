<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use App\Utility\PayfastUtility;
use Illuminate\Http\Request;
use Auth;
use App\Category;
use App\Cart;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\InstamojoController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\PublicSslCommerzPaymentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaytmController;
use App\Order;
use App\Coupon;
use App\CouponUsage;
use App\Address;
use App\CombinedOrder;
use App\Models\Wallet;
use App\Models\WalletHistory;
use App\User;
use App\Utility\PayhereUtility;
use App\Utility\NotificationUtility;
use App\Models\PurchaseRecord;
use App\Http\Controllers\BkashController;

class CheckoutController extends Controller
{

    public function __construct()
    {
        //
    }

public function checkout(Request $request)
{

    //dd($request);
    $final_payment_option = (trim($request->payment_option));

    if ($request->payment_option != null) {
        $purchase_record_id = (new OrderController)->store($request);

        if ($purchase_record_id === null) {
            dd('No Purchase Record ID returned from OrderController');
        }

        $record = \App\Models\PurchaseRecord::find($purchase_record_id);
        if (!$record) {
            dd('Purchase record not found in DB');
        }

        $combined_order_id = $record->combined_order_id;

        if (!$combined_order_id) {
            dd('No Combined Order ID');
        }

        if ($request->payment_option == 'bkash') {
            $bkash = new \App\Http\Controllers\BkashController;
            return $bkash->createPayment($combined_order_id);
        }

        flash('Selected payment method is not supported')->warning();
    } else {
        dd('Unsupported Payment Method');
    }
}


    //redirects to this method after a successfull checkout
    public function checkout_done($combined_order_id, $payment)
    {
        $combined_order = CombinedOrder::findOrFail($combined_order_id);

        foreach ($combined_order->orders as $key => $order) {
            $order = Order::findOrFail($order->id);
            $order->payment_status = 'paid';
            $order->payment_details = $payment;
            $order->save();

            calculateCommissionAffilationClubPoint($order);
        }

        Session::put('combined_order_id', $combined_order_id);
        return redirect()->route('order_confirmed');
    }

    public function guest_checkout_shipping_info(){
        // dd(session()->get('temp_user_id'));
        $carts = Cart::where('temp_user_id', session()->get('temp_user_id'))->get();
        // dd( $carts);
        if ($carts && count($carts) > 0) {
            $categories = Category::all();
            return view('frontend.guest_shipping_info', compact('categories', 'carts'));
        }
        flash(translate('Your cart is empty'))->success();
        return back();
    }

    public function get_shipping_info(Request $request)
    {
        $carts = Cart::where('user_id', Auth::user()->id)->get();
//        if (Session::has('cart') && count(Session::get('cart')) > 0) {
        if ($carts && count($carts) > 0) {
            $categories = Category::all();
            return view('frontend.shipping_info', compact('categories', 'carts'));
        }
        flash(translate('Your cart is empty'))->success();
        return back();
    }

    public function store_shipping_info(Request $request)
    {
        if ($request->address_id == null) {
            flash(translate("Please add shipping address"))->warning();
            return back();
        }

        $carts = Cart::where('user_id', Auth::user()->id)->get();

        foreach ($carts as $key => $cartItem) {
            $cartItem->address_id = $request->address_id;
            $cartItem->save();
        }

        return view('frontend.delivery_info', compact('carts'));
        // return view('frontend.payment_select', compact('total'));
    }

   public function store_delivery_info(Request $request)
{
    $carts = Cart::where('user_id', Auth::id())->get();

    if ($carts->isEmpty()) {
        flash(translate('Your cart is empty'))->warning();
        return redirect()->route('home');
    }

    $shipping_info = Address::find($carts[0]['address_id']);
    $total = 0;
    $tax = 0;
    $shipping = 0;
    $subtotal = 0;

    foreach ($carts as $key => $cartItem) {
        $product = \App\Product::find($cartItem['product_id']);
        $tax += $cartItem['tax'] * $cartItem['quantity'];
        $subtotal += $cartItem['price'] * $cartItem['quantity'];

        if ($request['shipping_type_' . $product->user_id] == 'pickup_point') {
            $cartItem['shipping_type'] = 'pickup_point';
            $cartItem['pickup_point'] = $request['pickup_point_id_' . $product->user_id];
        } else {
            $cartItem['shipping_type'] = 'home_delivery';
        }

        $cartItem['shipping_cost'] = 0;
        if ($cartItem['shipping_type'] == 'home_delivery') {
            $cartItem['shipping_cost'] = getShippingCost($carts, $key);
        }

        $shipping_cost_data = json_decode($cartItem['shipping_cost'], true);
        if (is_array($shipping_cost_data)) {
            foreach ($shipping_cost_data as $region => $val) {
                $cartItem['shipping_cost'] = ($shipping_info['city'] == $region) ? (double) $val : 0;
            }
        } elseif (!$cartItem['shipping_cost']) {
            $cartItem['shipping_cost'] = 0;
        }

        $shipping += $cartItem['shipping_cost'];
        $cartItem->save();
    }

    $total = $subtotal + $tax + $shipping;

    $combined_order = new CombinedOrder();
    $combined_order->user_id = Auth::id();
    $combined_order->shipping_address = json_encode($shipping_info);
    $combined_order->grand_total = $total;
    $combined_order->save();

    $purchase_record = PurchaseRecord::create([
        'user_id' => Auth::id(),
        'combined_order_id' => $combined_order->id,
        'payment_type' => 'cart_payment',
    ]);

    // if ($request->payment_method === 'bkash') {
    //     return app(\App\Http\Controllers\BkashController::class)->createPayment($combined_order->id);
    // }

    return view('frontend.payment_select', [
        'carts' => $carts,
        'shipping_info' => $shipping_info,
        'total' => $total,
        'purchase_record_id' => $purchase_record->id,
    ]);
}



    public function apply_coupon_code(Request $request)
    {
        $coupon = Coupon::where('code', $request->code)->first();
        $response_message = array();

        if ($coupon != null) {
            if (strtotime(date('d-m-Y')) >= $coupon->start_date && strtotime(date('d-m-Y')) <= $coupon->end_date) {
                if (CouponUsage::where('user_id', Auth::user()->id)->where('coupon_id', $coupon->id)->first() == null) {
                    $coupon_details = json_decode($coupon->details);

                    $carts = Cart::where('user_id', Auth::user()->id)
                                    ->where('owner_id', $coupon->user_id)
                                    ->get();

                    if ($coupon->type == 'cart_base') {
                        $subtotal = 0;
                        $tax = 0;
                        $shipping = 0;
                        foreach ($carts as $key => $cartItem) {
                            $subtotal += $cartItem['price'] * $cartItem['quantity'];
                            $tax += $cartItem['tax'] * $cartItem['quantity'];
                            $shipping += $cartItem['shipping_cost'];
                        }
                        $sum = $subtotal + $tax + $shipping;

                        if ($sum >= $coupon_details->min_buy) {
                            if ($coupon->discount_type == 'percent') {
                                $coupon_discount = ($sum * $coupon->discount) / 100;
                                if ($coupon_discount > $coupon_details->max_discount) {
                                    $coupon_discount = $coupon_details->max_discount;
                                }
                            } elseif ($coupon->discount_type == 'amount') {
                                $coupon_discount = $coupon->discount;
                            }

                        }
                    } elseif ($coupon->type == 'product_base') {
                        $coupon_discount = 0;
                        foreach ($carts as $key => $cartItem) {
                            foreach ($coupon_details as $key => $coupon_detail) {
                                if ($coupon_detail->product_id == $cartItem['product_id']) {
                                    if ($coupon->discount_type == 'percent') {
                                        $coupon_discount += ($cartItem['price'] * $coupon->discount / 100) * $cartItem['quantity'];
                                    } elseif ($coupon->discount_type == 'amount') {
                                        $coupon_discount += $coupon->discount * $cartItem['quantity'];
                                    }
                                }
                            }
                        }
                    }

                    Cart::where('user_id', Auth::user()->id)
                            ->where('owner_id', $coupon->user_id)
                            ->update(
                                    [
                                        'discount' => $coupon_discount / count($carts),
                                        'coupon_code' => $request->code,
                                        'coupon_applied' => 1
                                    ]
                    );

                    $response_message['response'] = 'success';
                    $response_message['message'] = translate('Coupon has been applied');
                } else {
                    $response_message['response'] = 'warning';
                    $response_message['message'] = translate('You already used this coupon!');
                }
            } else {
                $response_message['response'] = 'warning';
                $response_message['message'] = translate('Coupon expired!');
            }
        } else {
            $response_message['response'] = 'danger';
            $response_message['message'] = translate('Invalid coupon!');
        }

        $carts = Cart::where('user_id', Auth::user()->id)
                ->get();
        $shipping_info = Address::where('id', $carts[0]['address_id'])->first();

        $returnHTML = view('frontend.partials.cart_summary', compact('coupon', 'carts', 'shipping_info'))->render();
        return response()->json(array('response_message' => $response_message, 'html'=>$returnHTML));
    }

    public function remove_coupon_code(Request $request)
    {
        Cart::where('user_id', Auth::user()->id)
                ->update(
                        [
                            'discount' => 0.00,
                            'coupon_code' => '',
                            'coupon_applied' => 0
                        ]
        );

        $coupon = Coupon::where('code', $request->code)->first();
        $carts = Cart::where('user_id', Auth::user()->id)
                ->get();

        $shipping_info = Address::where('id', $carts[0]['address_id'])->first();

        return view('frontend.partials.cart_summary', compact('coupon', 'carts', 'shipping_info'));
    }

    public function apply_club_point(Request $request) {
        if (addon_is_activated('club_point')){

            $point = $request->point;

            if(Auth::user()->point_balance >= $point) {
                $request->session()->put('club_point', $point);
                flash(translate('Point has been redeemed'))->success();
            }
            else {
                flash(translate('Invalid point!'))->warning();
            }
        }
        return back();
    }

    public function remove_club_point(Request $request) {
        $request->session()->forget('club_point');
        return back();
    }

public function order_confirmed(Request $request)
{
     $order_id = $request->input('order_id');

    if (!$order_id) {
        dd(404, 'Order ID not provided');
    }

    $combined_order = CombinedOrder::findOrFail($order_id);

    // Clear user's cart
    Cart::where('user_id', $combined_order->user_id)->delete();

    $user = $combined_order->user;

    // Wallet bonus: Check if already credited
        WalletHistory::create([
            'user_id'     => $user->id,
            'old_balance' => $user->balance,
            'credit'      => 100,
            'debit'       => 0,
            'balance'     => $user->balance + 100,
            'type'        => 'sendBalance'
        ]);

        $user->increment('balance', 100);
    

    // Send notifications
    foreach ($combined_order->orders as $order) {
        NotificationUtility::sendOrderPlacedNotification($order);
    }

    return view('frontend.order_confirmed', compact('combined_order'));
}


        // public function order_confirmed_bkash(Request $request)
        // {
        //     //$order_id = $request->query('order_id');
        //     return redirect()->route('home')->with('message', 'Order confirmation for BKash payment.');
        // }

}
