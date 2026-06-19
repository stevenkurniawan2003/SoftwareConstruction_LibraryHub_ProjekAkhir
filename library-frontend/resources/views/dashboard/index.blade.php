@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Dashboard
</h1>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-gray-500">
            Total Books
        </h2>

        <p class="text-5xl font-bold text-indigo-600 mt-3">
            {{ $totalBooks }}
        </p>

    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-gray-500">
            Total Loans
        </h2>

        <p class="text-5xl font-bold text-green-600 mt-3">
            {{ $totalLoans }}
        </p>

    </div>

</div>

@endsection
