@extends('layouts.app')

@section('content')

<h1 class="text-3xl font-bold mb-6">
    Loan History
</h1>

<div class="space-y-4">

@foreach($loans as $loan)

<div class="bg-white rounded-2xl shadow p-6">

    <div class="flex justify-between">

        <div>

            <h2 class="font-bold text-xl">

                Book ID :
                {{ $loan['book_id'] }}

            </h2>

            <p>

                Loan Date :
                {{ $loan['loan_date'] }}

            </p>

        </div>

        <div>

            @if($loan['status']=='borrowed')

                <span
                    class="bg-yellow-100
                           text-yellow-700
                           px-3 py-1 rounded-full">

                    Borrowed

                </span>

            @else

                <span
                    class="bg-green-100
                           text-green-700
                           px-3 py-1 rounded-full">

                    Returned

                </span>

            @endif

        </div>

    </div>

    @if($loan['status']=='borrowed')

    <form
        action="/loans/{{ $loan['id'] }}/return"
        method="POST"
        class="mt-4">

        @csrf

        <button
            class="bg-green-600
                   text-white
                   px-5 py-2
                   rounded-lg">

            Return Book

        </button>

    </form>

    @endif

</div>

@endforeach

</div>

@endsection
