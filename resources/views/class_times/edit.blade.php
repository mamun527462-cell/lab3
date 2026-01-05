@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Class Time</h2>
    <form method="POST" action="{{ route('class-times.update', $classTime->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" value="{{ $classTime->start_time }}" required>
        </div>
        <div class="mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" value="{{ $classTime->end_time }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('class-times.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
