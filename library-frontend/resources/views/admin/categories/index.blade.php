@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Manage Categories
</h1>

@if(session('success'))

<div
    class="bg-green-100
        text-green-700
        p-4
        rounded-lg
        mb-4">

        {{ session('success') }}

</div>

@endif

<div class="bg-white p-6 rounded-xl shadow">

    <form
        action="/admin/categories"
        method="POST">

        @csrf

        <div class="flex gap-3">

            <input
                type="text"
                name="name"
                placeholder="Category Name"
                class="border rounded-lg p-3 flex-1">

            <button
                class="bg-indigo-600 text-white px-6 rounded-lg">

                Add Category

            </button>

        </div>

    </form>

</div>

<div class="bg-white rounded-xl shadow mt-6">

<table class="w-full">

    <thead>

        <tr class="border-b">

            <th class="p-4">ID</th>
            <th class="p-4">Category</th>
            <th class="p-4">Action</th>

        </tr>

    </thead>

    <tbody>

        @foreach($categories as $category)

        <tr class="border-b">

            <td class="p-4">
                {{ $category['id'] }}
            </td>

            <td class="p-4">
                {{ $category['name'] }}
            </td>

            <td class="p-4 flex gap-3">

                <a
                    href="/admin/categories/{{ $category['id'] }}/edit"
                    class="text-blue-600">

                    Edit

                </a>

                <form
                    action="/admin/categories/{{ $category['id'] }}"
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
