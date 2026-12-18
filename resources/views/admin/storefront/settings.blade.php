@extends('layouts.admin')

@section('title', 'Storefront settings')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">STOREFRONT / HERO</span>
        <h1>Homepage hero</h1>
        <p>Choose the image customers see behind the Smart and reliable message.</p>
    </div>
</div>

<form class="admin-form" method="POST" action="{{ route('admin.storefront.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="form-main">
        <section class="form-card hero-settings-card">
            <div class="form-section-title"><span>01</span><div><b>Hero background image</b><small>Use a wide JPG, PNG, or WebP image. Maximum size 10 MB.</small></div></div>
            @if($heroBackgroundUrl)
                <div class="hero-settings-preview"><img src="{{ $heroBackgroundUrl }}" alt="Current homepage hero background"><span>Current hero background</span></div>
            @else
                <div class="hero-settings-empty"><b>Using featured product image</b><span>The first featured product is currently used as the hero background.</span></div>
            @endif
            <label class="hero-settings-upload">Upload a new background
                <input type="file" name="hero_background" accept="image/jpeg,image/png,image/webp">
                <small>Images are stored in Cloudflare R2.</small>
                @error('hero_background')<small class="field-error">{{ $message }}</small>@enderror
            </label>
            @if($heroBackgroundUrl)
                <label class="hero-settings-remove"><input type="checkbox" name="remove_hero_background" value="1"> Remove the uploaded background and use a featured product instead</label>
            @endif
        </section>
    </div>
    <aside class="form-aside">
        <section class="form-card">
            <div class="form-section-title"><span>02</span><div><b>Save your changes</b><small>The new image will appear on the public storefront.</small></div></div>
            <button class="button button-dark button-large" type="submit">Save hero image <span>&rarr;</span></button>
        </section>
    </aside>
</form>
<style>
.hero-settings-card{display:grid;gap:18px}.hero-settings-preview{position:relative;overflow:hidden;border-radius:10px;background:#f1f5fb}.hero-settings-preview img{display:block;width:100%;height:240px;object-fit:cover}.hero-settings-preview span{position:absolute;left:12px;bottom:12px;padding:6px 10px;border-radius:5px;background:#14243bcc;color:white;font-size:12px}.hero-settings-empty{display:grid;gap:5px;padding:18px;border:1px dashed #d9e3f1;border-radius:8px;background:#f8faff}.hero-settings-empty b{font-size:14px}.hero-settings-empty span,.hero-settings-upload>small{color:#7b879b;font-size:12px}.hero-settings-upload{display:grid;gap:8px;font-size:13px;font-weight:700}.hero-settings-upload input{max-width:100%;padding:11px;border:1px solid #e3e8f1;border-radius:8px;background:#fff}.hero-settings-remove{display:flex;align-items:flex-start;gap:8px;color:#6b788d;font-size:12px}.hero-settings-remove input{margin-top:3px;accent-color:#0078fd}.hero-settings-card+.form-card .button{width:100%}@media(max-width:640px){.hero-settings-preview img{height:170px}}
</style>
@endsection
