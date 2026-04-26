@extends('layouts.shop')

@section('title', ($user->pharmacy_name ?? $user->name) . ' — PharmaPaws')

@section('content')
<div class="bg-slate-50 py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Chemist Header -->
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="h-32 bg-gradient-to-r from-emerald-500 to-blue-600"></div>
            <div class="px-8 pb-8">
                <div class="relative flex flex-col items-center sm:flex-row sm:items-end sm:gap-6">
                    <div class="-mt-16 h-32 w-32 overflow-hidden rounded-2xl border-4 border-white bg-slate-100 shadow-md">
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-4xl font-bold text-slate-300">
                                {{ strtoupper(substr($user->pharmacy_name ?? $user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="mt-6 flex-1 text-center sm:mt-0 sm:text-left">
                        <h1 class="text-3xl font-bold text-slate-900">{{ $user->pharmacy_name ?? $user->name }}</h1>
                        <p class="mt-1 flex items-center justify-center gap-2 text-slate-500 sm:justify-start">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $user->pharmacy_address ?? 'Medical City' }}
                        </p>
                    </div>
                    <div class="mt-6 flex gap-3">
                        @auth
                            @if(auth()->id() !== $user->id)
                                <form action="{{ route('chat.initiate') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $user->id }}">
                                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        Message Chemist
                                    </button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                Login to Message
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="mt-8 grid gap-8 border-t border-slate-100 pt-8 lg:grid-cols-3">
                    <div class="lg:col-span-2">
                        <h2 class="text-xl font-bold text-slate-900">About the Pharmacy</h2>
                        <p class="mt-4 text-slate-600 leading-relaxed">
                            Welcome to {{ $user->pharmacy_name ?? $user->name }}. We are dedicated to providing high-quality healthcare products and professional service to our community. Browse our curated selection of medications, health supplements, and pet care supplies.
                        </p>
                        
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <div class="text-xs font-semibold uppercase text-slate-400">Total Products</div>
                                <div class="mt-1 text-2xl font-bold text-slate-900">{{ $products->total() }}</div>
                            </div>
                            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                                <div class="text-xs font-semibold uppercase text-slate-400">Status</div>
                                <div class="mt-1 flex items-center gap-2 text-2xl font-bold text-emerald-600">
                                    <span class="h-3 w-3 rounded-full bg-emerald-500"></span>
                                    Verified Chemist
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Contact Info</h2>
                        <ul class="mt-4 space-y-4">
                            <li class="flex items-start gap-3">
                                <div class="mt-1 rounded-full bg-slate-100 p-2 text-slate-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-400 uppercase">Email</div>
                                    <div class="text-slate-900">{{ $user->email }}</div>
                                </div>
                            </li>
                            @if($user->phone)
                            <li class="flex items-start gap-3">
                                <div class="mt-1 rounded-full bg-slate-100 p-2 text-slate-500">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-400 uppercase">Phone</div>
                                    <div class="text-slate-900">{{ $user->phone }}</div>
                                </div>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chemist Products -->
        <div class="mt-12">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-slate-900">Products from this Chemist</h2>
            </div>
            
            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($products as $product)
                    @include('shop.partials.product-card', ['product' => $product])
                @endforeach
            </div>

            <div class="mt-12">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
