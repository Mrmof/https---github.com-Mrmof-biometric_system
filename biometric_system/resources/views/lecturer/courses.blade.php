@extends('layouts.lecturerdashboardlayout')
@php
use App\Models\LevelModel;
use App\Models\DepartmentModel;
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
      <div class="col-md-6 offset-md-3">
      <div class="card">
        <div class="card-header">
          <h6>Record Attendance</h6>
        </div>
        <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
          <thead>
            <tr>
              <th>Course Name</th>
              <th>Course Code</th>
              <th>View</th>
            </tr>
          </thead>
          <tbody>
              @foreach ($lecturer_courses as $lecturer_course)
              @php
                $course_id = $lecturer_course->course_id;
                $course = \App\Models\Course::find($course_id);

              @endphp
                <tr>
                  <td>{{ $course->course_code }}</td>
                  <td>{{ $course->course_name }}</td>
                  <td>
                    <a href="{{ route('viewcourse', ['course_id' => $course_id, 'lecturer_id' => $lecturer_course->lecturer_id]) }}" class="btn btn-primary">View</a>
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