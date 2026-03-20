<?php

namespace App\Http\Controllers;

use App\Grade;
use App\Subject;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function create(Subject $subject)
    {
        return view('grades.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject)
    {
        $request->validate([
            'activity_type' => 'required|in:tarea,actividad,quiz,parcial,otro',
            'description'   => 'required|string|max:255',
            'grade'         => 'required|numeric|min:0|max:100',
            'date'          => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        $subject->grades()->create($request->all());
        return redirect()->route('subjects.show', $subject)->with('success', 'Calificación agregada.');
    }

    public function edit(Subject $subject, Grade $grade)
    {
        return view('grades.edit', compact('subject', 'grade'));
    }

    public function update(Request $request, Subject $subject, Grade $grade)
    {
        $request->validate([
            'activity_type' => 'required|in:tarea,actividad,quiz,parcial,otro',
            'description'   => 'required|string|max:255',
            'grade'         => 'required|numeric|min:0|max:100',
            'date'          => 'required|date',
            'notes'         => 'nullable|string',
        ]);

        $grade->update($request->all());
        return redirect()->route('subjects.show', $subject)->with('success', 'Calificación actualizada.');
    }

    public function destroy(Subject $subject, Grade $grade)
    {
        $grade->delete();
        return redirect()->route('subjects.show', $subject)->with('success', 'Calificación eliminada.');
    }
}
