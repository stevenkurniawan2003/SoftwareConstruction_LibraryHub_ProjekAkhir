<?php

namespace App\Http\Controllers;

use App\Services\CatalogService;
use App\Services\LoanService;

class DashboardController extends Controller
{
    public function index(
        CatalogService $catalog,
        LoanService $loan
    )
    {
        $books =
        $catalog->getBooks();

        $loans =
        $loan->history(
            session('token')
        );

        return view(
            'dashboard.index',
            [
                'totalBooks'=>count($books),
                'totalLoans'=>count($loans)
            ]
        );
    }
}
