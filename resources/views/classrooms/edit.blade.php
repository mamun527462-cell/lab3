@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Classroom</h2>
    <form method="POST" action="{{ route('classrooms.update', $classroom->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Room Number</label>
            <input type="text" name="room_number" class="form-control" value="{{ $classroom->room_number }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
