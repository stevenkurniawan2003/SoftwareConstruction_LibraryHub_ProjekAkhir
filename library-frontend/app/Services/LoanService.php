<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LoanService
{
    public function borrow($token,$bookId)
    {
        return Http::withToken($token)
            ->post(
                env('LOAN_SERVICE_URL')
                .'/api/loans',
                [
                    'book_id'=>$bookId
                ]
            )
            ->json();
    }

    public function history($token)
    {
        return Http::withToken($token)
            ->get(
                env('LOAN_SERVICE_URL')
                .'/api/loans'
            )
            ->json();
    }

    public function returnBook($id)
    {
        return Http::put(
            env('LOAN_SERVICE_URL')
            .'/api/loans/'
            .$id
            .'/return'
        )->json();
    }
}
