@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">

    Edit Book

</h1>

<div class="bg-white rounded-xl shadow p-6">

<form
    action="/admin/books/{{ $book['id'] }}"
    method="POST">

    @csrf
    @method('PUT')

    <div class="grid md:grid-cols-2 gap-4">

        <input
            type="text"
            name="title"
            value="{{ $book['title'] }}"
            class="border p-3 rounded-lg">

        <input
            type="text"
            name="author"
            value="{{ $book['author'] }}"
            class="border p-3 rounded-lg">

        <input
            type="text"
            name="publisher"
            value="{{ $book['publisher'] }}"
            class="border p-3 rounded-lg">

        <input
            type="number"
            name="publication_year"
            value="{{ $book['publication_year'] }}"
            class="border p-3 rounded-lg">

        <input
            type="number"
            name="stock"
            value="{{ $book['stock'] }}"
            class="border p-3 rounded-lg">

        <select
            name="category_id"
            class="border p-3 rounded-lg">

            @foreach($categories as $category)

                <option
                    value="{{ $category['id'] }}"
                    @selected(
                        $book['category_id']
                        ==
                        $category['id']
                    )>

                    {{ $category['name'] }}

                </option>

            @endforeach

        </select>

    </div>

    <button
        class="mt-5 bg-indigo-600 text-white px-6 py-3 rounded-lg">

        Update Book

    </button>

</form>

</div>

@endsection
