<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::latest()->get();
        return view('subject.index', compact('subjects'));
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
            'code' => 'required',
            'credit_hours' => 'required|numeric',
        ]);

        Subject::create([
            'name' => $request->name,
            'code' => $request->code,
            'credit_hours' => $request->credit_hours,
        ]);

        return redirect('/subject')->with('success', 'Subject Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);
        return view('subject.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'code' => 'required',
            'credit_hours' => 'required|numeric',
        ]);

        $subject = Subject::findOrFail($id);

        $subject->update([
            'name' => $request->name,
            'code' => $request->code,
            'credit_hours' => $request->credit_hours,
        ]);

        return redirect('/subject')->with('success', 'Subject Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
         $subject = Subject::findOrFail($id);
         $subject->delete();

         return redirect('/subject')->with('success', 'Deleted Successfully');
    }
}
