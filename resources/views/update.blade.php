@extends("layouts.parent")

@section("content")

<div class="container py-5 text-center">
    <h2 class="text-primary">Update</h2>
    <h2 class="text-primary mt-3">Name: {{ $bag->name }}</h2>
    <h2 class="text-primary mt-3">Price: {{ $bag->price }}</h2>
</div>

@include("includes.message")

<div class="container create-form p-4">
    <form action="{{route('edit' , $bag->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method("PUT")
        <div class="p-3">
            <input type="text" name="name" placeholder="Name" class="form-control" value="{{ old('name') }}">

            @error("name")
                <div class="alert alert-danger mt-3">{{ $message }}</div>
            @enderror

        </div>
        
        <div class="p-3">
            <input type="number" name="price" placeholder="Price" class="form-control">

            @error("price")
                <div class="alert alert-danger mt-3">{{ $message }}</div>
            @enderror

        </div>

        <div class="p-3">
            <input type="text" name="description" placeholder="Description" class="form-control" value="{{ old('description') }}">

            @error("description")
                <div class="alert alert-danger mt-3">{{ $message }}</div>
            @enderror

        </div>

        <div class="p-3">
            <input type="file" name="image" placeholder="Price" class="form-control">

            @error("image")
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror

        </div>

        <div class="p-3">
            <button class="btn btn-primary">update</button>
        </div>

    </form>
</div>

@endsection


