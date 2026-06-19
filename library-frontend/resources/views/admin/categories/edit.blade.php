@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">

    Edit Category

</h1>

<div class="bg-white rounded-xl shadow p-6">

<form
    action="/admin/categories/{{ $category['id'] }}"
    method="POST">

    @csrf
    @method('PUT')

    <input
        type="text"
        name="name"
        value="{{ $category['name'] }}"
        class="w-full border p-3 rounded-lg">

    <button
        class="mt-4 bg-indigo-600 text-white px-6 py-3 rounded-lg">

        Update Category

    </button>

</form>

</div>

@endsection
