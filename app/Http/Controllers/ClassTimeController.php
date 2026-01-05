<?php

namespace App\Http\Controllers;

use App\Models\ClassTime;
use Illuminate\Http\Request;

class ClassTimeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classTimes = ClassTime::all();
    return view('class_times.index', compact('classTimes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
           return view('class_times.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
           $request->validate([
        'start_time' => 'required',
        'end_time' => 'required|after:start_time',
    ]);

    ClassTime::create($request->all());

    return redirect()->route('class-times.index')->with('success', 'Class Time created!');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassTime $classTime)
    {
          return view('class_times.edit', compact('classTime'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ClassTime $classTime)
    {
          $request->validate([
        'start_time' => 'required',
        'end_time' => 'required|after:start_time',
    ]);

    $classTime->update($request->all());

    return redirect()->route('class-times.index')->with('success', 'Class Time updated!');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ClassTime $classTime)
    {
         $classTime->delete();
    return redirect()->route('class-times.index')->with('success', 'Class Time deleted!');
        
    }
}
