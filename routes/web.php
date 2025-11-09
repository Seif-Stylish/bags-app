<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BagController;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// MAIL_FROM_NAME="${APP_NAME}"

Route::get("/" , [BagController::class , "allBags"])->middleware(["auth" , "isuser"])->name("index");
Route::get("all_products" , [BagController::class , "allBags"])->name("allBags");
Route::get("bagDetails/{id}" , [BagController::class , "bagDetails"])->name("bagDetails");
Route::get("cart" , [BagController::class, "cart"])->middleware(["auth" , "isuser"])->name("cart");
Route::post("addToCart/{id}" , [BagController::class, "addToCart"])->middleware(["auth" , "isuser"])->name("addToCart");
Route::get("removeFromCart/{id}" , [BagController::class, "removeFromCart"])->middleware(["auth" , "isuser"])->name("removeFromCart");
Route::post("order" , [BagController::class , "order"])->middleware(["auth" , "isuser"])->name("order");
Route::get("order_data" , [BagController::class , "order_data"])->middleware(["auth" , "isuser"])->name("order_data");
Route::post("submit_order" , [BagController::class , "submit_order"])->middleware(["auth" , "isuser"])->name("submit_order");
Route::get("my_previous_orders" , [BagController::class, "my_previous_orders"])->middleware("auth")->name("my_previous_orders");
Route::get("order_details/{id}" , [BagController::class , "order_details"])->middleware("auth")->name("order_details");
Route::delete("cancel_order/{id}" , [BagController::class, "cancel_order"])->middleware(["auth" , "isuser"])->name("cancel_order");


Route::get("bags" , [AdminController::class , "bags"])->middleware(["auth" , "isadmin"])->name("bags");
Route::get("create" , [AdminController::class , "create"])->middleware(["auth" , "isadmin"])->name("create");
Route::post("storeBag" , [AdminController::class , "storeBag"])->middleware(["auth" , "isadmin"])->name("storeBag");
Route::get("update/{id}" , [AdminController::class , "update"])->middleware(["auth" , "isadmin"])->name("update");
Route::put("edit/{id}" , [AdminController::class , "edit"])->middleware(["auth" , "isadmin"])->name("edit");
Route::get("delete/{id}" , [AdminController::class , "delete"])->middleware(["auth" , "isadmin"])->name("delete");


Auth::routes();


//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/*
Route::get("/home" , function()
{
    return redirect()->route("");
});
*/




Route::get('mark_order_seen/{id}', [AdminController::class, 'markOrderSeen'])->middleware(["auth" , "isadmin"]);
