@extends('layouts.app')
@section('title', $product->name)
@section('content')
<p><a href="{{ route('shop.index') }}">&larr; Kembali ke Katalog</a></p>
<div class="card">
<div class="row" style="align-items:flex-start;gap:24px">
@if($product->image_path)
<img style="width:280px;max-width:100%;border-radius:8px;border:1px solid #ddd" src="{{ asset('storage/'.$product->image_path) }}" alt="{{ $product->name }}">
@endif
<div style="flex:1">
<div class="muted">{{ $product->category->name }} • SKU {{ $product->sku }}</div>
<h1>{{ $product->name }}</h1>
<h2>Rp{{ number_format($product->price, 0, ',', '.') }}</h2>
<p>{{ $product->description ?: 'Belum ada deskripsi produk.' }}</p>
<p><strong>Status Stok:</strong> {{ $product->stock > 0 ? $product->stock.' tersedia' : 'Stok habis' }}</p>
</div>
</div>
</div>

@if($related->isNotEmpty())
<h3>Produk Terkait</h3>
<div class="grid">
@foreach($related as $item)
<div class="card">
<div class="muted">{{ $item->sku }}</div>
<h4><a href="{{ route('shop.show', $item) }}">{{ $item->name }}</a></h4>
<div>Rp{{ number_format($item->price, 0, ',', '.') }}</div>
</div>
@endforeach
</div>
@endif
@endsection