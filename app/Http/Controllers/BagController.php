<?php

namespace App\Http\Controllers;

use App\Events\NotificationAdded;
use App\Events\OrderCancelled;
use App\Events\OrderCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AdminController;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Session;

class BagController extends Controller
{
    /*
    public function index()
    {
        $auth_user = DB::select("select * from users where id = ".Auth::user()->id)[0];

        return view("index" , compact("auth_user"));
    }
    */

    public function allBags(AdminController $adminController)
    {
        return $adminController->bags();
    }

    public function bagDetails($id)
    {
        if((int)$id <= 0)
        {
            return redirect()->route("allBags");
        }

        $bag_details = DB::select("select * from bags where id = $id");

        if(count($bag_details) <= 0)
        {
            return redirect()->route("allBags");
        }

        $bag_details = $bag_details[0];

        return view("bagDetails" , compact("bag_details"));
    }

    public function addToCart(Request $request , $id)
    {
        if(!Auth::check())
        {
            return redirect()->route("login");
        }

        if((int)$id <= 0)
        {
            return redirect()->route("allBags");
        }

        $bag_details = DB::select("select * from bags where id = $id");

        if(count($bag_details) <= 0)
        {
            return redirect()->route("allBags");
        }

        $exists_in_cart = DB::select("select * from cart where user_id = ".Auth::user()->id. " and bag_id = $id");

        if(count($exists_in_cart) > 0)
        {
            return redirect()->route("cart");
        }

        // add_to_cart
        // buy_it_now

        $rules = [
            "quantity" => ["required" , "integer" , "min:1"]
        ];

        $request->validate($rules);

        $data = $request->except("_token");

        $bag_id = $id;
        $user_id = Auth::user()->id;
        $quantity = $data["quantity"];

        if($data["add_product_btn"] == "add_to_cart")
        {
            DB::insert("insert into cart(user_id , bag_id , quantity) values($user_id , $bag_id , $quantity)");

            // $cart_route = route("cart");
            // $bags_route = route("allBags");

            return redirect()->route("cart");
        }

        else
        {
            Session::put("buy_it_now" , ["bag_id" => (int)$bag_id , "quantity" => (int)$quantity]);
            return redirect()->route("order_data");
        }

        

        //return redirect()->route("allBags")->with("success" , "Added to Cart Successfully");
        //return redirect()->route("bagDetails" , $id)->with("success" , "<div class='py-2'><p class='text-success'>Added to Cart Successfully</p><a class='btn btn-success mx-3' href='$cart_route'>Go To Cart</a><a class='btn btn-primary mx-3' href='$bags_route'>Continue Shopping</a></div>");
    }

    public function removeFromCart($id)
    {

        if(!Auth::check())
        {
            return redirect()->route("login");
        }

        if((int)$id <= 0)
        {
            return redirect()->route("allBags");
        }

        $bag_details = DB::select("select * from bags where id = $id");

        if(count($bag_details) <= 0)
        {
            return redirect()->route("allBags");
        }

        $exists_in_cart = DB::select("select * from cart where user_id = ".Auth::user()->id. " and bag_id = $id");

        if(count($exists_in_cart) <= 0)
        {
            return redirect()->route("cart");
        }

        $bag_details = DB::select("select * from bags where id = $id");

        if(count($bag_details) <= 0)
        {
            return redirect()->route("allBags");
        }

        $bag_id = $id;
        $user_id = Auth::user()->id;

        DB::delete("delete from cart where user_id = $user_id and bag_id = $bag_id");

        return redirect()->route("cart");

        //return redirect()->route("allBags")->with("success" , "Removed from Cart Successfully");
    }

    public function cart()
    {
        $cart = DB::select("select b.* , c.quantity from cart c , bags b where user_id = ".Auth::user()->id . " and b.id = c.bag_id ");

        //dd($cart);

        return view("cart" , compact("cart"));
    }

    public function order(Request $request)
    {
        $cart_bags = DB::select("select * from cart where user_id = ".Auth::user()->id);

        $rules = [];

        for($i = 1; $i <= count($cart_bags); $i++)
        {
            $rules["quantity_$i"] = ["required" , "integer" , "min:1"];
        }

        $request->validate($rules);

        for($i = 0; $i < count($cart_bags); $i++)
        {
            $c = $i + 1;
            if($cart_bags[$i]->quantity != $request["quantity_$c"])
            {
                DB::update("update cart set quantity = ".$request["quantity_$c"] . " where user_id = ".Auth::user()->id . " and bag_id = ".$cart_bags[$i]->bag_id);
            }
        }

        //Session::put("order_info" , $request->all());

        session()->forget("buy_it_now");

        return redirect()->route("order_data");
    }

    public function order_data()
    {
        /*
        if(!session()->has("order_info"))
        {
            return redirect()->back();
        }
        */
        return view("order_data");
    }

    public function submit_order(Request $request)
    {
        $rules = [
            "address" => ["required" , "string" , "min:3" , "max:50"],
            "phone_number" => ["required" , "regex:/^01[0125][0-9]{8}$/"]
        ];

        $request->validate($rules);

        $data = $request->except("_token");
    
        $data["user_id"] = Auth::user()->id;

        $cart_bags = DB::select("select * from cart where user_id = ".Auth::user()->id);

        if(session()->has("buy_it_now"))
        {
            $order_id = DB::table("orders")->insertGetId($data);

            $bag_id = session("buy_it_now")["bag_id"];
            $bag_price = DB::select("select price from bags where id = ".session("buy_it_now")["bag_id"])[0]->price * session("buy_it_now")["quantity"];
            $quantity = session("buy_it_now")["quantity"];
            $quantity = (int) $quantity;
            DB::insert("insert into order_bag(order_id , bag_id , quantity) values($order_id , $bag_id , $quantity)");

            DB::update("update orders set price = $bag_price where id = $order_id");

            //DB::delete("delete from cart where user_id = ".Auth::user()->id);

            session()->forget("buy_it_now");

            $no_of_orders = DB::select("select count(*) as no_of_orders from orders")[0]->no_of_orders;
            $no_of_unseen_orders = DB::select("select count(*) as no_of_unseen_orders from orders where isSeen = 0")[0]->no_of_unseen_orders;

            event(new NotificationAdded($no_of_unseen_orders));

            event(new OrderCreated($order_id , $no_of_orders));

            return redirect()->route("allBags")->with("success" , "Ordered Successfully");
        }

        else
        {
            $order_id = DB::table("orders")->insertGetId($data);

            $total_cost = 0;
                
            for($i = 0; $i < count($cart_bags); $i++)
            {
                $bag_price = DB::select("select price from bags where id = ".$cart_bags[$i]->bag_id)[0]->price * $cart_bags[$i]->quantity;
                $total_cost = $total_cost + $bag_price;

                $bag_id = $cart_bags[$i]->bag_id;
                $quantity = $cart_bags[$i]->quantity;
                $quantity = (int) $quantity;
                DB::insert("insert into order_bag(order_id , bag_id , quantity) values($order_id , $bag_id , $quantity)");
            }

            DB::update("update orders set price = $total_cost where id = $order_id");

            DB::delete("delete from cart where user_id = ".Auth::user()->id);

            //session()->forget("order_info");

            $no_of_orders = DB::select("select count(*) as no_of_orders from orders")[0]->no_of_orders;
            $no_of_unseen_orders = DB::select("select count(*) as no_of_unseen_orders from orders where isSeen = 0")[0]->no_of_unseen_orders;

            event(new NotificationAdded($no_of_unseen_orders));

            event(new OrderCreated($order_id , $no_of_orders));

            return redirect()->route("allBags")->with("success" , "Ordered Successfully");
        }        
    }
    
    public function my_previous_orders()
    {
        if(Auth::user()->isUser == 1)
        {
            $my_previous_orders = DB::select("select * from orders where user_id = ".Auth::user()->id);
        }
        else
        {
            $my_previous_orders = DB::select("select * from orders");
        }

        return view("my_previous_orders" , compact("my_previous_orders"));

    }

    public function order_details($id)
    {
        $order = DB::select("select * from orders where id = $id")[0];
        
        if(Auth::user()->isUser == 1)
        {
            if($order->user_id != Auth::user()->id)
            {
                return redirect()->back();
            }
        }

        $order_details = DB::select("select b.name , b.price , ob.quantity , b.price * ob.quantity as cost , o.phone_number from orders o , order_bag ob , bags b
        where o.id = ob.order_id and ob.bag_id = b.id
        and o.id = ".$order->id);

        if(Auth::user()->isUser == 0)
        {
            DB::update("update orders set isSeen = 1 where id = $order->id");

            $no_of_unseen_orders = DB::select("select count(*) as no_of_unseen_orders from orders where isSeen = 0")[0]->no_of_unseen_orders;

            event(new NotificationAdded($no_of_unseen_orders));
        }

        return view("order_details" , compact("order_details" , "order"));
    }

    public function cancel_order($id)
    {
        $order = DB::select("select * from orders where id = $id");
        if(count($order) <= 0)
        {
            return redirect()->back();
        }
        DB::update("update orders set isDeleted = 1 where id = $id");

        event(new OrderCancelled($id));

        return redirect()->route("my_previous_orders")->with("success" , "Order Cancelled Successfully");


    }

}
