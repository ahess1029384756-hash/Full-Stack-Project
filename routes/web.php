<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EmartController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;












Route::get('/', [EmartController::class, "index"])->name('index');

Route::get('index2', [EmartController::class, 'index2'])->name('index2');

Route::get('contact', [EmartController::class, 'contact'])->name('contact');

Route::get('details/{id}', [EmartController::class, 'product_details'])->name('details');
Route::post('ms_store', [EmartController::class, 'message_store'])->name('store_ms');
Route::get('/login/form', [EmartController::class, 'login_form'])->name('user.login_form');
Route::post('/login/check', [EmartController::class, 'login_check'])->name('user.login_check');
Route::get('/register/form', [EmartController::class, 'register_form'])->name('user.register_form');
Route::post('/register/store', [EmartController::class, 'register_store'])->name('user.register_store');
Route::get('/logout', [EmartController::class, 'logout'])->name('logout');
Route::post('/add/cart', [EmartController::class, 'add_to_cart'])->name('add.to.cart');
Route::post('/remove/cart', [EmartController::class, 'remove_from_cart'])->name('remove.from.cart');























// Admin auth routes (must be outside AdminAuth middleware)
Route::prefix('dashbord')->group(function () {
    Route::get('login/admin', [AdminAuthController::class, 'login_form'])->name('admin.login.form');
    Route::post('login/admin/check', [AdminAuthController::class, 'login_check'])->name('admin.login.check');
});

//dashbord routing
Route::middleware(AdminAuth::class)->prefix('dashbord')->group(function(){
    Route::get('/', function () {
    return view('dashbord.pages.index');
})->name('dash.index');





Route::resource('admin' , AdminController::class);
Route::resource('cat' , CatController::class);
Route::resource('product' , ProductController::class);
Route::resource('message', MessageController::class)->only(['index', 'show', 'destroy']);


Route::get('logout/admin' , [AdminAuthController::class , "logout"])->name('admin.logout');

});
