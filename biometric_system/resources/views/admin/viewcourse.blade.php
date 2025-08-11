@extends('layouts.dashboardlayout')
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

    <div class="col-md-6">
      <div class="card">

      <div class="card-header">
        <p>View Courses</p>

      </div>
      <div class="card-body">
        @foreach ($courses->groupBy('level') as $level => $levelCourses)
          <h4>Level:
            @if ($level == 1)
              ND I
            @elseif ($level == 2)
              ND II
            @elseif ($level == 3)
              HND I
            @elseif ($level == 4)
              HND II
            @endif
          </h4>

          @if ($levelCourses->isEmpty())
            <p>No courses available for this level.</p>
          @else
          @foreach ($levelCourses->groupBy('semester') as $semester => $semesterCourses)
            <h5>Semester: 
              @if ($semester == 1)
                First
              @elseif ($semester == 2)
                Second
              @else
                {{ $semester }}
              @endif
            </h5>
            <ul>
              @foreach ($semesterCourses as $course)
                <li>
                  {{ $course->course_name }} -
                  <a href="{{ route('deletecourse', ['course_id' => $course->id]) }}" class="text-danger">Remove</a>
                </li>
              @endforeach
            </ul>
          @endforeach
          @endif
        @endforeach
      </div>
      </div>
    </div>
    </div>
  </div>
@endsection