@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Books
</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

@foreach($books as $book)

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">

    <div class="h-48 bg-slate-200 flex items-center justify-center">

        <span class="text-6xl">
            📖
        </span>

    </div>

    <div class="p-5">

        <h2 class="text-xl font-bold">

            {{ $book['title'] }}

        </h2>

        <p class="text-gray-500">

            {{ $book['author'] }}

        </p>

        <p class="mt-2">

            Stock :
            <span class="font-bold">

                {{ $book['stock'] }}

            </span>

        </p>

        <form
            action="/books/{{ $book['id'] }}/borrow"
            method="POST">

            @csrf

            <button
                class="w-full mt-4 bg-indigo-600 text-white py-3 rounded-lg">

                Pinjam Buku

            </button>

        </form>

    </div>

</div>

@endforeach

</div>

@endsection
