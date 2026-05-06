@extends('layouts.app')

@section('content')
<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Student Information</h1>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">

        <!-- SUCCESS MESSAGE -->
        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <!-- ADD BUTTON -->
        <a href="{{ route('student.addstud') }}" class="btn btn-success mb-3">
            Add New Student
        </a>

        <div class="row">
            <div class="col-12">

                <div class="card">
                    <div class="card-body">

                        <table class="table table-bordered table-striped text-black">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Middle Name</th>
                                    <th>Address</th>
                                    <th>Date of Birth</th>
                                    <th>Action</th> <!-- 🔥 NEW -->
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($students as $student)
                                <tr>
                                    <td>{{ $student->id }}</td>
                                    <td>{{ $student->fname }}</td>
                                    <td>{{ $student->lname }}</td>
                                    <td>{{ $student->mname }}</td>
                                    <td>{{ $student->address }}</td>
                                    <td>{{ $student->dob }}</td>

                                    <!-- 🔥 ACTION BUTTONS -->
                                    <td>
                                        <a href="{{ route('student.edit', $student->id) }}" class="btn btn-success">Edit</a>
                                            <form action="{{ route('student.destroy', $student->id) }}" method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>

                                    </td>
                                </tr>
                                @endforeach
                            </tbody>

                        </table>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection