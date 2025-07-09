@extends('frontend.layouts.user_panel')

@section('panel_content')
    <div class="card">
        <div class="card-header">
            <label for="">
                Referral Url
            </label>
            @if (Auth::user()->referral_code)
                <input type="text" class="form-control" style="width: 450px" value="{{asset('users/registration?referral_code='.Auth::user()->referral_code)}}" id="myInput">
                <button class="btn btn-primary" onclick="myFunction()">Copy Referral Url</button>
            @else
                <a href="{{route('generate-referral-code')}}">Generate Link</a>
            @endif
            
            <h5 class="mb-0 h6">{{ translate('Referral User List') }}</h5>
        </div>
            <div class="card-body">
                <table class="table aiz-table mb-0">
                    <thead>
                        <tr>
                            <th>{{ translate('SL')}}</th>
                            <th data-breakpoints="md">{{ translate('Name')}}</th>
                            <th>{{ translate('Phone')}}</th>
                            <th>{{ translate('Date')}}</th>

                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($my_refer_users as $item)
                            <tr>
                                <td>
                                    {{$loop->iteration}}
                                </td>
                                <td>{{$item->name}}</td>
                                <td>{{$item->phone}}</td>
                                <td>{{$item->created_at}}</td>
                                
                            </tr>
                        @endforeach
                        
                    </tbody>
                </table>
                <div class="aiz-pagination">

              	</div>
            </div>
    </div>
@endsection

@section('modal')
    @include('modals.delete_modal')

    <div class="modal fade" id="order_details" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
            <div class="modal-content">
                <div id="order-details-modal-body">

                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="payment_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div id="payment_modal_body">

                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript">
        $('#order_details').on('hidden.bs.modal', function () {
            location.reload();
        })
    </script>
    <script>
    function myFunction() {
        /* Get the text field */
        var copyText = document.getElementById("myInput");

        /* Select the text field */
        copyText.select();
        copyText.setSelectionRange(0, 99999); /* For mobile devices */

        /* Copy the text inside the text field */
        navigator.clipboard.writeText(copyText.value);
        
        /* Alert the copied text */
        alert("Copied the text: " + copyText.value);
        }
</script>
@endsection
