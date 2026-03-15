<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::latest()->paginate(10);
        return view('subject.index', compact('subjects'));
    }

    public function create()
    {
        return view('subject.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'curriculum_name' => 'nullable|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code',
            'name' => 'required|string|max:255',
            'units'        => 'required|integer|min:1|max:10',
            'description'  => 'nullable|string|max:1000',
            'status'       => 'nullable|boolean',
        ]);

        $validated['status'] = $request->has('status') ? (int) $request->status : 1;

        Subject::create($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        return view('subject.update', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'curriculum_name' => 'nullable|string|max:255',
            'code' => 'required|string|max:50|unique:subjects,code,' . $subject->id,
            'name' => 'required|string|max:255',
            'units'        => 'required|integer|min:1|max:10',
            'description'  => 'nullable|string|max:1000',
            'status'       => 'nullable|boolean',
        ]);

        $validated['status'] = $request->has('status') ? (int) $request->status : 1;

        $subject->update($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
}
