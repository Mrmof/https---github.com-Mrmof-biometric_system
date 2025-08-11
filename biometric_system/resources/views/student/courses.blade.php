@extends('layouts.studentdashboardlayout')

@php
  use App\Models\DepartmentModel;
  use App\Models\User;
@endphp
@section('content')
  <div class="container">
    <div class="row">
      <div class="col">
        <h2>Course</h2>
        <p>Manage course settings here.</p>
      </div>
    </div>
    <div class="row">
       <div class="col-12 mt-3">
      <div class="card">
        <div class="card-header">
        <h6>Your Courses</h6>
        </div>
        <div class="card-body">

        <div class="table-responsive">
          <table class="table table-striped">
          <thead>
            <tr>
            <th>Course Name</th>
            <th>Course Code</th>
            <th>Attendance Record</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($student_courses as $course)
        <tr>
        <td>{{ $course->course_name }}</td>
        <td>{{ $course->course_code }}</td>
        <td>dummy 75%</td>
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