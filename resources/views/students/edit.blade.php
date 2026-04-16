@extends('layouts.app')
@section('content')

<div class="container">
    <h2 class="h1 text-center fw-bold p-3">Edit Student</h2>
    <form action="/students/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ $data->name }}">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ $data->email }}">
    </div>
    <div class="mb-3">
        <label for="age" class="form-label">Age</label>
        <input type="number" class="form-control" id="age" name="age" value="{{ $data->age }}">
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
</div>
@endsection