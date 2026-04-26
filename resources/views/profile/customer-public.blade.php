@extends('layouts.shop')

@section('title', $user->name . ' — Customer Profile')

@section('content')
<div class="bg-slate-50 py-12">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <div class="h-24 bg-gradient-to-r from-slate-700 to-slate-900"></div>
            <div class="px-8 pb-8">
                <div class="flex flex-col items-center sm:flex-row sm:items-end sm:gap-6">
                    <div class="-mt-12 h-24 w-24 overflow-hidden rounded-2xl border-4 border-white bg-slate-100 shadow-md">
                        <div class="flex h-full w-full items-center justify-center text-3xl font-bold text-slate-300">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </div>
                    <div class="mt-4 flex-1 text-center sm:mt-0 sm:text-left">
                        <h1 class="text-2xl font-bold text-slate-900">{{ $user->name }}</h1>
                        <p class="text-sm text-slate-500">Customer since {{ $user->created_at->format('M Y') }}</p>
                    </div>
                    <div class="mt-4">
                        <form action="{{ route('chat.initiate') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $user->id }}">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                Message Customer
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mt-8 border-t border-slate-100 pt-8">
                    <h2 class="text-lg font-bold text-slate-900">Contact Information</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-slate-50 bg-slate-50 p-4">
                            <div class="text-xs font-semibold uppercase text-slate-400">Email</div>
                            <div class="mt-1 font-medium text-slate-900">{{ $user->email }}</div>
                        </div>
                        @if($user->phone)
                        <div class="rounded-2xl border border-slate-50 bg-slate-50 p-4">
                            <div class="text-xs font-semibold uppercase text-slate-400">Phone</div>
                            <div class="mt-1 font-medium text-slate-900">{{ $user->phone }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="mt-8 rounded-2xl bg-amber-50 p-4 text-sm text-amber-800 border border-amber-100">
                    <div class="flex gap-3">
                        <svg class="h-5 w-5 flex-shrink-0 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p>Customer profiles are only visible to Chemists and Admins for order-related communication purposes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
