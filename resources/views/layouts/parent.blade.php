<html>
    <head>
        <title>@yield('title')</title>

        <!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">-->
        <link rel="stylesheet" href="{{url('css/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{url('css/all.min.css')}}">
        <link rel="stylesheet" href="{{url('css/fontawesome.min.css')}}">
        <link rel="stylesheet" href="{{url('css/style.css')}}" type="text/css">

        <!-- Scripts -->
        {{--<script src="{{ asset('js/app.js') }}" defer></script>--}}

        <!-- Fonts -->
        <link rel="dns-prefetch" href="//fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

        <!-- Styles -->
        {{--<link href="{{ asset('css/app.css') }}" rel="stylesheet">--}}


        @yield('css')
    </head>
    <body>

        <!-- navbar -->

        <!-- navbar-expand-md -->
        <nav class="navbar navbar-light bg-white navbar-expand-md">
            <div class="container">
                <img src="{{ url('/images/logo.png') }}" class="img-fluid bg-white" style="width: 200px; height: 70px;">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">

                    <ul class="navbar-nav ml-auto mb-2 mb-lg-0">

                        {{--
                        <li class="nav-item">
                            <a class="nav-link createMovieTag" href="{{ route('users.index') }}">All Albums</a>
                        </li>
                        --}}

                        @if (Auth::check() && Auth::user()->isUser == 1)

                            <li class="nav-item">
                                <a class="nav-link createMovieTag" href="{{ route('allBags') }}">Products</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link createMovieTag" href="{{ route('cart') }}">Cart</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link createMovieTag" href="{{ route('my_previous_orders') }}">Orders</a>
                            </li>


                        @endif

                        @if (Auth::check() && Auth::user()->isUser == 0)

                            <li class="nav-item">
                                <li class="nav-item">
                                    <a class="nav-link createMovieTag" href="{{ route('bags') }}">All Bags</a>
                                </li>
                            </li>

                            <li class="nav-item">
                                <li class="nav-item">
                                    <a class="nav-link createMovieTag" href="{{ route('create') }}">Create</a>
                                </li>
                            </li>

                            <li class="nav-item">
                                <li class="nav-item">
                                    <a class="nav-link createMovieTag" href="{{ route('my_previous_orders') }}">Orders</a>
                                </li>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('my_previous_orders') }}">
                                    <img src="{{ asset('images\notification-2.png') }}" class="img-fluid" style="width: 25px; height: 27px;">
                                    <span class="no_of_notifications" style="font-size: 15px; color: red">{{ DB::select("select count(*) as no_of_unseen_orders from orders where isSeen = 0")[0]->no_of_unseen_orders > 0 ? DB::select("select count(*) as no_of_unseen_orders from orders where isSeen = 0")[0]->no_of_unseen_orders : "" }}</span>
                                </a>
                            </li>

                        @endif

                        <!-- Logout -->

                        @if(Auth::check())
                        <li class="nav-item dropdown">

                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                {{ Auth::user()->name }}
                            </a>




                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>


                        </li>
                            @else
                            
                                <li class="nav-item">
                                    <a class="nav-link createMovieTag" href="{{ route('login') }}">Login</a>
                                </li>
                                
                                <li class="nav-item">
                                    <a class="nav-link createMovieTag" href="{{ route('register') }}">Register</a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link createMovieTag" href="{{ route('bags') }}">Bags</a>
                                </li>

                        @endif


                    </ul>
                    

                </div>
            </div>
        </nav>



        @yield('content')

        <script src="{{url('js/jquery-3.5.1.js')}}"></script>
        <script src="{{url('js/popper.min.js')}}"></script>
        <script src="{{url('js/bootstrap.min.js')}}"></script>
        <script src="{{url('js/main.js')}}"></script>
        <!-- Scripts -->
        <script src="{{ asset('js/app.js') }}" defer></script>
        @yield('js')
    </body>
</html>



<script src="{{url('js/jquery-3.5.1.js')}}"></script>
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script>

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('8fc4eda510535c9706c4', {
      cluster: 'eu'
    });

    var channel = pusher.subscribe('notification-channel');
    channel.bind('notification-event', function(data) {
      //alert(JSON.stringify(data));

      document.querySelector(".no_of_notifications").innerHTML = "";

      document.querySelector(".no_of_notifications").innerHTML = data.no_of_unseen_orders > 0 ? data.no_of_unseen_orders : "";

      //localStorage.setItem("no_of_notifications" , JSON.stringify(data.no_of_unseen_orders));
      


    });
</script>