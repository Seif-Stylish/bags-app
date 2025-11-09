@extends("layouts.parent")

@section("content")

<div class="p-4 text-center">
    <h2 class="text-dark">Order Now</h2>
</div>

<!-- Form containing order info (address + payment_method) -->

<div class="container p-4" style="border: 2px solid #343a40; border-radius: 7px">

    <form action="{{ route('submit_order') }}" method="POST">
        @csrf
        
        <div class="p-3">
            <input type="text" name="address" class="form-control" placeholder="address" value="{{ old('address') }}">
        </div>

        @error("address")
            <div class="alert alert-danger my-3">
                <p>{{ $message }}</p>
            </div>
        @enderror

        <div class="p-3">
            <input type="text" name="phone_number" class="form-control" placeholder="phone number" value="{{ old('phone_number') }}">
        </div>

        @error("phone_number")
            <div class="alert alert-danger my-3">
                <p>{{ $message }}</p>
            </div>
        @enderror
        

        <div class="py-2"></div>

        <button class="btn add_to_cart_btn mt-3 mx-3">Order Now</button>

    </form>

</div>

    
@endsection