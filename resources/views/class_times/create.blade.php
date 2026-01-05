@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Class Time</h2>
    <form method="POST" action="{{ route('class-times.store') }}">
        @csrf
        <div class="mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control">
        </div>
        <div class="mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
