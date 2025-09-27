<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show all students
    public function studmasterlist(Request $request){
        $studentlist = $request->session()->get('students', []);
        $search = $request->input('search');

        if (!empty($search)) {
            $studentlist = array_filter($studentlist, function($student) use ($search) {
                return stripos($student['name'], $search) !== false;
            });
        }

        return view('student', ['studentlist' => $studentlist]);
    }

    // Add new student
    public function addstudent(Request $request){
        $request->validate([
            'id' => 'required',
            'name' => 'required',
            'courseyear' => 'required',
        ]);

        $studentlist = $request->session()->get('students', []);
        $studentlist[] = [
            'id' => $request->id,
            'name' => $request->name,
            'courseyear' => $request->courseyear,
        ];
        $request->session()->put('students', $studentlist);

        return redirect()->route('student.list')->with('success', 'Student added successfully!');
    }

    // Edit student form
    public function editstudent(Request $request, $index) {
        $studentlist = $request->session()->get('students', []);
        if (!isset($studentlist[$index])) {
            return redirect()->route('student.list')->with('error', 'Student not found.');
        }
        return view('student_edit', ['student' => $studentlist[$index], 'index' => $index]);
    }

    // Update student
    public function updatestudent(Request $request, $index) {
        $request->validate([
            'id' => 'required',
            'name' => 'required',
            'courseyear' => 'required',
        ]);

        $studentlist = $request->session()->get('students', []);
        if (isset($studentlist[$index])) {
            $studentlist[$index] = [
                'id' => $request->id,
                'name' => $request->name,
                'courseyear' => $request->courseyear,
            ];
            $request->session()->put('students', $studentlist);
        }

        return redirect()->route('student.list')->with('success', 'Student updated successfully!');
    }

    // Delete student
    public function deletestudent(Request $request, $index) {
        $studentlist = $request->session()->get('students', []);
        if (isset($studentlist[$index])) {
            unset($studentlist[$index]);
            $request->session()->put('students', array_values($studentlist));
        }
        return redirect()->route('student.list')->with('success', 'Student deleted successfully!');
    }
}
