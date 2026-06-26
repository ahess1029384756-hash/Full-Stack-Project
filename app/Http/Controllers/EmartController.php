<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Message;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class EmartController extends Controller
{
    public function index(){
         $products= Product::with("cat","image")->paginate(1);
         return view('e-commerce.pages.index',compact("products") );

    }

    public function index2(){
        return view("e-commerce.pages.index2");

    }

    public function product_details($id){
        $product=Product::with('image','cat')->find($id);
        return view("e-commerce.pages.details",compact('product'));

    }

    public function contact(){
        return view("e-commerce.pages.contact");

    }


public function message_store(Request $request){
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:255',
        'message' => 'required|string|max:1000',
    ]);

    Message::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'message' => $request->message,
        'view' => 'unread',
    ]);

    return "<div class='alert alert-success'>ur message sent successfully</div>";
}

    public function login_form(){
        return view('e-commerce.pages.login');

    }

    public function login_check(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($request->only('email', 'password'))) {
            return to_route('index');
        }

        return back()->withErrors(['email' => 'Invalid email or password.']);
    }

    public function register_form(){
        return view('e-commerce.pages.register');
    }

    public function register_store(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        Auth::guard('web')->login($user);

        return to_route('index');
    }

    public function logout(){
        Auth::guard('web')->logout();

        return to_route('user.login_form');
    }

    public function add_to_cart(Request $request){
        if (! Auth::guard('web')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first to add items to cart.',
                'redirect' => route('user.login_form'),
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $user_id = Auth::guard('web')->id();
        $product_id = $request->product_id;

        $cart = Cart::where('user_id', $user_id)
            ->where('product_id', $product_id)
            ->first();

        if ($cart) {
            $cart->increment('count');
        } else {
            Cart::create([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'count' => 1,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully.',
            'cartCount' => Cart::where('user_id', $user_id)->sum('count'),
        ]);
    }

    public function remove_from_cart(Request $request){
        if (! Auth::guard('web')->check()) {
            return response()->json(['success' => false], 401);
        }

        $request->validate([
            'cart_id' => 'required|exists:carts,id',
        ]);

        $cart = Cart::where('id', $request->cart_id)
            ->where('user_id', Auth::guard('web')->id())
            ->firstOrFail();

        $cart->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart.',
        ]);
    }
}
