<?php

namespace App\Http\Controllers;

use App\Http\Controllers;
use App\Models\student;
use Illuminate\Http\Request;


class StudentController extends Controller
{
    public function index()
    {
        $student = student::latest()->paginate(10);
        //dd($categories);
        return view('student.index', compact('student'));
    }

    public function create()
    {
         $classrooms = \App\Models\classroom::all();
    return view('student.create', compact('classrooms'));
    }


    public function store(Request $request)
    {
        student::create($request->all());
        return redirect()->route("student.index")->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(student $student)
    {
        return view('student.edit', compact('student'));
    }


    public function update(Request $request, student $student)
    {
       $student->update($request->all());

       return redirect()->route('student.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(student $student)
    {
        $student->delete();
        return redirect()->back()->with('succes', 'Kategori dihapus!');
    }
}
