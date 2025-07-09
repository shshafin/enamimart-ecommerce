
@if(!$data->isEmpty())

<div class="row gutters-10 row-cols-xxl-6 row-cols-xl-6 row-cols-lg-5 row-cols-md-3 row-cols-2">
    @foreach ($data as $key => $product)
        <div class="col col-md">
            @include('frontend.partials.product_box_1',['product' => $product])
        </div>
        @php
            $lastId = $product->id
        @endphp
    @endforeach
</div>
<div class="load-more-button text-center d-none d-lg-block">
    <button data-id="{{$lastId}}" id="loadMore" class="btn btn-primary" style="width: 300px">Load More</button>
</div>
@else
  <h1 style="text-align: center; color: red">No More Product</h1>
@endif