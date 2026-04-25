@extends('layouts.admin')
@section('heading', 'New Category')
@section('content')
<h1 class="text-2xl font-bold text-slate-900">New category</h1>
<form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-slate-200 bg-white p-6">
    @include('admin.categories._form', ['category' => null])
</form>
@endsection
