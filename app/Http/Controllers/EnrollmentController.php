<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['user', 'subject'])->latest()->paginate(10);
        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        return view('enrollments.create', compact('users', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,id',
            'subject_id'  => 'required|exists:subjects,id',
        ]);

        Enrollment::create($request->all());

        return redirect()->route('enrollment.index')
            ->with('success', 'Enrollment created successfully.');
    }

    public function edit(Enrollment $enrollment)
    {
        $users = User::orderBy('name')->get();
        $subjects = Subject::orderBy('subject_name')->get();
        return view('enrollments.edit', compact('enrollment', 'users', 'subjects'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,id',
            'subject_id'  => 'required|exists:subjects,id',
        ]);

        $enrollment->update($request->all());

        return redirect()->route('enrollment.index')
            ->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('enrollment.index')
            ->with('success', 'Enrollment deleted successfully.');
    }
}
