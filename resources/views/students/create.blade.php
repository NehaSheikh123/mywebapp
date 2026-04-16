@extends('layouts.app')

@section('content')

@if(session('success'))
<p class="text-center text-success fw-500 mt-6 fs-5">{{ session('success') }}</p>
@endif

<div class="container pt-5">
    <h2 class="h1 text-center fw-bold p-3">Add Student</h2>
    <form action="/students" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" id="name" name="name">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email">
    </div>
    <div class="mb-3">
        <label for="age" class="form-label">Age</label>
        <input type="number" class="form-control" id="age" name="age">
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>



@endsection