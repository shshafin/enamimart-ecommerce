@extends('frontend.layouts.app')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="d-flex align-items-start">
                @include('frontend.inc.user_side_nav')

                <div class="aiz-user-panel">
                    <div class="aiz-titlebar mt-2 mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h1 class="h3">{{ translate('Influencer') }}</h1>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6">{{ translate('Payment Settings')}}</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('affiliate.payment_settings_store') }}" method="POST">
                                @csrf
                                {{-- <div class="form-group row">
                                    <label class="col-md-2 col-form-label">{{translate('Paypal Email')}}</label>
                                    <div class="col-md-10">
                                        <input type="email" class="form-control" placeholder="{{ translate('Paypal Email')}}" name="paypal_email" value="{{ $affiliate_user->paypal_email }}">
                                    </div>
                                </div> --}}
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">{{translate('Payment Method')}}</label>
                                    <div class="col-md-10">
                                        <select name="payment_method" id="" class="form-control">
                                            <option value="Bkash" @php if ( $affiliate_user->payment_method == 'Bkash') { echo "selected"; } @endphp>Bkash</option>
                                            <option value="Nagad" @php if ( $affiliate_user->payment_method == 'Nagad') { echo "selected"; } @endphp>Nagad</option>
                                            <option value="Rocket" @php if ( $affiliate_user->payment_method == 'Rocket') { echo "selected"; } @endphp>Rocket</option>
                                            <option value="Upay" @php if ( $affiliate_user->payment_method == 'Upay') { echo "selected"; } @endphp>Upay</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">{{translate('Account Type')}}</label>
                                    <div class="col-md-10">
                                        <select name="payment_type" id="" class="form-control">
                                            <option value="Personal" @php if ( $affiliate_user->payment_type == 'Personal') { echo "selected"; } @endphp>Personal</option>
                                            <option value="Merchant" @php if ( $affiliate_user->payment_type == 'Merchant') { echo "selected"; } @endphp>Merchant</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-md-2 col-form-label">{{translate('Account Number')}}</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" placeholder="{{ translate('Account Number')}}" name="bank_information" value="{{ $affiliate_user->bank_information }}">
                                    </div>
                                </div>
                                <div class="form-group mb-0 text-right">
                                    <button type="submit" class="btn btn-primary">{{translate('Update Payment Settings')}}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
