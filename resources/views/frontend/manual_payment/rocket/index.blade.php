@extends('backend.layouts.layout')

@section('content')
<style>
    #inputHolderText {
    display: flex;
    flex-direction: column;
    background-size: cover;
    width: 100%;
    height: 280px;
    align-items: center;
    justify-content: center;
    background-color: #8413a7;
}
.form-item {
    padding: 0px 15px 0px 30px !important;
}
</style>
<link rel="stylesheet" href="https://payment.bkash.com/assets/css/tokenized.css">
<div class="h-100 bg-white bg-cover bg-center py-5 d-flex align-items-center">
    <div class="container">
        <div id="tokenized-0000">
            <div class="container">
                <div style="width: 100%;">
                    <div class="header verticalCenter">
                        <div class="logo">
                            <img src="{{ static_asset('assets/img/cards/rocket.png')}}" alt="Rocket" style="height: 157px;">
                        </div>
                        <div style="text-align: center; color: black">
                        </div>
                    </div> 
                <div>
                    <div>
                        <div class="card" style="box-shadow: 0 0 25px rgb(0 0 0 / 30%)">
                            <div class="top verticalCenter">
                                <h3 style="color: red">Send Money-016089215745</h3>
                                <div class="payment-box fw-600" style="color: black;width: 428px">
                                    
                                    <p>উপরে উল্লেখিত নম্বর এ পণ্যের নির্ধারিত মূল্যের সমপরিমাণ টাকা পাঠিয়ে আপনার রকেট নম্বর এবং
                                        ট্র‍্যানজেকশন ID টি টাইপ করুন।সবশেষে অর্ডারটি সফলভাবে সম্পন্ন করতে Confirm এ প্রেস করুন।</p>
                                    
                                </div>
                            </div>
                        </div>
                         <div id="form">
                             <form action="{{route('save-rocket-payment')}}" autocomplete="off" method="post" id="tokenized_form" style="margin: 0px;">
                                @csrf
                                <div class="row form-item"><div><div id="inputHolderText">
                                    <label for="wallet" class="infoText" style="margin-top: 25px">Your Rocket Account number</label>
                                     <input id="wallet" pattern="[0-9]*" inputmode="numeric" placeholder="e.g 01XXXXXXXXX" name="payment_number" maxlength="12" minlength="11" autocomplete="off" required="required" type="text" class="form-control">
                                     <label for="trx" class="infoText">Your Rocket Transaction number</label>
                                     <input id="trx"type="text" placeholder="e.g TrxID : 8L2221KYOWQ" name="payment_trxid" autocomplete="off" required="required" type="text" class="form-control">
                                      <span class="help-inline text-white"></span> 
                                      <span class="infoText" style="padding-bottom: 10px;">By clicking on <span class="confirmText">Confirm</span>, you are agreeing to the <b class="textButton">
                                          <a href="#" target="_blank">terms &amp; conditions</a>
                                        </b></span></div> 
                                        <div>
                                            <div class="buttonAction">
                                            <button id="close_button" class=""><a href="{{URL::to('/')}}">CLOSE</a>
                                            </button>
                                            <button type="submit" id="confirm_button" class="">CONFIRM
                                            </button>
                                        </div>
                            </div>
                        </div>
                    </div> <!----> <!---->
                </form>
            </div>
        </div> 
        <div id="footerItem">
            {{-- <div id="credit"><img src="https://payment.bkash.com/assets/images/dial_icon.png" height="25px" width="25px"> <b id="dialText">16247</b> --}}
            </div>
        </div>
    </div></div>
</div>
</div>
    </div>
</div>


@endsection

@section('script')
    <script type="text/javascript">
        function autoFill(){
            $('#email').val('admin@example.com');
            $('#password').val('123456');
        }
    </script>
@endsection
