@extends('layouts.master')

@section('content')
    <h2>Edit Student</h2>

    <form method="post" action="index.php?page=student&action=edit&id={{ $student['id'] }}">
        <p>
            <label>Name</label><br>
            <input type="text" name="name" value="{{ $student['name'] }}" required>
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" value="{{ $student['email'] }}" required>
        </p>
        <p>
            <label>Course</label><br>
            <input type="text" name="course" value="{{ $student['course'] }}" required>
        </p>
        <p>
            <button type="submit" class="btn btn-primary">Update</button>
        </p>
    </form>
@endsection
