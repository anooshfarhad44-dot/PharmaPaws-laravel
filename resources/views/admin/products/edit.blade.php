@extends('layouts.admin')
@section('heading', 'Edit Product')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">Edit product</h1>
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
    @method('PATCH')
    @include('admin.products._form', ['product' => $product])
</form>
@endsection
