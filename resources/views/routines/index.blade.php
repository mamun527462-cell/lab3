@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Routine List</h2>
    <a href="{{ route('routines.create') }}" class="btn btn-primary mb-3">Add Routine</a>
    <a href="{{ route('routines.autoGenerate') }}" class="btn btn-primary">Auto Generate Monthly Routine</a>


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Teacher</th>
                <th>Subject</th>
                <th>Classroom</th>
                <th>Section</th>
                <th>Class Time</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($routines as $routine)
            <tr>
                <td>{{ $routine->teacher->name }}</td>
                <td>{{ $routine->subject->name }}</td>
                <td>{{ $routine->classroom->room_number }}</td>
                <td>{{ $routine->section->name }}</td>
                <td>{{ $routine->classTime->start_time }} - {{ $routine->classTime->end_time }}</td>
                <td>{{ $routine->date }}</td>
                <td>
                    <a href="{{ route('routines.edit', $routine->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('routines.destroy', $routine->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this routine?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
