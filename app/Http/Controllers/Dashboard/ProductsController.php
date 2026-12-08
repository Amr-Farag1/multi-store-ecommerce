<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Jobs\ImportProducts;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->authorizeResource(Product::class, 'product');
    }
    public function index()
    {
        $products = Product::with(['category', 'store'])->paginate(10);

        return view('dashboard.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $product = new Product();
        $tags = '';

        $stores = Auth::user()->super_admin
            ? \App\Models\Store::all()
            : collect();

        return view('dashboard.products.create', compact('product', 'tags', 'stores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:products,name',
            'description' => 'required|string|max:1000',
            'price' => 'required|numeric|min:1',
            'compare_price' => 'nullable|numeric|min:1',
            'category_id' => 'nullable|integer|exists:categories,id',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif,bmp|max:10240',
            'tags' => 'nullable|json',
            'quantity' => 'required|integer|min:0',
        ]);

        $tags = json_decode($data['tags'] ?? '[]', true);

        unset($data['tags']);

        $user = Auth::user();

        if ($user->super_admin) {
            $data['store_id'] = $request->validate([
                'store_id' => 'required|integer|exists:stores,id',
            ])['store_id'];
        } else {
            if (! $user->store_id) {
                abort(403, 'You do not have an assigned store.');
            }

            $data['store_id'] = $user->store_id;
        }

        $data['image'] = $request->file('image')->store('products', 'public');
        $product = Product::create($data);

        $tagIds = [];

        foreach ($tags as $item) {
            if (empty($item['value'])) {
                continue;
            }

            $name = trim($item['value']);
            $slug = Str::slug($name);

            $tag = Tag::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            );

            $tagIds[] = $tag->id;
        }

        $product->tags()->sync($tagIds);

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $tags = implode(',', $product->tags()->pluck('name')->toArray());
        return view('dashboard.products.edit', compact('product', 'tags'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->except(['tags']);

        // Upload Image
        if ($request->hasFile('image')) {

            // Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // Store new image
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Update Product
        $product->update($data);

        // Update Tags
        $tags = json_decode($request->post('tags')) ?? [];
        $tags_ids = [];

        foreach ($tags as $item) {

            $name = $item->value;
            $slug = Str::slug($name);

            $tag = Tag::where('slug', $slug)->first();

            if (! $tag) {
                $tag = Tag::create([
                    'name' => $name,
                    'slug' => $slug,
                ]);
            }

            $tags_ids[] = $tag->id;
        }

        $product->tags()->sync($tags_ids);

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', 'Product updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // Delete Image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Delete Tags Pivot
        $product->tags()->detach();

        // Delete Product
        $product->delete();

        return redirect()
            ->route('dashboard.products.index')
            ->with('success', 'Product deleted successfully!');
    }
}
