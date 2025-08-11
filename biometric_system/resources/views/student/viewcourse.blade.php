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
          <div>
            <h5>Course Details</h5>
            <p><strong>Course Name:</strong> {{ $course->course_name }}</p>
            <p><strong>Course Code:</strong> {{ $course->course_code }}</p>
            <a href="{{ route('takeattendance', ['course_id'=>$course->id, 'lecturer_id'=>$lecturer_id]) }}" class="btn btn-primary">Start Taking Attendance</a>
          </div>
        </div>
        <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
          <thead>
            <tr>
              <th>Student Name</th>
              <th>Student ID</th>
              <th>Attendance Record</th>
            </tr>
          </thead>
          <tbody>
              
          </tbody>
          </table>
        </div>
        </div>
      </div>
      </div>
    </div>
  </div>
@endsection