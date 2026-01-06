@extends('layouts.master')

@section('content')
    <h2>Add Student</h2>

    <form method="post" action="index.php?page=student&action=create">
        <p>
            <label>Name</label><br>
            <input type="text" name="name" required>
        </p>
        <p>
            <label>Email</label><br>
            <input type="email" name="email" required>
        </p>
        <p>
            <label>Course</label><br>
            <input type="text" name="course" required>
        </p>
        <p>
            <button type="submit" class="btn btn-primary">Save</button>
        </p>
    </form>
@endsection
