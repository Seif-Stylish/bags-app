@extends("layouts.parent")

@section("content")

<div class="container text-center py-5">
    <h2 class="text-primary">Hello {{ $auth_user->name }}</h2>
</div>



@endsection
