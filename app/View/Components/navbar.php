<?php

namespace App\View\Components;

use App\Models\Cart;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class navbar extends Component
{
    public Collection $cart;

    public int $cartCount;

    public float $cartTotal;

    public function __construct()
    {
        if (Auth::guard('web')->check()) {
            $this->cart = Cart::where('user_id', Auth::guard('web')->id())
                ->with('product.image')
                ->get();

            $this->cartCount = (int) $this->cart->sum('count');

            $this->cartTotal = $this->cart->sum(function ($item) {
                return ($item->product->price ?? 0) * $item->count;
            });
        } else {
            $this->cart = collect();
            $this->cartCount = 0;
            $this->cartTotal = 0;
        }
    }

    public function render(): View|Closure|string
    {
        return view('components.navbar');
    }
}
