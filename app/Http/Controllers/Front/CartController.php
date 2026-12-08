<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Repositories\Cart\CartModelRepository;
use App\Repositories\Cart\CartRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $repository = App::make(CartRepository::class);
        $items = $repository->get();
         $total = $repository->total();

    return view('front.products.cart', [
        'cart' => $items,
        'total' => $total,
    ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'int', 'exists:products,id'],
            'quantity' => ['nullable', 'int', 'min:1'],
        ]);
        $product = Product::findOrFail($request->post('product_id'));
        $repository = App::make(CartRepository::class);
        $repository->add($product, $request->post('quantity'));
        // dd('stored');
        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    /**
     * Display the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */

    protected $cart;

public function __construct(CartRepository $cart)
{
    $this->cart = $cart;
}
    public function update(Request $request, string $id)
    {


         $request->validate([
            'quantity' => ['required', 'int', 'min:1'],
        ]);

        $this->cart->update($id, $request->post('quantity'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $this->cart->delete($id);
        return response()->json([
            'message' => 'Item deleted',
        ]);
    }
}
