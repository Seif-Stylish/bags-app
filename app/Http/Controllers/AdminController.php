<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\BagRequest;

class AdminController extends Controller
{
    public function bags()
    {
        $all_bags = DB::select("select * from bags");

        return view("bags" , compact("all_bags"));
    }

    public function create()
    {
        return view("create");
    }

    public function storeBag(BagRequest $request)
    {
        $data = $request->all();

        $photoName = uniqid() . "." . $request->image->extension();

        $request->image->move(public_path("/images/bags") , $photoName);

        $data = $request->except("image" , "_token");

        $data["image"] = $photoName;

        DB::table("bags")->insert($data);

        return redirect()->route("bags")->with("success" , "bag added successfully");
    }

    public function update($id)
    {
        $bag = DB::select("select * from bags where id = $id");

        $bag = $bag[0];

        return view("update" , compact("bag"));
    }

    public function edit(Request $request , $id)
    {
        $rules = [
            "name" => ["required" , "string" , "unique:bags,name,$id,id" , "min:3" , "max:50"],
            "price" => ["required" , "integer"],
            "description" => ["required" , "string" , "min:3" , "max:10000"],
            "image" => ["max:1000" , "mimes:png,jpg,jpeg"]
        ];

        $request->validate($rules);

        $data = $request->all();

        $data = $request->except("_token" , "_method");

        $bag = DB::select("select * from bags where id = $id")[0];

        if(isset($data["image"]))
        {
            $previousImage = $bag->image;
        
            if(file_exists(public_path("/images/bags/$previousImage")))
            {
                unlink(public_path("/images/bags/$previousImage"));
            }

            $photoName = uniqid() . "." . $request->image->extension();

            $request->image->move(public_path("/images/bags") , $photoName);

            $data["image"] = $photoName;   
        }

        DB::table("bags")->where("id", $id)->update($data);

        return redirect()->route("bags")->with("success" , "updated successfully");
    }

    public function delete($id)
    {
        $bag = DB::select("select * from bags where id = $id")[0];

        $bagImage = $bag->image;

        if(file_exists(public_path("/images/bags/$bagImage")))
        {
            unlink(public_path("/images/bags/$bagImage"));
        }

        DB::table("bags")->where("id", $id)->delete();

        return redirect()->route("bags")->with("success" , "deleted successfully");

    }


    public function markOrderSeen($id)
    {
        $order = DB::select("select * from orders where id = $id");

        dd(count($order));

        if ($order) {
            $order->isSeen = 1;
            $order->save();
            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'not found'], 404);
    }


}
