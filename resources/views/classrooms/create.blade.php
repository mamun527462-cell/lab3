@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Classroom</h2>
    <form method="POST" action="{{ route('classrooms.store') }}">
        @csrf
        <div class="mb-3">
            <label>Room Number</label>
            <input type="text" name="room_number" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save kora hoise</button>
        <a href="{{ route('classrooms.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
