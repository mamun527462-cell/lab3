<?php

namespace App\Http\Controllers;

use App\Models\Routine;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\Section;
use App\Models\Subject;
use App\Models\ClassTime;
use Illuminate\Http\Request;

class RoutineController extends Controller
{
    public function index()
    {
        $routines = Routine::with(['teacher', 'classroom', 'section', 'subject', 'classTime'])->get();
        return view('routines.index', compact('routines'));
    }

    public function create()
    {
        $teachers = Teacher::all();
        $classrooms = Classroom::all();
        $sections = Section::all();
        $subjects = Subject::all();
        $classTimes = ClassTime::all();

        return view('routines.create', compact('teachers', 'classrooms', 'sections', 'subjects', 'classTimes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_id' => 'required',
            'classroom_id' => 'required',
            'section_id' => 'required',
            'subject_id' => 'required',
            'class_time_id' => 'required',
            'date' => 'required|date',
        ]);

        // ✅ Conflict detection
        $conflict = Routine::where('date', $request->date)
            ->where('class_time_id', $request->class_time_id)
            ->where(function ($query) use ($request) {
                $query->where('teacher_id', $request->teacher_id)
                      ->orWhere('classroom_id', $request->classroom_id)
                      ->orWhere('section_id', $request->section_id);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['conflict' => '⚠️ Conflict detected! This time slot is already taken.'])->withInput();
        }

        Routine::create($request->all());

        return redirect()->route('routines.index')->with('success', 'Routine created successfully.');
    }

    public function edit(Routine $routine)
    {
        $teachers = Teacher::all();
        $classrooms = Classroom::all();
        $sections = Section::all();
        $subjects = Subject::all();
        $classTimes = ClassTime::all();

        return view('routines.edit', compact('routine', 'teachers', 'classrooms', 'sections', 'subjects', 'classTimes'));
    }

    public function update(Request $request, Routine $routine)
    {
        $request->validate([
            'teacher_id' => 'required',
            'classroom_id' => 'required',
            'section_id' => 'required',
            'subject_id' => 'required',
            'class_time_id' => 'required',
            'date' => 'required|date',
        ]);

        // ✅ Conflict detection (ignore itself during update)
        $conflict = Routine::where('id', '!=', $routine->id)
            ->where('date', $request->date)
            ->where('class_time_id', $request->class_time_id)
            ->where(function ($query) use ($request) {
                $query->where('teacher_id', $request->teacher_id)
                      ->orWhere('classroom_id', $request->classroom_id)
                      ->orWhere('section_id', $request->section_id);
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['conflict' => '⚠️ Conflict detected! This time slot is already taken.'])->withInput();
        }

        $routine->update($request->all());

        return redirect()->route('routines.index')->with('success', 'Routine updated successfully.');
    }
    public function autoGenerate()
{
    $teachers = Teacher::all();
    $subjects = Subject::all();
    $classrooms = Classroom::all();
    $sections = Section::all();
    $classTimes = ClassTime::all();

    if ($teachers->isEmpty() || $subjects->isEmpty() || $classrooms->isEmpty() || $sections->isEmpty() || $classTimes->isEmpty()) {
        return redirect()->route('routines.index')
            ->withErrors(['conflict' => 'Not enough data to generate routine. Please add teachers, subjects, classrooms, sections, and class times first.']);
    }

    // Generate routines for the whole month (current month)
    $startDate = now()->startOfMonth();
    $endDate   = now()->endOfMonth();

    foreach ($sections as $section) {
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            
            // Skip weekends if you want (example: Saturday & Sunday)
            if ($date->isSaturday() || $date->isSunday()) {
                continue;
            }

            foreach ($classTimes as $time) {
                $teacher   = $teachers->random();
                $subject   = $subjects->random();
                $classroom = $classrooms->random();

                // Check for conflicts
                $conflict = Routine::where('date', $date->toDateString())
                    ->where('class_time_id', $time->id)
                    ->where(function ($q) use ($teacher, $classroom, $section) {
                        $q->where('teacher_id', $teacher->id)
                          ->orWhere('classroom_id', $classroom->id)
                          ->orWhere('section_id', $section->id);
                    })
                    ->exists();

                if (!$conflict) {
                    Routine::create([
                        'teacher_id'   => $teacher->id,
                        'subject_id'   => $subject->id,
                        'classroom_id' => $classroom->id,
                        'section_id'   => $section->id,
                        'class_time_id'=> $time->id,
                        'date'         => $date->toDateString(),
                    ]);
                }
            }
        }
    }

    return redirect()->route('routines.index')
        ->with('success', 'Monthly routine auto-generated successfully without conflicts!');
}

    public function destroy(Routine $routine)
    {
        $routine->delete();
        return redirect()->route('routines.index')->with('success', 'Routine deleted successfully.');
    }
}
