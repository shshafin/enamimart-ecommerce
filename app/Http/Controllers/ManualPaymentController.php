<?php

namespace App\Http\Controllers;

use App\CombinedOrder;
use App\Models\Order;
use Illuminate\Http\Request;
use Auth;
use Session;
use App\Models\PaymentInfo;

class ManualPaymentController extends Controller
{
    public function save_nagad_payment(Request $request){
        (new OrderController)->store($request);
        $payment =new PaymentInfo();
        $payment->customer_id = Auth::user()->id;
        $payment->payment_number = $request->payment_number;
        $payment->payment_trxid = $request->payment_trxid;
        $payment->save();
        $combined_order_id = Session::get('combined_order_id');
        $combined_order = CombinedOrder::findOrFail($combined_order_id);

        foreach ($combined_order->orders as $key => $order) {
            $order = Order::findOrFail($order->id);
            $order->payment_type = 'nagad';
            $order->payment_status = 'paid';
            $order->delivery_status = 'confirmed';
            $order->save();
            $payment_info = paymentInfo::find($payment->id);
            $payment_info->order_id = $order->id;
            $payment_info->update();
        }
        Session::put('combined_order_id', $combined_order_id);
        return redirect()->route('order_confirmed');
    }
    public function save_rocket_payment(Request $request){
        (new OrderController)->store($request);
        $payment =new paymentInfo();
        $payment->customer_id = Auth::user()->id;
        $payment->payment_number = $request->payment_number;
        $payment->payment_trxid = $request->payment_trxid;
        $payment->save();
        $combined_order_id = Session::get('combined_order_id');
        $combined_order = CombinedOrder::findOrFail($combined_order_id);

        foreach ($combined_order->orders as $key => $order) {
            $order = Order::findOrFail($order->id);
            $order->payment_type = 'rocket';
            $order->payment_status = 'processing';
            $order->save();
            $payment_info = paymentInfo::find($payment->id);
            $payment_info->order_id = $order->id;
            $payment_info->update();
        }
        Session::put('combined_order_id', $combined_order_id);
        return redirect()->route('order_confirmed');
    }
}
