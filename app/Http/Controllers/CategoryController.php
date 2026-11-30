<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $data_kategori = Category::orderBy('id_category', 'asc')->paginate(5);

        return view('pages.category.show', [
            'data_kategori' => $data_kategori,
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        Category::findOrFail($id)->delete();

        return redirect('/category')->with('message', 'Data Kategori Berhasil Dihapus');
    }
}
