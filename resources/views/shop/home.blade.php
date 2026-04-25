@extends('layouts.shop')

@section('title', 'PharmaPaws — Medicine & Pet Care, delivered.')

@section('content')
<section class="mx-auto mt-6 grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:gap-10 lg:px-8">
    <div class="flex flex-col justify-center">
        <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Free shipping over $50
        </span>
        <h1 class="mt-4 text-4xl font-bold leading-tight text-slate-900 sm:text-5xl">
            Medicine &amp; pet care, <span class="bg-gradient-to-r from-emerald-600 to-blue-600 bg-clip-text text-transparent">delivered with care.</span>
        </h1>
        <p class="mt-4 max-w-lg text-slate-600">From prescription refills to premium pet nutrition — PharmaPaws brings pharmacy and pet-store essentials to your door in one simple checkout.</p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('products.index', ['type' => 'medicine']) }}" class="rounded-full bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Shop Medicine</a>
            <a href="{{ route('products.index', ['type' => 'pet_food']) }}" class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 hover:border-emerald-300 hover:text-emerald-700">Shop Pet Food</a>
        </div>
        <div class="mt-8 grid grid-cols-3 gap-4 text-sm">
            <div>
                <div class="text-2xl font-bold text-slate-900">5k+</div>
                <div class="text-slate-500">Products</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-slate-900">24/7</div>
                <div class="text-slate-500">Support</div>
            </div>
            <div>
                <div class="text-2xl font-bold text-slate-900">Licensed</div>
                <div class="text-slate-500">Pharmacy</div>
            </div>
        </div>
    </div>
    <div class="relative grid grid-cols-2 gap-5">
        {{-- Medicine tile (top-left, offset down) --}}
        <div class="relative mt-8 aspect-[4/5] overflow-hidden rounded-3xl shadow-xl ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-2xl">
            <img src="{{ asset('assets/images/hero/hero-medicine.jpg') }}"
                 alt="Pharmacy medicine"
                 class="absolute inset-0 h-full w-full object-cover">
        </div>

        {{-- Pet food tile (bottom-right, offset up) --}}
        <div class="relative mb-8 aspect-[4/5] overflow-hidden rounded-3xl shadow-xl ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-2xl">
            <img src="{{ asset('assets/images/hero/hero-pets.jpg') }}"
                 alt="Happy dog and cat"
                 class="absolute inset-0 h-full w-full object-cover">
        </div>
    </div>
</section>

<section class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Shop by category</h2>
            <p class="text-sm text-slate-500">Hand-picked essentials for your family — human and furry.</p>
        </div>
    </div>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
        @foreach ($categories->take(10) as $cat)
            <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
               class="group rounded-2xl border border-slate-200 bg-white p-5 text-center transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl
                            {{ $cat->type === 'medicine' ? 'bg-emerald-50 text-emerald-600' : 'bg-orange-50 text-orange-600' }}">
                    @if ($cat->type === 'medicine')
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.5 20.5 a7 7 0 1 1 10-10 l-10 10z"/><path d="M8.5 8.5 l7 7"/></svg>
                    @else
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="10" r="2.2"/><circle cx="9" cy="5" r="2.2"/><circle cx="15" cy="5" r="2.2"/><circle cx="19" cy="10" r="2.2"/><path d="M8 16c0-2.8 1.8-5 4-5s4 2.2 4 5c0 2-1.3 3.5-4 3.5s-4-1.5-4-3.5z"/></svg>
                    @endif
                </div>
                <div class="mt-3 text-sm font-semibold text-slate-900 group-hover:text-emerald-700">{{ $cat->name }}</div>
                <div class="mt-0.5 text-xs text-slate-500">{{ $cat->type === 'medicine' ? 'Medicine' : 'Pet' }}</div>
            </a>
        @endforeach
    </div>
</section>

<section class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Featured products</h2>
            <p class="text-sm text-slate-500">Best-selling picks, loved by customers.</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">View all →</a>
    </div>
    <div class="mt-6 grid gap-5 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
        @foreach ($featured as $product)
            @include('shop.partials.product-card', ['product' => $product])
        @endforeach
    </div>
</section>

<section class="mx-auto mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="grid gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12 4 6h16l1 6"/><path d="M5 12v7h14v-7"/></svg>
            </div>
            <h3 class="mt-3 text-base font-semibold text-slate-900">Free delivery</h3>
            <p class="text-sm text-slate-600">On orders over $50. Fast dispatch within 24 hours.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2 4 5v7c0 5 3.5 9 8 10 4.5-1 8-5 8-10V5Z"/></svg>
            </div>
            <h3 class="mt-3 text-base font-semibold text-slate-900">Licensed &amp; trusted</h3>
            <p class="text-sm text-slate-600">All medicine sourced through certified suppliers.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="10" r="2.2"/><circle cx="9" cy="5" r="2.2"/><circle cx="15" cy="5" r="2.2"/><circle cx="19" cy="10" r="2.2"/><path d="M8 16c0-2.8 1.8-5 4-5s4 2.2 4 5c0 2-1.3 3.5-4 3.5s-4-1.5-4-3.5z"/></svg>
            </div>
            <h3 class="mt-3 text-base font-semibold text-slate-900">Pet-approved</h3>
            <p class="text-sm text-slate-600">Vet-recommended nutrition and treats for every pet.</p>
        </div>
    </div>
</section>
@endsection
