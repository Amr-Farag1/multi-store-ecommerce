<?php
namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if(Gate::denies ('categories.view')){
            abort(403);
        }


        $request = request();

        $categories = Category::with('parent')
        /*leftJoin('categories as parents',
        'parents.id',
        '=',
        'categories.parent_id'
    ) ->select([
        'categories.*',
        'parents.name as parent_name',
    ])*/
    // ->select('categories.*')
    // ->selectRaw('(SELECT COUNT(*) FROM products WHERE category_id = categories.id) as products_count')
    ->withCount('products as products_number')
    ->filter($request->query())
    ->orderBy('categories.id')
    ->paginate();    //return collection object
        return view('dashboard.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if(Gate::denies ('categories.create')){
            abort(403);
        }
        $parents  = Category::all();
        $category = new Category();
        return view('dashboard.categories.create', compact('parents', 'category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('categories.create');

        $request->validate(Category::rules(), [
            'unique' => 'This name is already exists!',
            'required' => 'This field is required!',
        ]);

        $request->merge([
            'slug' => Str::slug($request->name),
        ]);

        $data = $request->except('image');

        $data['image'] = $this->uploadImage($request);

        Category::create($data);

        return redirect()
            ->route('dashboard.categories.index')
            ->with('success', 'Category Created');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        if(Gate::denies ('categories.view')){
            abort(403);
        }
        return view('dashboard.categories.show',[
            'category' => $category
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        Gate::authorize('categories.update');
        try {
            $category = Category::findOrFail($id);
        } catch (Exception $e) {
            return redirect()->route('dashboard.categories.index')
                ->with('info', 'Category Not Found');
        }

        $parents = Category::where('id', '<>', $id)
            ->whereNull('parent_id')
            ->orWhere('parent_id', '<>', $id)
            ->get();

        return view('dashboard.categories.edit', compact('category', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, string $id)
    {
        Gate::authorize('categories.update');
        // $request->validate(Category::rules($id));
        $category = Category::findOrFail($id);

        $old_image     = $category->image;
        $data          = $request->except('image');
        $new_image = $this->uploadImage($request);
        if($new_image){
            $data['image'] = $new_image;
        }

        $category->update($data);

        if ($old_image && $new_image) {
            Storage::disk('public')->delete($old_image);
        }

        return Redirect::route('dashboard.categories.index')->with('success', 'Category Updated');
        // $category->fill($request->all())->save();

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Gate::authorize('categories.delete');
        $category = Category::findOrFail($id);
        $category->delete();

        // Category::destroy($id); اختصار للسطر اللي تحته
        // Category::where('id', '=', $id)->delete();

        return Redirect::route('dashboard.categories.index')->with('success', 'Category Deleted');

    }protected function uploadImage(Request $request)
    {
        if (! $request->hasFile('image')) {
            return;
        }

        $file = $request->file('image');

        $path = $file->store('uploads', [
            'disk' => 'public',
        ]);

        return $path;
    }
    public function trash(){
        $categories = Category::onlyTrashed()->paginate();
        return view('dashboard.categories.trash', compact('categories'));
    }
    public function restore(Request $request, $id){
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();
        return redirect()->route('dashboard.categories.trash')
        ->with('success', 'Category restored');
    }
    public function forceDelete(Request $request, $id){
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->forceDelete();
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        return redirect()->route('dashboard.categories.trash')
        ->with('success', 'Category deleted');

    }
}
