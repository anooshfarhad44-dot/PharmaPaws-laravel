@extends('layouts.chemist')

@section('heading', 'New Product')

@section('content')
<div class="mb-6">
    <a href="{{ route('chemist.products.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">← Back to Products</a>
    <h1 class="mt-2 text-2xl font-bold text-slate-900">Add New Product</h1>
</div>

<div class="rounded-2xl border border-slate-200 bg-white shadow-sm overflow-hidden">
    <div class="border-b border-slate-200 bg-slate-50/50 px-6 py-4">
        <h2 class="text-sm font-semibold text-slate-700">Product Details</h2>
    </div>
    <form method="POST" action="{{ route('chemist.products.store') }}" enctype="multipart/form-data" class="p-6">
        @include('chemist.products._form', ['product' => null])
    </form>
</div>
@endsection
