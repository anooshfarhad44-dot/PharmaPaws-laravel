@extends('layouts.shop')

@section('title', $product->name . ' — PharmaPaws')

@section('content')
<section class="mx-auto mt-6 max-w-7xl px-4 sm:px-6 lg:px-8">
    <nav class="text-xs text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-emerald-600">Home</a>
        <span class="mx-1">/</span>
        <a href="{{ route('products.index') }}" class="hover:text-emerald-600">Shop</a>
        <span class="mx-1">/</span>
        <span class="text-slate-900">{{ $product->name }}</span>
    </nav>

    <div class="mt-6 grid gap-10 lg:grid-cols-2">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-emerald-50 to-blue-50">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
        </div>

        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">
                {{ $product->category->name ?? '' }}
            </p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">{{ $product->name }}</h1>
            @if ($product->brand)
                <p class="mt-1 text-sm text-slate-500">by {{ $product->brand }}</p>
            @endif

            <div class="mt-3 flex items-center gap-2 text-amber-500">
                @for ($i = 1; $i <= 5; $i++)
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="{{ $i <= round($product->rating) ? 'currentColor' : '#e2e8f0' }}"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.9-5.2-2.8-5.2 2.8 1-5.9L1.5 7.7l5.9-.9z"/></svg>
                @endfor
                <span class="text-sm text-slate-500">{{ number_format($product->rating, 1) }} · {{ $product->reviews_count }} reviews</span>
            </div>

            <div class="mt-6 flex items-end gap-3">
                <span class="text-4xl font-bold text-slate-900">${{ number_format($product->price, 2) }}</span>
                @if ($product->isOnSale())
                    <span class="text-lg text-slate-400 line-through">${{ number_format($product->compare_price, 2) }}</span>
                    <span class="rounded-full bg-rose-500 px-2 py-0.5 text-xs font-semibold text-white">Save {{ $product->discountPercent() }}%</span>
                @endif
            </div>

            @if ($product->requires_prescription)
                <div class="mt-4 rounded-xl border border-blue-200 bg-blue-50 p-3 text-sm text-blue-800">
                    <strong>Prescription required.</strong> A licensed pharmacist will verify your Rx before dispatch.
                </div>
            @endif

            <p class="mt-6 text-slate-600">{{ $product->short_description }}</p>

            <div class="mt-6 grid grid-cols-2 gap-4 rounded-2xl border border-slate-200 bg-slate-50/50 p-4 text-sm">
                <div><span class="text-slate-500">SKU:</span> <span class="font-semibold">{{ $product->sku }}</span></div>
                <div><span class="text-slate-500">Stock:</span> <span class="font-semibold {{ $product->stock > 0 ? 'text-emerald-600' : 'text-rose-500' }}">{{ $product->stock > 0 ? $product->stock . ' available' : 'Out of stock' }}</span></div>
                @if ($product->dosage)
                    <div><span class="text-slate-500">Dosage:</span> <span class="font-semibold">{{ $product->dosage }}</span></div>
                @endif
                @if ($product->weight)
                    <div><span class="text-slate-500">Weight:</span> <span class="font-semibold">{{ $product->weight }}</span></div>
                @endif
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-3">
                @if($product->user)
                    <div class="w-full mb-2">
                        <span class="text-xs text-slate-500 uppercase font-semibold">Sold by:</span>
                        <a href="{{ route('chemist.profile', $product->user) }}" class="text-sm font-bold text-emerald-600 hover:underline">
                            {{ $product->user->pharmacy_name ?? $product->user->name }}
                        </a>
                    </div>
                @endif
                <form method="POST" action="{{ route('cart.add', $product) }}" class="flex items-center gap-3">
                    @csrf
                    <div class="flex items-center rounded-full border border-slate-200">
                        <button type="button" onclick="this.nextElementSibling.stepDown()" class="px-3 py-2 text-slate-600">−</button>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-14 border-none bg-transparent text-center text-sm focus:outline-none focus:ring-0">
                        <button type="button" onclick="this.previousElementSibling.stepUp()" class="px-3 py-2 text-slate-600">+</button>
                    </div>
                    <button type="submit" @disabled($product->stock <= 0)
                            class="inline-flex items-center gap-2 rounded-full bg-emerald-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300">
                        Add to cart
                    </button>
                </form>

                @auth
                    <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full border px-4 py-2.5 text-sm font-semibold transition {{ $inWishlist ? 'border-rose-200 bg-rose-50 text-rose-600' : 'border-slate-200 text-slate-700 hover:border-rose-300 hover:text-rose-600' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>
                            {{ $inWishlist ? 'In Wishlist' : 'Add to Wishlist' }}
                        </button>
                    </form>

                    @if($product->user_id && $product->user_id !== auth()->id())
                        <form method="POST" action="{{ route('chat.initiate') }}">
                            @csrf
                            <input type="hidden" name="chemist_id" value="{{ $product->user_id }}">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                </svg>
                                Chat with Chemist
                            </button>
                        </form>
                    @endif
                @endauth
            </div>

            @if ($product->description)
                <div class="mt-8 prose prose-slate max-w-none text-sm">
                    <h3 class="text-base font-semibold text-slate-900">Description</h3>
                    <p class="text-slate-600">{{ $product->description }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Reviews --}}
    <section class="mt-16">
        <h2 class="text-xl font-bold text-slate-900">Customer Reviews</h2>
        <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_340px]">
            <div class="space-y-4">
                @forelse ($product->reviews as $review)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <div class="font-semibold text-slate-900">{{ $review->user->name ?? 'Anonymous' }}</div>
                            <div class="flex items-center gap-1 text-amber-500">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="{{ $i <= $review->rating ? 'currentColor' : '#e2e8f0' }}"><path d="M10 1.5l2.6 5.3 5.9.9-4.3 4.1 1 5.9-5.2-2.8-5.2 2.8 1-5.9L1.5 7.7l5.9-.9z"/></svg>
                                @endfor
                            </div>
                        </div>
                        @if ($review->title)
                            <div class="mt-2 font-semibold">{{ $review->title }}</div>
                        @endif
                        <p class="mt-2 text-sm text-slate-600">{{ $review->comment }}</p>
                        <p class="mt-2 text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</p>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
                        No reviews yet. Be the first to review this product.
                    </div>
                @endforelse
            </div>

            @auth
                <aside class="rounded-2xl border border-slate-200 bg-white p-5">
                    <h3 class="text-base font-semibold text-slate-900">Write a review</h3>
                    <form method="POST" action="{{ route('reviews.store', $product) }}" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label class="text-xs font-semibold uppercase text-slate-500">Rating</label>
                            <select name="rating" class="mt-1 w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                                @foreach ([5,4,3,2,1] as $r)
                                    <option value="{{ $r }}">{{ $r }} star{{ $r > 1 ? 's' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="text" name="title" placeholder="Title (optional)" class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        <textarea name="comment" rows="4" placeholder="Share your experience..." class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm"></textarea>
                        <button class="w-full rounded-lg bg-emerald-600 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Submit review</button>
                    </form>
                </aside>
            @else
                <aside class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-slate-600">
                    <a href="{{ route('login') }}" class="font-semibold text-emerald-600">Sign in</a> to leave a review.
                </aside>
            @endauth
        </div>
    </section>

    {{-- Related --}}
    @if ($related->isNotEmpty())
        <section class="mt-16">
            <h2 class="text-xl font-bold text-slate-900">Related products</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 md:grid-cols-4">
                @foreach ($related as $item)
                    @include('shop.partials.product-card', ['product' => $item])
                @endforeach
            </div>
        </section>
    @endif
</section>
@endsection
