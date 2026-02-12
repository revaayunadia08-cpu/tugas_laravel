<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\book;
use Illuminate\Http\Request;
use App\models\categori;


class categoricontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = categori::latest()->paginate(10);
        //dd($categories);
        return view('admin.categories.index', compact('categories'));
    }


    public function create()
    {
         return view('admin.categories.create');
    }


    public function store(Request $request)
    {
        categori::create($request->all());
        return redirect()->route("categories.index")->with('success', 'Kategori berhasil ditambahkan!');
    }


    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categori $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categori $category)
    {
       $category->update($request->all());

       return redirect()->route('categories.index')->with('success', 'Kategori berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(book $bookes)
    {
        $bookes->delete();
        return redirect()->back()->with('succes', 'Kategori dihapus!');
    }
}
