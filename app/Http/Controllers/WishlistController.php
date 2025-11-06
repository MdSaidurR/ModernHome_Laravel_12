<?php

namespace App\Http\Controllers;
use Surfsidemedia\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;

class WishlistController extends Controller
{

    public function index(){
        $wishitems = Cart::instance('wishlist')->content();
        return view('front.wishlist', compact('wishitems'));
    }

     public function add_to_wishlist(Request $request){
       Cart::instance('wishlist')
        ->add(
            $request->id,
            $request->name,
            $request->quantity,
            $request->price,
            ['stock_status' => $request->stock_status]
        )
       ->associate('App\Models\Product');
        return redirect()->back();
     }

    public function clear_wishlist()
    {
        Cart::instance('wishlist')->destroy();
        session()->forget('wishlist'); // extra cleanup
        session()->save();
        return redirect()->back()->with('success', 'Wishlist cleared successfully!');
    }

      public function remove_item($rowId)
        {
            $product = Cart::instance('wishlist')->content()->get($rowId);

            if ($product) {
                Cart::instance('wishlist')->remove($rowId);
            }
            return redirect()->back();
        }


     public function move_to_cart($rowId)
        {
            $item = Cart::instance('wishlist')->get($rowId);

            if ($item) {
                Cart::instance('wishlist')->remove($rowId);

                $cartItem = Cart::instance('cart')->add($item->id, $item->name, 1, $item->price)
                    ->associate('App\Models\Product');

                $cartItem->setTaxRate(10);
            }

            return redirect()->back()->with('success', 'Item moved to cart successfully.');
        }
}
