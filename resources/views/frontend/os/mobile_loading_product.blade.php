<div class="row gutters-10 row-cols-xxl-6 row-cols-xl-6 row-cols-lg-5 row-cols-md-3 row-cols-2">
    @foreach ($products as $key => $product)
        <div class="col col-md">
            @include('frontend.partials.product_box_1',['product' => $product])
        </div>
    @endforeach
</div>