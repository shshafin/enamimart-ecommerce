<?php

namespace App\Http\Controllers;

use App\Product;
use Illuminate\Http\Request;

class LoadingController extends Controller
{
    public function get_data(Request $request){
        if($request->ajax()){
            if($request->id){
                $data = Product::where('id', '<', $request->id)->where('published',1)->where('approved', 1)->orderBy('id','desc')->limit(12)->get();
            }else{
                $data = Product::orderBy('id','desc')->where('published',1)->where('approved', 1)->limit(12)->get();
            }
        }
        return view('frontend.os.all_loading_product',compact('data'));
    }
}
