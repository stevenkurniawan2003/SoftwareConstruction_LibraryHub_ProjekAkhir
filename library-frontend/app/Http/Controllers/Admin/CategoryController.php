<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CatalogService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(CatalogService $catalog)
    {
        $categories = $catalog->getCategories();

        return view(
            'admin.categories.index',
            compact('categories')
        );
    }

    public function store(
        Request $request,
        CatalogService $catalog
    )
    {
        $catalog->createCategory([
            'name'=>$request->name
        ]);

        return redirect()->back();
    }

    public function edit($id, CatalogService $catalog)
    {
        $categories =
        $catalog->getCategories();

        $category =
        collect($categories)
        ->firstWhere('id',$id);

        return view(
            'admin.categories.edit',
            compact('category')
        );
    }

    public function update(Request $request,$id,CatalogService $catalog)
    {
        $catalog->updateCategory(
            $id,
            [
                'name'=>$request->name
            ]
        );

        return redirect(
            '/admin/categories'
        )->with(
            'success',
            'Category updated'
        );
    }

    public function destroy(
        $id,
        CatalogService $catalog
    )
    {
        $catalog->deleteCategory($id);

        return redirect()->back();
    }
}
