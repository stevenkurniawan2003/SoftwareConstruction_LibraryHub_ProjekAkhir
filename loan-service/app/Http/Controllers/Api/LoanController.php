<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Loan;
use Illuminate\Support\Facades\Http;

class LoanController extends Controller
{
    public function borrow(Request $request)
{
    $token = $request->bearerToken();

    if(!$token){

        return response()->json([
            'message'=>'Token tidak ada'
        ],401);

    }

    $userResponse = Http::withToken($token)
        ->get(
            env('AUTH_SERVICE_URL')
            .'/api/profile'
        );

    if(!$userResponse->successful()){

        return response()->json([
            'message'=>'User tidak valid'
        ],401);

    }

    $user = $userResponse->json();

    $bookResponse = Http::get(
        env('CATALOG_SERVICE_URL')
        .'/api/books/'
        .$request->book_id
    );

    if(!$bookResponse->successful()){

        return response()->json([
            'message'=>'Buku tidak ditemukan'
        ],404);

    }

    $book = $bookResponse->json();

    if($book['stock'] <= 0){

        return response()->json([
            'message'=>'Stock habis'
        ],400);

    }

    $loan = Loan::create([

        'user_id'=>$user['id'],

        'book_id'=>$book['id'],

        'loan_date'=>now(),

        'due_date'=>now()->addDays(7),

        'status'=>'borrowed'

    ]);

    Http::put(
        env('CATALOG_SERVICE_URL')
        .'/api/books/'
        .$book['id']
        .'/reduce-stock'
    );

    return response()->json([
        'message'=>'Buku berhasil dipinjam',
        'loan'=>$loan
    ]);
}

public function index(Request $request)
{
    $token = $request->bearerToken();

    $userResponse = Http::withToken($token)
        ->get(
            env('AUTH_SERVICE_URL')
            .'/api/profile'
        );

    $user = $userResponse->json();

    return Loan::where(
        'user_id',
        $user['id']
    )->get();
}

public function returnBook($id)
{
    $loan = Loan::find($id);

    if(!$loan){

        return response()->json([
            'message'=>'Loan tidak ditemukan'
        ],404);

    }

    $loan->update([

        'status'=>'returned',

        'return_date'=>now()

    ]);

    Http::put(

        env('CATALOG_SERVICE_URL')

        .'/api/books/'

        .$loan->book_id

        .'/increase-stock'

    );

    return response()->json([
        'message'=>'Buku berhasil dikembalikan'
    ]);
}
}
