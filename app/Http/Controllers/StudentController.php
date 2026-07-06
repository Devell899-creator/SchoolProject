<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $classrooms = Classroom::all();

        $students = Student::with('classroom')
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('roll_no', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(15);

        return view('student.index', compact('students', 'classrooms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'roll_no' => 'required|unique:students',
            'email' => 'required|email',
            'phone' => 'required',
            'classroom_id' => 'required',
        ]);

        Student::create($request->all());

        return redirect('/student')->with('success', 'Student Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classrooms = Classroom::all();

        return view('student.edit', compact('student', 'classrooms'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'roll_no' => 'required|unique:students,roll_no,' . $id,
            'email' => 'required|email',
            'phone' => 'required',
            'classroom_id' => 'required',
        ]);

        $student->update($request->all());

        return redirect('/student')->with('success', 'Student Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         Student::findOrFail($id)->delete();

        return redirect('/student')->with('success', 'Student Deleted Successfully');
    }
}
