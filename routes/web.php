<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MainController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/products', function () {
    return view('products');
});
Route::get('/about', function () {
   return view('about');
});
Route::get('/contact', function () {
   return view('contact');
});

// Routing through Controller
 Route::get('/index',[TestController::class,'index']);
 Route::get('/products/{id}',[MainController::class,'product']);

//  Routing through controller Group
//  Route::controller(MainController::class)->group(function(){
//    Route::get('/index','index');
//    Route::get('/products/{id}','product');
//  });


 Route::get('/raj-tamang',function(){
    return view('contact');
 });
 
 Route::prefix('admin')->group(function(){

    Route::get('/index', function(){
        return view('admin.index');
     });
     Route::get('/table', function(){
        return view('admin.table');
     });
     Route::get('/addproduct', function(){
      return view('admin.addproduct');
      Route::post('/addproduct',[MainController::class,'addProductController']);

   });
 });
 Route::fallback(function(){
    return view('/admin/404');

 });

 Route::get('/test',function(){
   return view('test');
});
