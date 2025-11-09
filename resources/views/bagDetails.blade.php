@extends("layouts.parent")

@section("content")

 {{--   @include("includes.message")  --}}

@if (session('success'))
    <div class="container text-center">
        {!! session('success') !!}
    </div>
@endif

    <!--
    <div class="container py-4">
        <h2 class="text-primary text-center">Name: {{ $bag_details->name }}</h2>
        <h2 class="text-primary text-center">Price: {{ $bag_details->price }}</h2>
        <h2 class="text-primary text-center">Decription: {{ $bag_details->description }}</h2>
    </div>
    -->


    <div class="container py-5">
        <div class="row">



            <div class="col-xl-6">
                <div class="px-4">
                    <img src="{{ url("/images/bags/$bag_details->image") }}" class="img-fluid w-100" style="height: 500px">
                </div>
            </div>



            <div class="col-xl-6">
                <div class="px-5">

                    <h1 style="font-size: 35px; font-weight: 450">{{ $bag_details->name }}</h1>
                    <h3 class="my-4" style="font-size: 18px; font-weight: 400; word-spacing: 3; letter-spacing: 1;">LE {{ $bag_details->price }}.00 EGP</h3>

                    @if(Auth::check())


                            @if(count(DB::select("select * from cart where user_id = ".Auth::user()->id . " and bag_id = " . $bag_details->id)) <= 0)



                            <div class="py-3">

                                <form action="{{ route('addToCart' , $bag_details->id) }}" method="POST">
                                    @csrf
                                    <div class="w-100 text-center m-auto py-3">
                                        <input class="quantity_per_product text-center" type="number" class="form-control text-center" value="1" name="quantity">
                                    </div>

                                    @error("quantity")
                                        <div class="alert alert-danger p-3">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <button name="add_product_btn" value="add_to_cart" class="btn my-1 add_to_cart_btn w-100" >Add to Cart</button>
                                    <button name="add_product_btn" value="buy_it_now" class="btn my-1 buy_it_now_btn bg-dark text-white w-100">Buy it Now</button>

                                </form>

                                
                            </div>
                        @else
                            <div class="py-3">
                                <a class="btn my-1 remove_from_cart_btn w-100" href="{{ route('removeFromCart' , $bag_details->id) }}">Remove From Cart</a>
                            </div>

                        @endif


                        @else

                            <div class="py-3">

                                <form action="{{ route('addToCart' , $bag_details->id) }}" method="POST">
                                    @csrf
                                    <div class="w-100 text-center m-auto py-3">
                                        <input class="quantity_per_product text-center" type="number" class="form-control text-center" value="1" name="quantity">
                                    </div>

                                    @error("quantity")
                                        <div class="alert alert-danger p-3">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <button name="add_product_btn" value="add_to_cart" class="btn my-1 add_to_cart_btn w-100" >Add to Cart</button>
                                    <button name="add_product_btn" value="buy_it_now" class="btn my-1 buy_it_now_btn bg-dark text-white w-100">Buy it Now</button>

                                </form>

                                
                            </div>

                            

                    @endif

                    <h5 class="mt-3" style="font-weight: 400; text-decoration: underline">Description</h5>

                    <div class="py-4">
                        <h5 class="mt-3" style="font-weight: 400;">{{ $bag_details->description }}</h5>
                    </div>
                    
                </div>
            </div>


        </div>
    </div>

<script>
    var quantity_per_price = document.querySelector(".quantity_per_product");

    quantity_per_price.addEventListener("input" , function()
    {
        if(quantity_per_price.value <= 0)
        {
            quantity_per_price.value = 1;   
        }
    })
</script>

@endsection