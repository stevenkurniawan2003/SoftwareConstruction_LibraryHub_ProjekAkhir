<?php

namespace App\Http\Controllers;

use App\Services\LoanService;

class LoanController extends Controller
{
    public function index(
        LoanService $loan
    )
    {
        $loans =
        $loan->history(
            session('token')
        );

        return view(
            'loans.index',
            compact('loans')
        );
    }

    public function returnBook(
        $id,
        LoanService $loan
    )
    {
        $loan->returnBook($id);

        return redirect()
            ->back();
    }
}
