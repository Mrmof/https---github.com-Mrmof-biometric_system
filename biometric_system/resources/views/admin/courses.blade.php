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
      <div class="col-md-4">
        <div class="card">
        @if (session('success'))
        <div class="alert alert-success">
        {{ session('success') }}
        </div>
      @endif
        <div class="card-body">
          <form action="{{ route('createcourse')}}" method="post">
          @csrf
          <h6>Create Academic Course</h6>
          <div class="form-group">
            <label for="course_name">Course Name</label>
            <input type="text" class="form-control" name="course_name" required>
            @error('course_name')
            <div class="alert-danger">{{ $message }}</div>
            @enderror
          </div>
          <div class="form-group">
            <label for="year">Course Code</label>
            <input type="text" class="form-control" name="course_code" required>
            @error('course_code')
            <div class="alert-danger">{{ $message }}</div>
            @enderror
          </div>
          <div class="form-group">
            <label for="year">Department</label>
            <select name="department" class="form-control">
              <option value="">Select a department</option>
              @foreach ($departments as $department)
                <option value="{{ $department->id }}">{{ $department->program }}</option>
              @endforeach
            </select>
            @error('department')
            <div class="alert-danger">{{ $message }}</div>
            @enderror
          </div>
          <div class="form-group">
            <label for="year">Level</label>
            <select name="level" class="form-control">
              <option value="">Select a level</option>
              <option value="1">ND I</option>
              <option value="2">ND II</option>
              <option value="3">HND I</option>
              <option value="4">HND II</option>
            </select>
          </div>
            @error('level')
            <div class="alert-danger">{{ $message }}</div>
            @enderror
          <div class="mb-3">
            <label for="semester" class="form-label">Semester</label>
            <select name="semester" id="semester" class="form-control">
              <option value="">Select a semester</option>
              <option value="1">First Semester</option>
              <option value="2">Second Semester</option>
            </select>
            @error('semester')
            <div class="alert-danger">{{ $message }}</div> 
            @enderror
          </div>
          <button type="submit" class="btn btn-primary">Create</button>
        </div>
        </form>
        </div>
      </div>
      <div class="col-md-6">
      <div class="card">
        <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
          <thead>
            <tr>
              <th>Department</th>
              <th>Program</th>
              <th>View</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($departments as $department)
            
              <tr>
                <td>{{ $department->department }}</td>
                <td>{{ $department->program }}</td>
                <td>
                  <a href="{{ route('adminviewcourse', ['department_id' => $department->id]) }}" class="btn btn-info">View</a>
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