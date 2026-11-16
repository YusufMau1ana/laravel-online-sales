@extends('layouts.app')
@section('title','Katalog Produk')
@section('content')
<h1>Katalog Produk</h1>
<div class="card">
<form class="row" method="GET" action="{{ route('shop.index') }}">
<input class="input" style="max-width:240px" name="q" placeholder="Cari nama atau SKU..." value="{{ request('q') }}">
<select class="input" style="max-width:200px" name="category">
<option value="">Semua Kategori</option>
@foreach($categories as $category)
<option value="{{ $category->slug }}" @selected(request('category')===$category->slug)>{{ $category->name }}</option>
@endforeach
</select>
<input class="input" style="max-width:140px" type="number" min="0" name="min_price" placeholder="Harga min" value="{{ request('min_price') }}">
<input class="input" style="max-width:140px" type="number" min="0" name="max_price" placeholder="Harga maks" value="{{ request('max_price') }}">
<select class="input" style="max-width:170px" name="sort">
<option value="latest" @selected(request('sort','latest')==='latest')>Terbaru</option>
<option value="price_asc" @selected(request('sort')==='price_asc')>Harga Terendah</option>
<option value="price_desc" @selected(request('sort')==='price_desc')>Harga Tertinggi</option>
</select>
<label><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> Stok tersedia</label>
<button class="btn">Terapkan</button>
<a class="btn btn-secondary" href="{{ route('shop.index') }}">Reset</a>
</form>
</div>

@if($products->isEmpty())
<div class="card">Tidak ada produk yang cocok dengan filter saat ini.</div>
@else
<div class="grid">
@foreach($products as $product)
<div class="card">
@if($product->image_path)
<img class="thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
@endif
<div class="muted">{{ $product->category->name }} • {{ $product->sku }}</div>
<h3><a href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h3>
<div><strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong></div>
<div class="muted">{{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Stok habis' }}</div>
<div class="row" style="margin-top:8px">
<a class="btn btn-secondary" href="{{ route('shop.show', $product) }}">Detail</a>
</div>
</div>
@endforeach
</div>
<div style="margin-top:16px">{{ $products->links() }}</div>
@endif
@endsection