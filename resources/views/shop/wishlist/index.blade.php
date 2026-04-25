@extends('layouts.shop')

@section('title', 'Wishlist — PharmaPaws')

@section('content')
<section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold text-slate-900">My wishlist</h1>

    @if ($products->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
            Your wishlist is empty. Browse <a href="{{ route('products.index') }}" class="font-semibold text-emerald-600">our catalog</a> to add favorites.
        </div>
    @else
        <div class="mt-6 grid gap-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($products as $product)
                @include('shop.partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    @endif
</section>
@endsection
