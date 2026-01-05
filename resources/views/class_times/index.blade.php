@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Class Times</h2>
    <a href="{{ route('class-times.create') }}" class="btn btn-primary mb-3">Add New</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($classTimes as $ct)
                <tr>
                    <td>{{ $ct->id }}</td>
                    <td>{{ $ct->start_time }}</td>
                    <td>{{ $ct->end_time }}</td>
                    <td>
                        <a href="{{ route('class-times.edit', $ct->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('class-times.destroy', $ct->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this class time?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">No Class Times Found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
