@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Section</h2>
    <form method="POST" action="{{ route('sections.update', $section->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Section Name</label>
            <input type="text" name="name" class="form-control" value="{{ $section->name }}" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('sections.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
