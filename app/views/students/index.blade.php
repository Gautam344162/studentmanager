@extends('layouts.master')

@section('content')
    <h2>All Students</h2>

    <table>
        <tr>
            <th>#ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
            <th>Actions</th>
        </tr>
        @forelse($students as $student)
            <tr>
                <td>{{ $student['id'] }}</td>
                <td>{{ $student['name'] }}</td>
                <td>{{ $student['email'] }}</td>
                <td>{{ $student['course'] }}</td>
                <td>
                    <a href="index.php?page=student&action=edit&id={{ $student['id'] }}">Edit</a> |
                    <a href="index.php?page=student&action=delete&id={{ $student['id'] }}"
                       onclick="return confirm('Delete this student?');">
                        Delete
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        @endforelse
    </table>

    <p>
        <a class="btn btn-primary" href="index.php?page=student&action=create">Add New Student</a>
    </p>
@endsection
