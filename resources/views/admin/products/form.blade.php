@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'Add product')

@section('content')
<style>
.product-gallery-admin{grid-column:1/-1}.product-gallery-admin>b{display:block;margin-bottom:8px;font-size:11px}.product-gallery-admin-grid{display:flex;flex-wrap:wrap;gap:10px}.gallery-admin-image{width:100px;padding:6px;border:1px solid #e9eeed;border-radius:5px;background:#fbfcfc}.gallery-admin-image>img{display:block;width:100%;height:72px;object-fit:contain;background:#fff;border-radius:3px}.gallery-admin-image>span{display:flex;align-items:center;gap:5px;margin-top:6px;font-size:9px;color:#657277}.gallery-admin-image input{accent-color:#0078fd}
</style>
<div class="admin-heading">
    <div>
        <span class="eyebrow"><a href="{{ route('admin.products.index') }}">PRODUCTS</a> / {{ $product->exists ? 'EDIT ITEM' : 'NEW ITEM' }}</span>
        <h1>{{ $product->exists ? 'A little update.' : 'Add to the good stuff.' }}</h1>
        <p>Thoughtful details help customers choose with confidence.</p>
    </div>
</div>

<form class="admin-form" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="form-main">
        <section class="form-card">
            <div class="form-section-title"><span>01</span><div><b>The basics</b><small>Give this product a clear identity.</small></div></div>
            <div class="form-grid">
                <label class="span-2">Product name
                    <input name="name" value="{{ old('name', $product->name) }}" required maxlength="160" placeholder="e.g. Studio Wireless Headphones">
                    @error('name')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label>Category
                    <select name="category_id" required><option value="">Choose a category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>
                    @error('category_id')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label>SKU <span class="optional">optional</span>
                    <input name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Auto-generated if blank">
                    @error('sku')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="span-2">Description <span class="optional">optional</span>
                    <textarea name="description" rows="5" placeholder="What makes this a good find?">{{ old('description', $product->description) }}</textarea>
                    @error('description')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label class="span-2 upload-image-label">Product images <span class="optional">Select up to 12 JPG, PNG, or WebP files · max 5 MB each</span>
                    <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
                    @error('images')<small class="field-error">{{ $message }}</small>@enderror
                    @error('images.*')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                @if($product->image_src)
                    <div class="image-upload-preview">
                        <img src="{{ $product->image_src }}" alt="Primary product image">
                        <label><input type="checkbox" name="remove_image" value="1"> Remove primary image</label>
                    </div>
                @endif
                @if($product->exists && $product->images->isNotEmpty())
                    <div class="product-gallery-admin span-2"><b>Additional images</b><div class="product-gallery-admin-grid">
                        @foreach($product->images as $image)
                            <label class="gallery-admin-image"><img src="{{ $image->image_src }}" alt="Additional product view"><span><input type="checkbox" name="delete_images[]" value="{{ $image->id }}"> Remove</span></label>
                        @endforeach
                    </div></div>
                @endif
            </div>
        </section>

        <section class="form-card">
            <div class="form-section-title"><span>02</span><div><b>Price & availability</b><small>Help the team answer availability questions.</small></div></div>
            <div class="form-grid">
                <label>Price ({{ config('shop.currency') }})
                    <input type="number" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
                    @error('price')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label>Previous price <span class="optional">optional</span>
                    <input type="number" name="compare_at_price" step="0.01" min="0" value="{{ old('compare_at_price', $product->compare_at_price) }}">
                    @error('compare_at_price')<small class="field-error">{{ $message }}</small>@enderror
                </label>
                <label>Available stock
                    <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" required>
                    @error('stock')<small class="field-error">{{ $message }}</small>@enderror
                </label>
            </div>
        </section>
    </div>

    <aside class="form-aside">
        <section class="form-card">
            <div class="form-section-title"><span>03</span><div><b>Store visibility</b><small>Choose how this product appears.</small></div></div>
            <label class="toggle-row"><span><b>Show in store</b><small>Customers can discover this product.</small></span><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))></label>
            <label class="toggle-row"><span><b>Featured pick</b><small>Include it in the featured carousel.</small></span><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))></label>
        </section>
        <div class="form-actions">
            <button class="button button-dark button-large" type="submit">{{ $product->exists ? 'Save changes' : 'Add product' }} <span>→</span></button>
            <a href="{{ route('admin.products.index') }}">Cancel</a>
        </div>
    </aside>
</form>
@endsection
