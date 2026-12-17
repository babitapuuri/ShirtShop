<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AdminController; 

Route::get('/', function () {
    return redirect()->route('user.loginpage');
});
Route::group(['prefix'=>'user'],function(){
    Route::group(['middleware'=>'guest'],function(){
        Route::get('/login',[UserController::class,'loginpage'])->name('user.loginpage'); 
        Route::post('/login',[UserController::class,'login'])->name('user.login'); 
        Route::get('/register',[UserController::class,'registerpage'])->name('user.registerpage');
        Route::post('/register',[UserController::class,'register'])->name('user.register'); 
        Route::get('/',[UserController::class,'homepage'])->name('user.home');
        Route::get('/shop',[UserController::class,'shoppage'])->name('user.shop');
        Route::get('/contact-us',[UserController::class,'contactuspage'])->name('user.contact');
        Route::get('/about-us',[UserController::class,'aboutpage'])->name('user.about'); 
        Route::get('/cloth/{id}',[UserController::class,'clothdetailpage'])->name('user.clothpage');
    });
    Route::group(['middleware'=>'auth'],function(){

        Route::get('/cart',[UserController::class,'cartpage'])->name('user.cart');
        Route::post('/cart/{id}',[UserController::class,'addtoCart'])->name('user.addtoCart');
        Route::delete('/cart/{id}',[UserController::class,'removeCartItem'])->name('user.removeCartItem'); 
        Route::get('/profile',[UserController::class,'profilepage'])->name('user.profile');

        Route::get('/myorders',[UserController::class,'orderspage'])->name('user.orders');
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout/khalti', [CheckoutController::class, 'initiatePayment'])->name('checkout.khalti');
        Route::get('/payment/callback', [CheckoutController::class, 'paymentCallback'])->name('payment.callback');
        Route::get('/order/success', [CheckoutController::class, 'success'])->name('order.success');
        Route::get('/order/failed', [CheckoutController::class, 'failed'])->name('order.failed');
        Route::get('/logout',[UserController::class,'logout'])->name('user.logout');
    });
});
Route::group(['prefix'=>'admin'],function(){
    Route::get('/login',[AdminController::class,'loginpage'])->name('admin.loginpage');
    Route::post('/login',[AdminController::class,'login'])->name('admin.login');
    Route::group(['middleware'=>'admin.auth'],function(){
        Route::get('/dashboard',[AdminController::class,'dashboard'])->name('admin.dashboard');
        Route::get('/products',[AdminController::class,'products'])->name('admin.products');
        Route::post('/add-product',[AdminController::class,'addProduct'])->name('admin.addproduct');
    
        Route::get('/product/{id}',[AdminController::class,'uProductpage'])->name('admin.editproductpage');

        Route::get('/category/{id}',[AdminController::class,'uCategoryPage'])->name('admin.editCategorypage');

        Route::get('/orders',[AdminController::class,'orders'])->name('admin.orders');
        Route::get('/contacts',[AdminController::class,'contacts'])->name('admin.contacts');
        Route::get('/logout',[AdminController::class,'logout'])->name('admin.logout');
    });
});