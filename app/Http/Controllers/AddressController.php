<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Address;
use App\Models\Cart;
use App\User;
use Auth;
use Session;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Str;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $address = new Address;
        if($request->has('customer_id')){
            $address->user_id = $request->customer_id;
        }
        else{
            $address->user_id = Auth::user()->id;
        }
        $address->address = $request->address;
        $address->country = $request->country;
        $address->city = $request->city;
        $address->longitude = $request->longitude;
        $address->latitude = $request->latitude;
        $address->postal_code = $request->postal_code;
        $address->phone = $request->phone;
        $address->save();

        return back();
    }
    public function address_store(Request $request){
        if(empty(Auth::user())){
            $user = User::where('phone',$request->phone)->first();
            if($user){
                auth()->login($user, true);
                if(session('temp_user_id') != null){
                    Cart::where('temp_user_id', session('temp_user_id'))
                            ->update([
                                'user_id' => $user->id,
                                'temp_user_id' => null
                    ]);
        
                    Session::forget('temp_user_id');
                }
            }else{
                $user = new User();
                $user->name = $request->name;
                $user->phone = $request->phone;
                $user->email_verified_at = Carbon::now()->toDateTimeString();
                $user->password = $random = Str::random(6);;
                $user->save();
                if(session('temp_user_id') != null){
                    Cart::where('temp_user_id', session('temp_user_id'))
                            ->update([
                                'user_id' => $user->id,
                                'temp_user_id' => null
                    ]);
        
                    Session::forget('temp_user_id');
                    auth()->login($user, true);
                }
                
            }
            
        }else{
            $user = Auth::user();
            if(session('temp_user_id') != null){
                Cart::where('temp_user_id', session('temp_user_id'))
                        ->update([
                            'user_id' => $user->id,
                            'temp_user_id' => null
                ]);
    
                Session::forget('temp_user_id');
            }
        }
        
        

        $address = new Address;
        if($request->has('customer_id')){
            $address->user_id = $request->customer_id;
        }
        else{
            $address->user_id = $user->id;
        }
        $address->address = $request->address;
        $address->country = $request->country;
        $address->city = $request->city;
        $address->longitude = $request->longitude;
        $address->latitude = $request->latitude;
        // $address->postal_code = $request->postal_code;
        $address->phone = $request->phone;
        $address->save();

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['address_data'] = Address::findOrFail($id);
        
        $returnHTML = view('frontend.user.address.edit_address_modal', $data)->render();
        return response()->json(array('data' => $data, 'html'=>$returnHTML));
//        return ;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $address = Address::findOrFail($id);
        
        $address->address = $request->address;
        $address->country = $request->country;
        $address->city = $request->city;
        $address->longitude = $request->longitude;
        $address->latitude = $request->latitude;
        $address->postal_code = $request->postal_code;
        $address->phone = $request->phone;
        $address->save();

        flash(translate('Address info updated successfully'))->warning();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $address = Address::findOrFail($id);
        if(!$address->set_default){
            $address->delete();
            return back();
        }
        flash(translate('Default address can not be deleted'))->warning();
        return back();
    }

    public function set_default($id){
        foreach (Auth::user()->addresses as $key => $address) {
            $address->set_default = 0;
            $address->save();
        }
        $address = Address::findOrFail($id);
        $address->set_default = 1;
        $address->save();

        return back();
    }
    function sendSingleMessage($number, $message, $device = 0, $schedule = null, $isMMS = false, $attachments = null, $prioritize = false)
    {
        $url = SERVER . "/services/send.php";
        $postData = array(
            'number' => $number,
            'message' => $message,
            'schedule' => $schedule,
            'key' => API_KEY,
            'devices' => $device,
            'type' => $isMMS ? "mms" : "sms",
            'attachments' => $attachments,
            'prioritize' => $prioritize ? 1 : 0
        );
        return $this->sendRequest($url, $postData)["messages"][0];
    }

    function sendRequest($url, $postData)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        if (curl_errno($ch)) {
            throw new Exception(curl_error($ch));
        }
        curl_close($ch);
        if ($httpCode == 200) {
            $json = json_decode($response, true);
            if ($json == false) {
                if (empty($response)) {
                    throw new Exception("Missing data in request. Please provide all the required information to send messages.");
                } else {
                    throw new Exception($response);
                }
            } else {
                if ($json["success"]) {
                    return $json["data"];
                } else {
                    throw new Exception($json["error"]["message"]);
                }
            }
        } else {
            throw new Exception("HTTP Error Code : {$httpCode}");
        }
    }
}
