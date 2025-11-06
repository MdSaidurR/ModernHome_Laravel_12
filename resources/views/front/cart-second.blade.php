@extends('front.layouts.app')
@section('content')
 <div class="page-banner-section section bg-image" data-bg="{{asset('front-assets/images/bg/breadcrumb.png')}}">
            <div class="container">
                <div class="row">
                    <div class="col">

                        <div class="page-banner text-start">
                            <h2>Shopping Cart</h2>
                            <ul class="page-breadcrumb">
                                <li><a href="index.html">Home</a></li>
                                <li>Shopping Cart</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Page Banner Section End -->
        <!--Cart section start-->
        <div class="cart-section section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-45  pb-70 pb-lg-50 pb-md-40 pb-sm-30 pb-xs-20">
            <div class="container">
                <div class="row" id="cart-products">

                   @include('front.cartProduct')

                </div>
            </div>
        </div>
@endsection

@section('scripts')
<script type="text/javascript">
    $("body").on("change", ".quantity", function(e){
        var elem = $(this);

        $.ajax({
            url: "{{ route('cart.update') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                product_id: elem.parents("tr").attr("data-id"),
                quantity: elem.val()
            },
            success: function (response) {
                $("#cart-products").html(response.success);
                console.log(response);
            }
        });
    });
</script>
@endsection
