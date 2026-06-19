<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CatalogService;
use App\Services\LoanService;

class BookController extends Controller
{
    public function index(
        CatalogService $catalog
    )
    {
        $books =
        $catalog->getBooks();

        return view(
            'books.index',
            compact('books')
        );
    }

    public function borrow(
        $id,
        LoanService $loan
    )
    {
        $loan->borrow(
            session('token'),
            $id
        );

        return redirect()
            ->back();
    }
}
