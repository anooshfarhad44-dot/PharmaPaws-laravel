@extends('layouts.admin')
@section('heading', 'Edit Category')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">Edit category</h1>
<form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
    @method('PATCH')
    @include('admin.categories._form', ['category' => $category])
</form>
@endsection
