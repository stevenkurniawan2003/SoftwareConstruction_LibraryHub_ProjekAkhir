@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Manage Books
</h1>

<div class="bg-white rounded-xl shadow p-6">

    <form
        action="/admin/books"
        method="POST">

        @csrf

        <div class="grid md:grid-cols-2 gap-4">

            <input
                type="text"
                name="title"
                placeholder="Book Title"
                class="border p-3 rounded-lg">

            <input
                type="text"
                name="author"
                placeholder="Author"
                class="border p-3 rounded-lg">

            <input
                type="text"
                name="publisher"
                placeholder="Publisher"
                class="border p-3 rounded-lg">

            <input
                type="number"
                name="publication_year"
                placeholder="Year"
                class="border p-3 rounded-lg">

            <input
                type="number"
                name="stock"
                placeholder="Stock"
                class="border p-3 rounded-lg">

            <select
                name="category_id"
                class="border p-3 rounded-lg">

                @foreach($categories as $category)

                    <option
                        value="{{ $category['id'] }}">

                        {{ $category['name'] }}

                    </option>

                @endforeach

            </select>

        </div>

        <button
            class="mt-4 bg-indigo-600 text-white px-6 py-3 rounded-lg">

            Add Book

        </button>

    </form>

</div>

<div class="bg-white rounded-xl shadow mt-6 overflow-hidden">

<table class="w-full">

    <thead>

        <tr class="border-b bg-gray-50">

            <th class="p-4">Title</th>
            <th class="p-4">Author</th>
            <th class="p-4">Stock</th>
            <th class="p-4">Action</th>

        </tr>

    </thead>

    <tbody>

        @foreach($books as $book)

        <tr class="border-b">

            <td class="p-4">

                {{ $book['title'] }}

            </td>

            <td class="p-4">

                {{ $book['author'] }}

            </td>

            <td class="p-4">

                {{ $book['stock'] }}

            </td>

            <td class="p-4 flex gap-3">

                <a
                    href="/admin/books/{{ $book['id'] }}/edit"
                    class="text-blue-600">

                    Edit

                </a>

                <form
                    action="/admin/books/{{ $book['id'] }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="text-red-600">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</div>

@endsection
