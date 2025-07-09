<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Auth;
use Str;

class RefferalController extends Controller
{
    public function index(){
        $my_refer_users = User::where('referred_by',Auth::user()->id)->get();
        return view('frontend.os.refferal.index',compact('my_refer_users'));
    }
    public function generate_code(){
        $user = User::find(Auth::user()->id);
        $user->referral_code = Str::random(10);
        $user->update();
        flash(translate('Successfully Generate'))->success();
        return redirect()->back();
    }
}
