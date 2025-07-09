@extends('backend.layouts.app')

@section('content')
@php
    $no_of_click = App\AffiliateStats::sum('no_of_click');
    $no_of_order_item = App\AffiliateStats::sum('no_of_order_item');
    $no_of_delivered = App\AffiliateStats::sum('no_of_delivered');
    $no_of_cancel = App\AffiliateStats::sum('no_of_cancel');
@endphp
    <div class="card" style="padding: 10px;">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="bg-grad-2 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Total Click') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ $no_of_click }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="bg-grad-3 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Total Order Item') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ $no_of_order_item }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="bg-grad-1 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Total Delivered') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ $no_of_delivered }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="bg-grad-4 text-white rounded-lg mb-4 overflow-hidden">
                        <div class="px-3 pt-3">
                            <div class="opacity-50">
                                <span class="fs-12 d-block">{{ translate('Total Cancel') }}</span>
                            </div>
                            <div class="h3 fw-700 mb-3">{{ $no_of_cancel }}</div>
                        </div>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                            <path fill="rgba(255,255,255,0.3)" fill-opacity="1" d="M0,128L34.3,112C68.6,96,137,64,206,96C274.3,128,343,224,411,250.7C480,277,549,235,617,213.3C685.7,192,754,192,823,181.3C891.4,171,960,149,1029,117.3C1097.1,85,1166,43,1234,58.7C1302.9,75,1371,149,1406,186.7L1440,224L1440,320L1405.7,320C1371.4,320,1303,320,1234,320C1165.7,320,1097,320,1029,320C960,320,891,320,823,320C754.3,320,686,320,617,320C548.6,320,480,320,411,320C342.9,320,274,320,206,320C137.1,320,69,320,34,320L0,320Z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-header">
            <h5 class="mb-0 h6">{{translate('Affiliate Logs')}}</h5>
        </div>
        <div class="card-body">
            <table class="table aiz-table mb-0">
                <thead>
                <tr>
                    <th>#</th>
                    <th data-breakpoints="lg">{{ translate('Referred By')}}</th>
                    <th>{{ translate('Referral User')}}</th>
                    <th>{{ translate('Amount')}}</th>
                    <th data-breakpoints="lg">{{ translate('Order Id')}}</th>
                    <th data-breakpoints="lg">{{ translate('Referral Type') }}</th>
                    <th data-breakpoints="lg">{{ translate('Product') }}</th>
                    <th data-breakpoints="lg">{{ translate('Date') }}</th>
                </thead>
                <tbody>
                @foreach($affiliate_logs as $key => $affiliate_log)
                    <tr>
                        <td>{{ ($key+1) + ($affiliate_logs->currentPage() - 1)*$affiliate_logs->perPage() }}</td>
                        <td>
                            {{ \App\User::where('id', $affiliate_log->referred_by_user)->first()->name }}
                        </td>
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
@endsection
