@extends("layouts.parent")

@section("content")

@include("includes.message")

@if (count($cart) > 0)

    <div class="py-5"></div>

    <form action="{{route('order')}}" method="POST">
        @csrf

        <div class="container p-4">
            <div class="row">
                @foreach ($cart as $bag)
                    <div class="col-xl-12">
                        <div class="py-4 my-3 px-3">
                            <div class="d-flex" style="justify-content: space-between">



                                <div class="row col-xl-8">
                                    <img src="{{ url('/images/bags/'. $bag->image    ) }}" class="img-fluid mx-3" style="height: 150px; width: 170px;">
                                    
                                    <div class="d-flex px-4" style="flex-direction: column;">
                                        <p class="d-inline-block">{{ $bag->name }}</p>
                                        <p>LE <span class="price_value">{{ $bag->price }}</span>.00</p>
                                    </div>
                                </div>
                                
    
                                <div class="col-xl-2">
                                    <div class="d-flex align-items-center p-2">
                                        <input type="number" name="quantity_{{ $loop->iteration }}" class="form-control quantity_per_product" placeholder="quantity {{ $loop->iteration }}" value="{{ $bag->quantity }}">
                                        <a href="{{ route('removeFromCart' , $bag->id) }}"><img src="{{ url("/images/trash.png") }}" class="img-fluid mx-2" style="width: 25px; height: 30px;"></a>
                                    </div>
                                </div>

                                <div class="col-xl-2">
                                    <div class="d-flex align-items-center p-2" style="justify-content: right">
                                        <p>LE <span class="total_price">{{ $bag->price * $bag->quantity }}</span>.00</p>
                                    </div>
                                </div>


                            </div>

                            @error("quantity_$loop->iteration")
                                <div class="alert alert-danger my-4 p-2">
                                    <p>{{ $message }}</p>
                                </div>
                            @enderror

                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center">
                <h2>Total Cost: LE <span class="order_total_cost"></span>.00</h2>
            </div>

            <div class="py-4 text-center">
                <button class="btn text-center add_to_cart_btn">Checkout</button>
            </div>

        </div>

    </form>

    @else

        <div class="container py-5 text-center">
            <h2 class="text-dark">No products added to the cart</h2>
        </div>

@endif


<script>

    var quantity_per_product = Array.from(document.querySelectorAll(".quantity_per_product"));
    var price_value = Array.from(document.querySelectorAll(".price_value"));
    var total_price = Array.from(document.querySelectorAll(".total_price"));

    for(var i = 0; i < quantity_per_product.length; i++)
    {
        quantity_per_product[i].addEventListener("input" , setTotalPrice);
    }

    function setTotalPrice()
    {
        var index = quantity_per_product.indexOf(this);
        if(quantity_per_product[index].value != "" && quantity_per_product[index].value > 0)
        {
            total_price[index].innerHTML = parseInt(quantity_per_product[index].value) * parseInt(price_value[index].innerHTML);
        }
        else
        {
            quantity_per_product[index].value = 1;
            total_price[index].innerHTML = parseInt(quantity_per_product[index].value) * parseInt(price_value[index].innerHTML);
        }
        calculateTotalCost();
    }

    function calculateTotalCost()
    {
        var total_price_ctr = 0;
        for(var i = 0; i < total_price.length; i++)
        {
            total_price_ctr = total_price_ctr + parseInt(total_price[i].innerHTML);
        }
        document.querySelector(".order_total_cost").innerHTML = total_price_ctr;
    }
    calculateTotalCost();

</script>

@endsection




