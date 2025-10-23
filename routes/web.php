<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('client.home');
});
Route::get('/shop', function() {
    return view('client.shop');
});
Route::get('/cart', function() {
    return view('client.cart');
});
Route::get('/checkout', function() {
    return view('client.checkout');
});
Route::get('/register', function() {
    return view('client.register');
});
Route::get('/signin', function() {
    return view('client.signin');
});

// Admin 
Route::get('/admin', [AdminController::class, 'home']);

// Route::get('/admin/categories', function() {return view('admin.categories');});
Route::get('/admin/addcategorie', function(){return view('admin.addcategorie');});

Route::get('/admin/sliders', function(){return view('admin.sliders');});
Route::get('/admin/addslider', function(){return view('admin.addslider');});

Route::get('/admin/orders', function(){return view('admin.orders');});

Route::get('/admin/products', function(){return view('admin.products');});
Route::get('/admin/addproduct', function(){return view('admin.addproduct');});

Route::post('/admin/savecategory', [CategoryController::class, 'savecategory']);

Route::get('/admin/categories', [CategoryController::class, 'getcategory']);

Route::delete('/admin/categories/{id}',[CategoryController::class, 'destroy']);

