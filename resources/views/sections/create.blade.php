@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Section</h2>
    <form method="POST" action="{{ route('sections.store') }}">
        @csrf
        <div class="mb-3">
            <label>Section Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('sections.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
