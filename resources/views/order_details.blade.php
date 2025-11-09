@extends("layouts.parent")

@section("content")

<div class="py-4"></div>

<div class="container text-center text-dark my-4"style="border: 2px solid #343a40; border-radius: 7px">
    <div class="row py-3">

        @if (Auth::user()->isUser == 0)

            <div class="col-xl-12">
                <div class="py-4">
                    <h3>Client Name: {{ DB::select("select name from users where id = ".$order->user_id)[0]->name }}</h3>
                </div>
            </div>

        @endif

        @foreach ($order_details as $data)
        
            <div class="col-xl-12">
                <div class="py-3">
                    <h3>Name: {{ $data->name }}</h3>
                    <h3>Price: {{ $data->price }}</h3>
                    <h3>Quantity: {{ $data->quantity }}</h3>
                    <h3>Cost: {{ $data->cost }}</h3>
                </div>
            </div>

        @endforeach

        <div class="py-4 w-100">
            <div class="col-xl-12">
                <div class="py-1">
                    <h3>Total Cost: {{ $order->price }}</h3>
                </div>
            </div>
    
            <div class="col-xl-12">
                <div class="py-1">
                    <h3>Address: {{ $order->address }}</h3>
                </div>
            </div>
    
            <div class="col-xl-12">
                <div class="py-1">
                    <h3>Phone Number: {{ $order->phone_number }}</h3>
                </div>
            </div>

            @if (Auth::user()->isUser == 1 && $order->isDeleted == 0)
                <div class="col-xl-12">
                    <div class="pt-5">
                        <form action="{{route('cancel_order' , $order->id)}}" method="POST">
                            @csrf
                            @method('delete')
                            <button class="btn cancel_order_btn">Cancel Order</button>
                        </form>
                    </div>
                </div>
            @elseif(Auth::user()->isUser == 1 && $order->isDeleted == 1)
                <div class="col-xl-12">
                    <div class="pt-5">
                        <h4 class="text-danger">Order Cancelled</h4>
                    </div>
                </div>
            @endif

        </div>

        

    </div>
</div>

@endsection