<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CatalogService
{
    public function getBooks()
    {
        return Http::get(
            env('CATALOG_SERVICE_URL')
            .'/api/books'
        )->json();
    }

    public function searchBooks($keyword)
    {
        return Http::get(
            env('CATALOG_SERVICE_URL')
            .'/api/books/search?q='
            .$keyword
        )->json();
    }

    public function getBook($id)
    {
        return Http::get(
            env('CATALOG_SERVICE_URL')
            .'/api/books/'
            .$id
        )->json();
    }
    public function createCategory($data)
    {
        return Http::post(
            env('CATALOG_SERVICE_URL').'/api/categories',
            $data
        )->json();
    }
    public function updateCategory($id,$data)
    {
        return Http::put(
            env('CATALOG_SERVICE_URL')
            .'/api/categories/'.$id,
            $data
        )->json();
    }
    public function deleteCategory($id)
    {
        return Http::delete(
            env('CATALOG_SERVICE_URL').'/api/categories/'.$id
        )->json();
    }
    public function getCategories()
    {
        return Http::get(
            env('CATALOG_SERVICE_URL')
            .'/api/categories'
        )->json();
    }
    public function createBook($data)
    {
        return Http::post(
            env('CATALOG_SERVICE_URL').'/api/books',
            $data
        )->json();
    }
    public function updateBook($id,$data)
    {
        return Http::put(
            env('CATALOG_SERVICE_URL').'/api/books/'.$id,
            $data
        )->json();
    }
    public function deleteBook($id)
    {
        return Http::delete(
            env('CATALOG_SERVICE_URL').'/api/books/'.$id
        )->json();
    }
}
