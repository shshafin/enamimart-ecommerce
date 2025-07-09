@extends('frontend.layouts.app')

@section('content')
<style>
    .af{
        display:flex;
        justify-content: space-between;
    }
    .af1, .af2, .af3{
        width:30%!important;


    }
    .aff{
        display:flex;
        justify-content: space-between;
    }
    .aff1,.aff2,.aff3,.aff4{
        width:23%!important;
    }
    table {
  overflow: scroll;
  display: block;
}
    @media(max-width:600px){

        .af{
        display:flex;
        flex-direction: column;
        justify-content: center;
        }
        .af1,.af2,.af3{
            width:50%!important;
            margin-bottom: 20px;
        }
        .aff{
        display:flex;
        flex-direction: column;
        justify-content: center;
    }
    .aff1,.aff2,.aff3,.aff4{

        text-align: left;
        width:50%!important;
    }
    .cardd{
        display:flex;
        flex-direction: column;
    }
    .cardd .col-md-6{
        text-align: left!important;
        margin-bottom:10px;
    }
    .cardd .col-md-5{
        margin-bottom:10px;


    }
    table {
  overflow: scroll!important;
  display: block!important;
}
    }
</style>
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
                    <div class="af">
                        <div class="af1" >
                          <div class="bg-grad-1 text-white rounded-lg overflow-hidden">
                            <span class="size-30px rounded-circle mx-auto bg-soft-primary d-flex align-items-center justify-content-center mt-3">
                                <i class="las la-dollar-sign la-2x text-white"></i>
                            </span>
                            <div class="px-3 pt-3 pb-3">
                                <div class="h4 fw-700 text-center">{{ single_price(Auth::user()->affiliate_user->balance) }}</div>
                                <div class="fs-18 text-light text-center" style="height:50px!important">{{ translate('Influencer Balance') }}</div>
                            </div>
                          </div>
                        </div>
                        <div class="af2" >
                            <a href="{{ route('affiliate.payment_settings') }}">
                                <div class="p-3 rounded mb-3 c-pointer text-center bg-white shadow-sm hov-shadow-lg has-transition">
                                    <span class="size-60px rounded-circle mx-auto bg-secondary d-flex align-items-center justify-content-center mb-3">
                                        <i class="las la-dharmachakra la-3x text-white"></i>
                                    </span>
                                    <div class="fs-18 text-primary"style="height:54px">{{ translate('Configure Payout') }}</div>
                                </div>
                            </a>
                        </div>
                        <div class="af3" >
                          <div class="p-3 rounded mb-3 c-pointer text-center bg-white shadow-sm hov-shadow-lg has-transition" onclick="show_affiliate_withdraw_modal()">
                              <span class="size-60px rounded-circle mx-auto bg-secondary d-flex align-items-center justify-content-center mb-3">
                                  <i class="las la-plus la-3x text-white"></i>
                              </span>
                              <div class="fs-18 text-primary">{{  translate('Influencer Withdraw Request') }}</div>
                          </div>
                        </div>
                    </div>

                    @if (\App\Addon::where('unique_identifier', 'affiliate_system')->first() != null && \App\Addon::where('unique_identifier', 'affiliate_system')->first()->activated && \App\AffiliateOption::where('type', 'user_registration_first_purchase')->first()->status)
                        <div class="row">
                            @php
                                if(Auth::user()->referral_code == null){
                                    Auth::user()->referral_code = substr(Auth::user()->id.Str::random(), 0, 10);
                                    Auth::user()->save();
                                }
                                $referral_code = Auth::user()->referral_code;
                                $referral_code_url = URL::to('/users/registration')."?referral_code=$referral_code";
                            @endphp
                            <div class="col">
                                <div class="card">
                                    <div class="form-box-content p-3">
                                        <div class="form-group">
                                            <textarea id="referral_code_url" class="form-control" readonly type="text" >{{$referral_code_url}}</textarea>
                                        </div>
                                        <button type=button id="ref-cpurl-btn" class="btn btn-primary float-right" data-attrcpy="{{translate('Copied')}}" onclick="copyToClipboard('url')" >{{translate('Copy Url')}}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    <br>

                    <div class="card">
                        <form class="" id="sort_blogs" action="" method="GET">
                            <div class="card-header cardd">
                                <div class="col-md-6 text-center">
                                    <h5 class="mb-0">{{translate('Influencer Stats')}}</h5>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group mb-0">
                                        <select class="form-control aiz-selectpicker" name="type" data-live-search="true">
                                            <option value="">Choose</option>
                                            <option value="Today" @if($type == 'Today') selected @endif>Today</option>
                                            <option value="7" @if($type == '7') selected @endif>Last 7 Days</option>
                                            <option value="30" @if($type == '30') selected @endif>Last 30 Days</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-primary" type="submit">{{ translate('Filter') }}</button>
                                </div>
                            </div>
                        </form>

                        <div class="card-body">
                            <div class="aff">
                                <div class="aff1">
                                    <a href="#">
                                        <div class="p-3 rounded mb-3 c-pointer text-center bg-white shadow-sm hov-shadow-lg has-transition" style="background-color:#5F4BBB!important">
                                            <span class="size-60px rounded-circle mx-auto  d-flex align-items-center justify-content-center mb-3" style="background-color:#3a3b3e4a!important">
                                                <span class="la-3x text-white">
                                                    @if($affliate_stats->count_click)
                                                        {{ $affliate_stats->count_click }}
                                                    @else
                                                        0
                                                    @endif
                                                </span>
                                            </span>
                                            <div class="fs-18 text-light">{{ translate('No of click') }}</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="aff2" >
                                    <a href="#">
                                        <div class="p-3 rounded mb-3 c-pointer text-center bg-white shadow-sm hov-shadow-lg has-transition" style="background-color:#6496DC!important">
                                            <span class="size-60px rounded-circle mx-auto bg-secondary d-flex align-items-center justify-content-center mb-3"style="background-color:#3a3b3e4a!important">
                                                <span class="la-3x text-white">
                                                    @if($affliate_stats->count_item)
                                                        {{ $affliate_stats->count_item }}
                                                    @else
                                                        0
                                                    @endif
                                                </span>
                                            </span>
                                            <div class="fs-18 text-light">{{ translate('No of item') }}</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="aff3" >
                                    <a href="#">
                                        <div class="p-3 rounded mb-3 c-pointer text-center bg-white shadow-sm hov-shadow-lg has-transition" style="background-color:#BC53A3!important">
                                            <span class="size-60px rounded-circle mx-auto bg-secondary d-flex align-items-center justify-content-center mb-3"style="background-color:#3a3b3e4a!important">
                                                <span class="la-3x text-white">
                                                    @if($affliate_stats->count_delivered)
                                                        {{ $affliate_stats->count_delivered }}
                                                    @else
                                                        0
                                                    @endif
                                                </span>
                                            </span>
                                            <div class="fs-18 text-light">{{ translate('No of deliverd') }}</div>
                                        </div>
                                    </a>
                                </div>
                                <div class="aff4" >
                                    <a href="#">
                                        <div class="p-3 rounded mb-3 c-pointer text-center bg-white shadow-sm hov-shadow-lg has-transition" style="background-color:#F68158!important">
                                            <span class="size-60px rounded-circle mx-auto bg-secondary d-flex align-items-center justify-content-center mb-3"style="background-color:#3a3b3e4a!important">
                                                <span class="la-3x text-white">
                                                    @if($affliate_stats->count_cancel)
                                                        {{ $affliate_stats->count_cancel }}
                                                    @else
                                                        0
                                                    @endif
                                                </span>
                                            </span>
                                            <div class="fs-18 text-light">{{ translate('No of cancel') }}</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6">{{translate('Influencer Earning History')}}</h5>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0"
                           >
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ translate('Referral User')}}</th>
                                    <th>{{ translate('Amount')}}</th>
                                    <th>{{ translate('Order Id')}}</th>
                                    <th>{{ translate('Referral Type') }}</th>
                                    <th>{{ translate('Product') }}</th>
                                    <th>{{ translate('Date') }}</th>
                                </thead>
                                <tbody>
                                @foreach($affiliate_logs as $key => $affiliate_log)
                                    <tr>
                                        <td>{{ ($key+1) + ($affiliate_logs->currentPage() - 1)*$affiliate_logs->perPage() }}</td>
                                        <td>
                                            @if($affiliate_log->user_id !== null)
                                                {{ $affiliate_log->user->name }}
                                            @else
                                                {{ translate('Guest').' ('. $affiliate_log->guest_id.')' }}
                                            @endif
                                        </td>
                                        <td>{{ single_price($affiliate_log->amount) }}</td>
                                        <td>
                                            @if($affiliate_log->order_id != null)
                                                {{ $affiliate_log->order->code }}
                                            @else
                                                {{ $affiliate_log->order_detail->order->code }}
                                            @endif
                                        </td>
                                        <td> {{ ucwords(str_replace('_',' ', $affiliate_log->affiliate_type)) }}</td>
                                        <td>
                                            @if($affiliate_log->order_detail_id != null)
                                                {{ $affiliate_log->order_detail->product->name }}
                                            @endif
                                        </td>
                                        <td>{{ $affiliate_log->created_at->format('d, F Y') }} </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            <div class="aiz-pagination">
                                {{ $affiliate_logs->links() }}
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0 h6">{{translate('Influencer ProductWise History')}}</h5>
                        </div>
                        <div class="card-body">
                            <table class="table mb-0"
                           >
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ translate('Product Name')}}</th>
                                    <th>{{ translate('Num Of Click')}}</th>
                                    <th>{{ translate('Num of Order Product')}}</th>
                                    <th>{{ translate('Num of delivered') }}</th>
                                    <th>{{ translate('Num of Cancel') }}</th>
                                </thead>
                                <tbody>
                                @foreach($productwise_stats as $key => $affiliate_stats)
                                    @php
                                        $no_of_click = App\AffiliateStats::where('product_id', $affiliate_stats->product_id)->sum('no_of_click');
                                        $no_of_order_item = App\AffiliateStats::where('product_id', $affiliate_stats->product_id)->sum('no_of_order_item');
                                        $no_of_delivered = App\AffiliateStats::where('product_id', $affiliate_stats->product_id)->sum('no_of_delivered');
                                        $no_of_cancel = App\AffiliateStats::where('product_id', $affiliate_stats->product_id)->sum('no_of_cancel');
                                        $product = App\Product::find($affiliate_stats->product_id);
                                    @endphp
                                    <tr>
                                        <td>{{ ($key+1)}}</td>
                                        <td>
                                            {{$product->name ?? ''}}
                                        </td>
                                        <td>
                                            {{$no_of_click}}
                                        </td>
                                        <td>
                                            {{$no_of_order_item}}
                                        </td>
                                        <td>
                                            {{$no_of_delivered}}
                                        </td>
                                        <td>
                                            {{$no_of_cancel}}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                            {{-- <div class="aiz-pagination">
                                {{ $affiliate_logs->links() }}
                            </div> --}}
                             
                        </div>
                    </div>
                    {{-- <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0 h6">{{ translate('Affiliate payment history')}}</h5>
                                </div>
                                  <div class="card-body">
                                      <table class="table aiz-table mb-0">
                                          <thead>
                                              <tr>
                                                  <th>#</th>
                                                  <th>{{ translate('Date') }}</th>
                                                  <th>{{translate('Amount')}}</th>
                                                  <th>{{translate('Payment Method')}}</th>
                                              </tr>
                                          </thead>
                                          <tbody>
                                              @foreach ($affiliate_payments as $key => $affiliate_payment)
                                                  <tr>
                                                      <td>{{ $key+1 }}</td>
                                                      <td>{{ date('d-m-Y', strtotime($affiliate_payment->created_at)) }}</td>
                                                      <td>{{ single_price($affiliate_payment->amount) }}</td>
                                                      <td>{{ ucfirst(str_replace('_', ' ', $affiliate_payment ->payment_method)) }}</td>
                                                  </tr>
                                              @endforeach

                                          </tbody>
                                      </table>
                                      <div class="aiz-pagination">
                                          {{ $affiliate_payments->links() }}
                                      </div>
                                  </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0 h6">{{ translate('Affiliate withdraw request history')}}</h5>
                                </div>
                                  <div class="card-body">
                                      <table class="table aiz-table mb-0">
                                          <thead>
                                              <tr>
                                                  <th>#</th>
                                                  <th>{{ translate('Date') }}</th>
                                                  <th>{{ translate('Amount')}}</th>
                                                  <th>{{ translate('Status')}}</th>
                                              </tr>
                                          </thead>
                                          <tbody>
                                              @foreach ($affiliate_withdraw_requests as $key => $affiliate_withdraw_request)
                                                  <tr>
                                                      <td>{{ $key+1 }}</td>
                                                      <td>{{ date('d-m-Y', strtotime($affiliate_withdraw_request->created_at)) }}</td>
                                                      <td>{{ single_price($affiliate_withdraw_request->amount) }}</td>
                                                      <td>
                                                          @if($affiliate_withdraw_request->status == 1)
                                                              <span class="badge badge-inline badge-success">{{translate('Approved')}}</span>
                                                          @elseif($affiliate_withdraw_request->status == 2)
                                                              <span class="badge badge-inline badge-danger">{{translate('Rejected')}}</span>
                                                          @else
                                                              <span class="badge badge-inline badge-info">{{translate('Pending')}}</span>
                                                          @endif
                                                      </td>
                                                  </tr>
                                              @endforeach
                                          </tbody>
                                      </table>
                                      <div class="aiz-pagination">
                                          {{ $affiliate_withdraw_requests->links() }}
                                      </div>
                                  </div>
                            </div>
                        </div>
                    </div> --}}
                </div>
            </div>
        </div>
    </section>
@endsection

@section('modal')

    <div class="modal fade" id="affiliate_withdraw_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">{{ translate('Influencer Withdraw Request') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
                </div>

                <form class="" action="{{ route('affiliate.withdraw_request.store') }}" method="post">
                    @csrf
                    <div class="modal-body gry-bg px-3 pt-3">
                        <div class="row">
                            <div class="col-md-3">
                                <label>{{ translate('Amount')}} <span class="text-danger">*</span></label>
                            </div>
                            <div class="col-md-9">
                                <input type="number" class="form-control mb-3" name="amount" min="1" placeholder="{{ translate('Amount')}}" required>
                            </div>
                        </div>
                        <div class="form-group text-right">
                            <button type="submit" class="btn btn-sm btn-primary transition-3d-hover mr-1">{{translate('Confirm')}}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection


@section('script')
    <script>
        function copyToClipboard(btn){
            // var el_code = document.getElementById('referral_code');
            var el_url = document.getElementById('referral_code_url');
            // var c_b = document.getElementById('ref-cp-btn');
            var c_u_b = document.getElementById('ref-cpurl-btn');

            // if(btn == 'code'){
            //     if(el_code != null && c_b != null){
            //         el_code.select();
            //         document.execCommand('copy');
            //         c_b .innerHTML  = c_b.dataset.attrcpy;
            //     }
            // }

            if(btn == 'url'){
                if(el_url != null && c_u_b != null){
                    el_url.select();
                    document.execCommand('copy');
                    c_u_b .innerHTML  = c_u_b.dataset.attrcpy;
                }
            }
        }

        function show_affiliate_withdraw_modal(){
            $('#affiliate_withdraw_modal').modal('show');
        }
    </script>
@endsection
