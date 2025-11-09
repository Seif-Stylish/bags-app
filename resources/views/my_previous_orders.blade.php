@extends("layouts.parent")

@section("content")

@include("includes.message")



<div class="container py-5">
    @if (count($my_previous_orders) > 0)
        <h3 style="font-size: 28px;" class="text-dark text-center no_of_orders">{{Auth::user()->isUser == 1 ? "My Previous Orders" : "All Orders: ".DB::select("select count(*) as no_of_orders from orders")[0]->no_of_orders}}</h3>
        @else
            <h2 class="text-dark text-center no_of_orders">No Orders Yet</h2>
    @endif

    @if (Auth::user()->isUser == 1)
        




        <div class="row order_btn_collection">

            <div class="appended_orders col-xl-12">
            
                @for ($i = count($my_previous_orders) - 1; $i >= 0; $i--)

                    @if($my_previous_orders[$i]->isDeleted == 0)
                        <div class="col-xl-12">
                            <div class="my-3 py-3 text-center order_id_div_{{ $my_previous_orders[$i]->id }}  {{ $my_previous_orders[$i]->isSeen == 0 && Auth::user()->isUser == 0 ? 'bg_gray' : '' }}">
                                <a href="{{ route('order_details' , $my_previous_orders[$i]->id) }}" class="btn add_to_cart_btn" onclick="seeOrderDetails({{ $my_previous_orders[$i]->id }})">Order {{ $i + 1 }}</a>
                            </div>
                        </div>
                    @else
                        <div class="col-xl-12">
                            <div class="my-3 py-3 text-center order_id_div_{{ $my_previous_orders[$i]->id }}  bg-danger">
                                <a href="{{ route('order_details' , $my_previous_orders[$i]->id) }}" class="btn order_cancelled_danger_btn text-white" onclick="seeOrderDetails({{ $my_previous_orders[$i]->id }})">Order {{ $i + 1 }}</a>
                            </div>
                        </div>
                    @endif

                    
                @endfor

            </div>
        </div>


        @else


            <div class="row order_btn_collection">

                <div class="appended_orders col-xl-12">
                
                    @for ($i = count($my_previous_orders) - 1; $i >= 0; $i--)
                    
                        @if($my_previous_orders[$i]->isDeleted == 0)

                            <div class="col-xl-12">
                                <div class="my-3 py-3 text-center order_id_div_{{ $my_previous_orders[$i]->id }}  {{ $my_previous_orders[$i]->isSeen == 0 && Auth::user()->isUser == 0 ? 'bg_gray' : '' }}">
                                    <button class="btn add_to_cart_btn" onclick="seeOrderDetails({{ $my_previous_orders[$i]->id }})">Order {{ $i + 1 }}</button>
                                </div>
                            </div>

                        @else

                            <div class="col-xl-12">
                                <div class="my-3 py-3 text-center order_id_div_{{ $my_previous_orders[$i]->id }} bg-danger">
                                    <button class="btn order_cancelled_danger_btn" onclick="seeOrderDetails({{ $my_previous_orders[$i]->id }})">Order {{ $i + 1 }}</button>
                                </div>
                            </div>

                        @endif

                    @endfor

                </div>
            </div>





    @endif

    

</div>

@if (Auth::user()->isUser == 0)

    <script src="{{url('js/jquery-3.5.1.js')}}"></script>
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script>

    //localStorage.clear();

    var new_orders;

    if(localStorage.getItem("new_orders") == null)
    {
        new_orders = [];
    }
    else
    {
        new_orders = JSON.parse(localStorage.getItem("new_orders"));

        var order_btn = ``;

        for(var i = new_orders.length - 1; i >= 0; i--)
        {
            if(document.querySelectorAll(`.order_id_div_${new_orders[i].order_id}`).length < 1)
            {
                order_btn+=`<div class='col-xl-12'><div class='py-3 my-3 text-center order_id_div_${new_orders[i].order_id} bg_gray'><button class='btn add_to_cart_btn' onclick='seeOrderDetails(${new_orders[i].order_id})'>Order ${new_orders[i].no_of_orders}</button></div></div>`
            }
            
        }
        $(".appended_orders").prepend(order_btn);
    }





    var clicked_orders;
    if(localStorage.getItem("clicked_orders") == null)
    {
        clicked_orders = [];
    }
    else
    {
        clicked_orders = JSON.parse(localStorage.getItem("clicked_orders"));
        
        for (var i = 0; i < clicked_orders.length; i++) {
        let orderDiv = document.querySelector(".order_id_div_" + clicked_orders[i].order_id);
        
            if (orderDiv && orderDiv.classList.contains("bg_gray")) {
                orderDiv.classList.remove("bg_gray");
            }
        }
    }

    var cancelled_orders;
    // cancelled_orders
    if(localStorage.getItem("cancelled_orders") == null)
    {
        cancelled_orders = [];
    }
    else
    {
        cancelled_orders = JSON.parse(localStorage.getItem("cancelled_orders"));
        
        for (var i = 0; i < cancelled_orders.length; i++) {
        let cancelledDiv = document.querySelector(".order_id_div_" + cancelled_orders[i].order_id);
        
            if (cancelledDiv && cancelledDiv.classList.contains("bg_gray")) {
                cancelledDiv.classList.remove("bg_gray");
            }
            cancelledDiv.classList.add("bg-danger");
        }
    }

    document.querySelector(".no_of_notifications").innerHTML = parseInt(document.querySelectorAll(".bg_gray").length) > 0 ? parseInt(document.querySelectorAll(".bg_gray").length) : "";



    function seeOrderDetails(id)
    {
        document.querySelector(".no_of_notifications").innerHTML = parseInt(document.querySelectorAll(".bg_gray").length) > 0 ? parseInt(document.querySelectorAll(".bg_gray").length) : "";
        clicked_orders.push({order_id : id});
        localStorage.setItem("clicked_orders" , JSON.stringify(clicked_orders));
        
        let orderDiv = document.querySelector(".order_id_div_" + id);
        
        if (orderDiv && orderDiv.classList.contains("bg_gray")) {
            orderDiv.classList.remove("bg_gray");
            document.querySelector(".no_of_notifications").innerHTML = parseInt(document.querySelectorAll(".bg_gray").length) > 0 ? parseInt(document.querySelectorAll(".bg_gray").length) : "";
        }


        document.querySelector(".no_of_notifications").innerHTML = parseInt(document.querySelectorAll(".bg_gray").length) > 0 ? parseInt(document.querySelectorAll(".bg_gray").length) : "";
        
        setTimeout(() => {
            window.location.href = `http://127.0.0.1:8000/order_details/${id}`;
        }, 100);
        

    }
    
    document.querySelector(".no_of_orders").innerHTML = "All Orders: " + parseInt(document.querySelectorAll(".appended_orders .col-xl-12").length);

    // Enable pusher logging - don't include this in production
    Pusher.logToConsole = true;

    var pusher = new Pusher('8fc4eda510535c9706c4', {
      cluster: 'eu'
    });

    var channel = pusher.subscribe('my-channel');
    channel.bind('my-event', function(data) {
      //alert(JSON.stringify(data));

      new_orders.push({order_id : data.order_id , no_of_orders : data.no_of_orders})
      localStorage.setItem("new_orders" , JSON.stringify(new_orders));

      var order_btn = ``;

      order_btn = `` + `

        <div class='col-xl-12'>
            <div class='py-3 my-3 text-center order_id_div_${data.order_id} bg_gray'>
                <button class='btn add_to_cart_btn' onclick='seeOrderDetails(${data.order_id})'>Order ${data.no_of_orders}</button>
            </div>
        </div>

      `

      $(".appended_orders").prepend(order_btn);
      document.querySelector(".no_of_orders").innerHTML = `All Orders: ${data.no_of_orders}`;

    });

    var channel = pusher.subscribe('order-cancelled-channel');
    channel.bind('order-cancelled-event', function(data) {

        //alert(data.order_id);

        cancelled_orders.push({order_id : data.order_id});
        localStorage.setItem("cancelled_orders" , JSON.stringify(cancelled_orders));
        var current_cancelled_order = document.querySelector(`.order_id_div_${data.order_id}`);

        
        if (current_cancelled_order && current_cancelled_order.classList.contains("bg_gray")) {
            current_cancelled_order.classList.remove("bg_gray");
        }
        current_cancelled_order.classList.add("bg-danger");
        



      //alert(JSON.stringify(data));

      /*
      new_orders.push({order_id : data.order_id , no_of_orders : data.no_of_orders})
      localStorage.setItem("new_orders" , JSON.stringify(new_orders));
      */

      //var order_btn = ``;

      /*
      order_btn = `` + `

        <div class='col-xl-12'>
            <div class='py-3 my-3 text-center order_id_div_${data.order_id} bg_gray'>
                <button class='btn add_to_cart_btn' onclick='seeOrderDetails(${data.order_id})'>Order ${data.no_of_orders}</button>
            </div>
        </div>

      `
      */

      /*
      $(".appended_orders").prepend(order_btn);
      document.querySelector(".no_of_orders").innerHTML = `All Orders: ${data.no_of_orders}`;
      */

    });





    </script>

@endif


@endsection