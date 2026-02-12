<?php

namespace App\Http\Controllers\siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\book;


class bookcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookes = book::latest()->paginate(10);
        //dd($categories);
        return view('siswa.bookes.index', compact('bookes'));
    }


    public function create()
    {
         return view('siswa.bookes.create');
    }


    public function store(Request $request)
    {
        book::create($request->all());
        return redirect()->route("bookes.index")->with('success', 'Kategori berhasil ditambahkan!');
    }


    public function show(string $id)
    {

    }

//     /**
//      * Show the form for editing the specified resource.
//      */
    public function edit(book $booke)
    {
        return view('siswa.bookes.edit', compact('booke'));
    }

//     /**
//      * Update the specified resource in storage.
//      */
    public function update(Request $request, book $booke)
    {
       $booke->update($request->all());

       return redirect()->route('bookes.index')->with('success', 'Kategori berhasil diupdate!');
    }

//     /**
//      * Remove the specified resource from storage.
//      */
    public function destroy(book $booke)
    {
        $booke->delete();
        return redirect()->back()->with('succes', 'Kategori dihapus!');
    }
 }
