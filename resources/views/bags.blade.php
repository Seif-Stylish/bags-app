@extends("layouts.parent")

@section("content")

@include("includes.message")

<!--
<div class="container py-5 text-center">
    <h2 class="text-primary">All Bags</h2>
</div>
-->

<div class="py-5"></div>

<div class="container p-4">
    <div class="row">
        @foreach ($all_bags as $bag)
            <div class="col-xl-4 bag_details" onclick="showBagDetails({{ $bag->id }})">
                <div>
                    <div class="bag_hover">
                        <img src="{{ url('/images/bags/'.$bag->image) }}" class="img-fluid w-100" style="height: 300px;">
                    </div>
                    <div class="py-2">
                        <p class="bag_name" style="font-size: 14px;">{{ $bag->name }}</p>
                        <p>LE {{ $bag->price }}.00 EGP</p>
                    </div>
                    <!--
                    <div class="d-flex" style="justify-content: space-between">
                        <h2 class="text-primary">{{ $bag->name }}</h2>
                        <h3 class="text-primary">{{ $bag->price }}$</h3>
                    </div>
                    -->

                    @if (Auth::check() && Auth::user()->isUser == 0)

                        
                        <div class="text-center py-4 d-flex" style="justify-content: space-between">
                            <button class="btn btn-primary text-white px-4"><a class="text-white update_btn" href="{{ route('update' , $bag->id) }}">update</a></button>

                            <button class="btn btn-danger text-white px-4"><a class="text-white update_btn" href="{{ route('delete' , $bag->id) }}">delete</a></button>
                        </div>
                        
                        
                        @elseif (Auth::check() && Auth::user()->isUser == 1 && count(DB::select("select * from cart where user_id = ".Auth::user()->id . " and bag_id = ". $bag->id)) == 0)

                        <!--
                            <div class="d-flex pt-4" style="justify-content: space-between">

                                <button class="btn btn-primary text-white"><a class="text-white update_btn" href="{{ route('addToCart' , $bag->id) }}">Add To Cart</a></button>
    
                                <button class="btn btn-warning text-white"><a class="text-white update_btn" href="{{ route('bagDetails' , $bag->id) }}">View Details</a></button>

                            </div>
                        -->

                        @elseif (Auth::check() && Auth::user()->isUser == 1 && count(DB::select("select * from cart where user_id = ".Auth::user()->id . " and bag_id = ". $bag->id)) > 0)
                            <!--
                            <div class="text-center py-4">
                                <button class="btn btn-danger text-white px-4"><a class="text-white update_btn" href="{{ route('removeFromCart' , $bag->id) }}">Remove From Cart</a></button>
                                <button class="btn btn-warning text-white"><a class="text-white update_btn" href="{{ route('bagDetails' , $bag->id) }}">View Details</a></button>
                            </div>
                            -->
                    @endif
                    
                    
                </div>
            </div>
        @endforeach
    </div>
</div>



<script>
    function showBagDetails(id)
    {
        window.location.href = `http://127.0.0.1:8000/bagDetails/${id}`;
    }
</script>



@endsection


