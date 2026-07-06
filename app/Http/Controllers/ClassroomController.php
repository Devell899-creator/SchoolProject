<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::latest()->get();

        return view('backend.classroom.index', compact('classrooms'));
    }

    public function create()
    {
        return view('backend.classroom.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'section' => 'required',
        ]);

        Classroom::create([
            'name' => $request->name,
            'section' => $request->section,
        ]);

        return redirect()->route('classroom.index')
            ->with('success', 'Classroom Added Successfully');
    }

    public function edit($id)
    {
        $classroom = Classroom::findOrFail($id);

        return view('backend.classroom.edit', compact('classroom'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'section' => 'required',
        ]);

        $classroom = Classroom::findOrFail($id);

        $classroom->update([
            'name' => $request->name,
            'section' => $request->section,
        ]);

        return redirect()->route('classroom.index')
            ->with('success', 'Classroom Updated Successfully');
    }

    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);

        $classroom->delete();

        return redirect()->route('classroom.index')
            ->with('success', 'Classroom Deleted Successfully');
    }
}