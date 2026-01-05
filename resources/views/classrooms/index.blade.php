@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Classrooms</h2>
    <a href="{{ route('classrooms.create') }}" class="btn btn-primary mb-3">Add Classroom</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Room Number</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classrooms as $classroom)
                <tr>
                    <td>{{ $classroom->id }}</td>
                    <td>{{ $classroom->room_number }}</td>
                    <td>
                        <a href="{{ route('classrooms.edit', $classroom->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('classrooms.destroy', $classroom->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this classroom?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center">No Classrooms Found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
