
    <x-form.input
        label="Product Name"
        class="form-control-lg"
        name="name"
        :value="old('name', $product->name)" />
</div>
@if (auth()->user()->super_admin)
    <div class="mb-3">
        <label for="store_id" class="form-label">Store</label>

        <select name="store_id" id="store_id" class="form-control" required>
            <option value="">Choose Store</option>

            @foreach ($stores as $store)
                <option value="{{ $store->id }}"
                    @selected(old('store_id', $product->store_id) == $store->id)>
                    {{ $store->name }}
                </option>
            @endforeach
        </select>

        @error('store_id')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
@endif
<div class="form-group">
    <label for="category_id">Category</label>
    <select name="category_id" id="category_id" class="form-control form-select">
        <option value="">Primary Category</option>

        @foreach(App\Models\Category::all() as $category)
        <option value="{{ $category->id }}"
            @selected(old('category_id', $product->category_id) == $category->id)>
            {{ $category->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label for="description">Description</label>
    <x-form.textarea
        name="description"
        :value="old('description', $product->description)" />
</div>

<div class="form-group">
    <x-form.label id="image">Image</x-form.label>
    <x-form.input type="file" name="image" accept="image/*" />

    @if($product->image)
    <img
        src="{{ asset('storage/' . $product->image) }}"
        alt="{{ $product->name }}"
        height="60" />
    @endif
</div>

<div class="form-group">
    <x-form.input
        label="Price"
        name="price"
        :value="old('price', $product->price)" />
</div>

<div class="form-group">
    <x-form.input
        label="Compare Price"
        name="compare_price"
        :value="old('compare_price', $product->compare_price)" />
</div>
<div class="mb-3">
    <label for="quantity" class="form-label">Quantity</label>
    <input
        type="number"
        name="quantity"
        id="quantity"
        class="form-control @error('quantity') is-invalid @enderror"
        value="{{ old('quantity', $product->quantity ?? 0) }}"
        min="0"
        required
    >
    @error('quantity')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <x-form.input
        label="Tags"
        name="tags"
        :value="old('tags', $tags)"
        data-tagify="true" />
</div>

<div class="form-group">
    <label for="status">Status</label>
    <div>
        <x-form.radio
            name="status"
            :checked="old('status', $product->status)"
            :options="[
                'active' => 'Active',
                'draft' => 'Draft',
                'archived' => 'Archived'
            ]" />
    </div>
</div>

<div class="form-group">
    <button type="submit" class="btn btn-primary">
        {{ $button_label ?? 'Save' }}
    </button>
</div>

@push('styles')
<link href="{{ asset('dist/css/tagify.css') }}" rel="stylesheet">

<style>
    .tagify {
        width: 100%;
        min-height: 32px !important;
        padding: 1px 6px !important;
        display: flex;
        align-items: center;
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: .25rem;
    }

    .tagify.tagify--focus {
        background: #fff !important;
        border-color: #80bdff !important;
        box-shadow: 0 0 0 .007rem #80bdff !important;
    }

    .tagify__input {
        margin: 0 !important;
        padding: 0 !important;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('dist/js/tagify.js') }}"></script>
<script src="{{ asset('dist/js/tagify.polyfills.min.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputElm = document.querySelector('[name="tags"]');

        if (inputElm && !inputElm.tagify) {
            new Tagify(inputElm);
        }
    });
</script>
@endpush

