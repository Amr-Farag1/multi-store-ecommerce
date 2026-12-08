<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Http\Response;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::filter($request->query())
            ->with(['products' => function ($query) {
                $query->whereHas('store')
                    ->select(['id', 'name', 'category_id']);
            }])->paginate();
        return CategoryResource::collection($categories);
    }

    public function show(Category $category)
    {
        return new CategoryResource($category);
    }

    public function store(Request $request)
    {
        $validateor = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,inactive',
            'slug' => 'required|string|unique:categories,slug'
        ]);

        if ($request->hasFile('image')) {
            $validateor['image'] = $request->file('image')
                ->store('categories', 'public');
        }

        $category = Category::create($validateor);

        return response()->json($category, 201);
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->ignore($category->id),
            ],
            'description' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:active,inactive',
            'slug' => [
                'required',
                'string',
                Rule::unique('categories', 'slug')->ignore($category->id),
            ],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('categories', 'public');
        }

        $category->update($validated);

        return response()->json($category, 200);
    }

    public function destroy($id)
    {
        $result = Category::destroy($id);

        if ($result === 0) {
            return response()->json([
                'message' => 'No category with this ID',
            ], 404);
        }

        return response()->json([
            'message' => 'Category deleted successfully',
        ]);
    }
}
