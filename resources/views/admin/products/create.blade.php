@extends('layouts.admin')
@section('heading', 'New Product')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">New product</h1>
<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
    @include('admin.products._form', ['product' => null])
</form>
@endsection
