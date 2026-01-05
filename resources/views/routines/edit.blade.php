@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Routine</h2>

    {{-- ✅ Conflict error message --}}
    @if($errors->has('conflict'))
        <div class="alert alert-danger">
            {{ $errors->first('conflict') }}
        </div>
    @endif

    {{-- ✅ Validation errors --}}
    @if ($errors->any() && !$errors->has('conflict'))
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('routines.update', $routine->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-control" required>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" 
                        {{ old('teacher_id', $routine->teacher_id) == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Subject</label>
            <select name="subject_id" class="form-control" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" 
                        {{ old('subject_id', $routine->subject_id) == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Classroom</label>
            <select name="classroom_id" class="form-control" required>
                @foreach($classrooms as $classroom)
                    <option value="{{ $classroom->id }}" 
                        {{ old('classroom_id', $routine->classroom_id) == $classroom->id ? 'selected' : '' }}>
                        {{ $classroom->room_number }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Section</label>
            <select name="section_id" class="form-control" required>
                @foreach($sections as $section)
                    <option value="{{ $section->id }}" 
                        {{ old('section_id', $routine->section_id) == $section->id ? 'selected' : '' }}>
                        {{ $section->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Class Time</label>
            <select name="class_time_id" class="form-control" required>
                @foreach($classTimes as $time)
                    <option value="{{ $time->id }}" 
                        {{ old('class_time_id', $routine->class_time_id) == $time->id ? 'selected' : '' }}>
                        {{ $time->start_time }} - {{ $time->end_time }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" 
                   value="{{ old('date', $routine->date) }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
