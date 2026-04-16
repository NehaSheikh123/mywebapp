@extends('layouts.app')

@section('content')
@if(session('success'))
<p class="text-center text-success fw-500 mt-5 fs-5">{{ session('success') }}</p>
@endif
<h2 class="h1 text-center fw-bold p-3">Students List</h2>
<table border="1" class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Update</th>
        <th>Delete</th>
    </tr>
    @foreach ($students as $student)
    <tr>
        <th scope="row">{{ $student->id }}</th>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->age }} </td>
        <td><a href="/students/{{ $student->id }}/edit" class="btn btn-success">Edit</a></td>
        <td>
        <form action="/students/{{ $student->id}}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection