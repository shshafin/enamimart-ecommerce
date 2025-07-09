<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Customer;
use App\Cart;
use App\BusinessSetting;
use App\OtpConfiguration;
use App\Http\Controllers\Controller;
use App\Http\Controllers\OTPVerificationController;
use App\Models\WalletHistory;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Cookie;
use Session;
use Nexmo;
use Twilio\Rest\Client;
use Auth;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            // 'email' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(array $data)
    {
            // if (addon_is_activated('otp_system')){
            if (filter_var($data['phone'], FILTER_VALIDATE_EMAIL)) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['phone'],
                    'password' => Hash::make($data['password']),
                    // 'verification_code' => rand(100000, 999999)
                ]);
            }else{
                $user = User::create([
                    'name' => $data['name'],
                    'phone' => $data['phone'],
                    'password' => Hash::make($data['password']),
                    // 'verification_code' => rand(100000, 999999)
                ]);
            }
                

                $customer = new Customer;
                $customer->user_id = $user->id;
                $customer->save();

                // $otpController->send_code($user);
            // }
        // }

        if(!empty($data['referred_by'])){
            $referred_by_user = User::where('referral_code', $data['referred_by'])->first();
            if($referred_by_user != null){
                $user->referred_by = $referred_by_user->id;
                $user->save();
                $referred_by_user->balance = $referred_by_user->balance + 50;
                $referred_by_user->update();

                $history = new WalletHistory();
                $history->user_id = $referred_by_user->id;
                $history->old_balance = $referred_by_user->balance-50;
                $history->credit = 50;
                $history->debit = 0;
                $history->balance =$referred_by_user->balance;
                $history->type = 'refferBonus';
                $history->save();
            }
        }
        
        if(session('temp_user_id') != null){
            Cart::where('temp_user_id', session('temp_user_id'))
                    ->update([
                        'user_id' => $user->id,
                        'temp_user_id' => null
            ]);

            Session::forget('temp_user_id');
        }

        if(Cookie::has('referral_code')){
            $referral_code = Cookie::get('referral_code');
            $referred_by_user = User::where('referral_code', $referral_code)->first();
            if($referred_by_user != null){
                $user->referred_by = $referred_by_user->id;
                $user->save();
            }
        }

        return $user;
    }

    // public function register(Request $request)
    // {
    //     if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
    //         if(User::where('email', $request->email)->first() != null){
    //             flash(translate('Email or Phone already exists.'));
    //             return back();
    //         }
    //     }
    //     elseif (User::where('phone', $request->phone)->first() != null) {
    //         flash(translate('Phone already exists.'));
    //         return back();
    //     }

    //     $this->validator($request->all())->validate();

    //     $user = $this->create($request->all());
    //     $user->email_verified_at = date('Y-m-d H:m:s');
    //     $user->save();
    //     $this->guard()->login($user);

    //     if($user->email != null){
    //         if(BusinessSetting::where('type', 'email_verification')->first()->value != 1){
    //             $user->email_verified_at = date('Y-m-d H:m:s');
    //             $user->save();
    //             flash(translate('Registration successful.'))->success();
    //         }
    //         else {
    //             event(new Registered($user));
    //             flash(translate('Registration successful. Please verify your email.'))->success();
    //         }
    //     }

    //     return $this->registered($request, $user)
    //         ?: redirect($this->redirectPath());
    // }
    public function register(Request $request)
    {
        if (filter_var($request->phone, FILTER_VALIDATE_EMAIL)) {
            if(User::where('email', $request->phone)->first() != null){
                flash(translate('Email or Phone already exists.'));
                return back();
            }
        }
        elseif (User::where('phone', $request->phone)->first() != null) {
            flash(translate('Phone already exists.'));
            return back();
        }

        $this->validator($request->all())->validate();

        $user = $this->create($request->all());
        $user->email_verified_at = date('Y-m-d H:m:s');
        $user->save();
        $this->guard()->login($user);

        if($user->email != null){
            if(BusinessSetting::where('type', 'email_verification')->first()->value != 1){
                $user->email_verified_at = date('Y-m-d H:m:s');
                $user->save();
                flash(translate('Registration successful.'))->success();
            }
            else {
                event(new Registered($user));
                flash(translate('Registration successful. Please verify your email.'))->success();
            }
        }

        return $this->registered($request, $user)
            ?: redirect($this->redirectPath());
    }

    protected function registered(Request $request, $user)
    {
        if ($user->email == null) {
            
        //     return redirect()->route('verification');
        // }elseif(session('link') != null){
        //     return redirect(session('link'));
        // }else {
            return redirect()->route('home');
        }
    }
}
