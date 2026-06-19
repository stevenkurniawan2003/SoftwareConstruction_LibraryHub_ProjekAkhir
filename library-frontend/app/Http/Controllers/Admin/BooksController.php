<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CatalogService;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function index(CatalogService $catalog)
    {
        $books = $catalog->getBooks();

        $categories = $catalog->getCategories();

        return view(
            'admin.books.index',
            compact(
                'books',
                'categories'
            )
        );
    }

    public function store(
        Request $request,
        CatalogService $catalog
    )
    {
        $catalog->createBook([
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'publication_year' => $request->publication_year,
            'stock' => $request->stock,
            'category_id' => $request->category_id
        ]);

        return back();
    }
    public function edit(
    $id,
    CatalogService $catalog
    )
    {
        $books = $catalog->getBooks();

        $categories = $catalog->getCategories();

        $book = collect($books)
            ->firstWhere('id', $id);

        return view(
            'admin.books.edit',
            compact(
                'book',
                'categories'
            )
        );
    }

    public function update(
    Request $request,
    $id,
    CatalogService $catalog
    )
    {
        $catalog->updateBook(
            $id,
            [
                'title' => $request->title,
                'author' => $request->author,
                'publisher' => $request->publisher,
                'publication_year' => $request->publication_year,
                'stock' => $request->stock,
                'category_id' => $request->category_id
            ]
        );

        return redirect('/admin/books')
            ->with(
                'success',
                'Book updated successfully'
            );
    }

    public function destroy(
        $id,
        CatalogService $catalog
    )
    {
        $catalog->deleteBook($id);

        return back();
    }
}
