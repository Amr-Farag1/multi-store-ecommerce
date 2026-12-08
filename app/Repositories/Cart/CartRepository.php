<?php


namespace App\Repositories\Cart;

use App\Models\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

interface CartRepository{
    public function get()  : Collection;
    public function add(Product $product, $quantity = 1);
    public function update($id, $quantity);
    public function delete($id);
    public function empty();
    public function total();

}
