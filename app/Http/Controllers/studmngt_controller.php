<?php

namespace App\Http\Controllers;

use App\Models\studentmngt;
use Illuminate\Http\Request;

class studmngt_controller extends Controller
{
    public function index()
    {
        $students = studentmngt::all();
        return view('student.index', compact('students'));
    }

    public function addstud()
    {
        return view('student.addstud');
    }

    public function store(Request $request)
    {
        $request->validate([
            'fname' => 'required|max:255',
            'lname' => 'required|max:255',
            'mname' => 'required|max:255',
            'address' => 'required|max:255',
            'dob' => 'required|date',
        ]);

        studentmngt::create($request->all());

        return redirect()->route('student.index')
                         ->with('status', 'Student Added Successfully!');
    }

    // 🔹 EDIT
    public function edit($id)
    {
        $student = studentmngt::findOrFail($id);
        return view('student.edit', compact('student'));
    }

    // 🔹 UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'fname' => 'required|max:255',
            'lname' => 'required|max:255',
            'mname' => 'required|max:255',
            'address' => 'required|max:255',
            'dob' => 'required|date',
        ]);

        studentmngt::findOrFail($id)->update($request->all());

        return redirect()->route('student.index')
                         ->with('status', 'Student Updated Successfully!');
    }

    // 🔹 DELETE
    public function destroy($id)
        {
            $students = studentmngt::findOrFail($id);
            $students->delete();

            return redirect()->route('student.index')
                            ->with('success', 'Student deleted successfully');
        }

}