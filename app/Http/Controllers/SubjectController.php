<?php

namespace App\Http\Controllers;

use App\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::withCount('grades')->get();
        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'teacher' => 'nullable|string|max:255',
        ]);
        Subject::create($request->all());
        return redirect()->route('subjects.index')->with('success', 'Materia agregada.');
    }

    public function show(Subject $subject)
    {
        $grades = $subject->grades()->orderBy('date', 'desc')->get();
        $average = $subject->averageGrade();
        return view('subjects.show', compact('subject', 'grades', 'average'));
    }

    public function edit(Subject $subject)
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'teacher' => 'nullable|string|max:255',
        ]);
        $subject->update($request->all());
        return redirect()->route('subjects.index')->with('success', 'Materia actualizada.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Materia eliminada.');
    }
}
