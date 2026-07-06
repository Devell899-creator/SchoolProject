<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Classroom;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classrooms = Classroom::all();

        $attendances = Attendance::with('student', 'classroom')->latest()->get();

        return view('attendance.index', compact('classrooms', 'attendances'));
    }

    /**
     * Load students by classroom.
     */
    public function loadStudents(Request $request)
    {
        $classrooms = Classroom::all();

        $students = Student::with('classroom')
    ->where('classroom_id', $request->classroom_id)
    ->get();

        return view('attendance.index', [
            'classrooms'      => $classrooms,
            'students'        => $students,
            'classroom_id'    => $request->classroom_id,
            'attendance_date' => $request->attendance_date,
        ]);
    }

    /**
     * Store attendance.
     */
    public function store(Request $request)
    {
        $request->validate([
            'classroom_id' => 'required',
            'attendance_date' => 'required|date',
            'status' => 'required',
        ]);

        foreach ($request->status as $student_id => $status) {

            Attendance::updateOrCreate(

                [
                    'student_id' => $student_id,
                    'attendance_date' => $request->attendance_date,
                ],

                [
                    'classroom_id' => $request->classroom_id,
                    'status' => $status,
                ]

            );
        }

        return redirect('/attendance')
            ->with('success', 'Attendance Saved Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);

        $classrooms = Classroom::all();
        $students = Student::all();

        return view('attendance.edit', compact(
            'attendance',
            'classrooms',
            'students'
        ));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $attendance->update([
            'student_id' => $request->student_id,
            'classroom_id' => $request->classroom_id,
            'attendance_date' => $request->attendance_date,
            'status' => $request->status,
        ]);

        return redirect('/attendance')
            ->with('success', 'Attendance Updated Successfully');
    }

    /**
     * Delete attendance.
     */
    public function destroy($id)
    {
        Attendance::destroy($id);

        return redirect('/attendance')
            ->with('success', 'Attendance Deleted Successfully');
    }
}