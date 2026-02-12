<?php

namespace App\Http\Controllers;

use App\Http\Controllers;
use App\Models\classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classroom = classroom::latest()->paginate(10);
        //dd($categories);
        return view('classroom.index', compact('classroom'));
    }

    public function create()
    {
         return view('classroom.create');
    }


    public function store(Request $request)
    {
        classroom::create($request->all());
        return redirect()->route("classroom.index")->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(classroom $classroom)
    {
        return view('classroom.edit', compact('classroom'));
    }


    public function update(Request $request, classroom $classroom)
    {
       $classroom->update($request->all());

       return redirect()->route('classroom.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(classroom $classroom)
    {
        $classroom->delete();
        return redirect()->back()->with('succes', 'Kategori dihapus!');
    }
}
