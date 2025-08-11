@extends('layouts.lecturerdashboardlayout')
@php
  use App\Models\DepartmentModel;
@endphp
@section('content')
  <div class="container">
    <div class="row">
    <div class="col">
      <h2>Profile</h2>
      <p>Manage your profile information here.</p>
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
          <h6>Select your department</h6>
        <form action="{{ route('updatelecturerdepartment', ['id' => $user_id]) }}" method="post">
          @csrf
          <div class="form-group">
            <label for="program">Current: 
              @if ($userinfo->department == '')
                'None selected'
              @else
                @php
                  
                  $departmentName = DepartmentModel::where('id', $userinfo->department)->first();
                  echo $departmentName['department'];

                @endphp
              @endif
            </label>
            <select name="department" id="program" class="form-control">
              <option value="">Select Program</option>
              @foreach ($departments as $department)
                <option value="{{ $department->id }}" class="text-dark">{{ $department->department }}</option>
              @endforeach
            </select>
          </div>
          
          <div>
          <button type="submit" class="btn btn-primary">Update your department</button>
          </div>
        </form>
        </div>
      </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <h6>Choose your Courses</h6>
            @if (session('course_added'))
              <div class="alert alert-success">
                {{ session('course_added') }}
              </div>
            @endif
            

                @foreach ($courses as $course)
                  <form action="{{ route('addlecturercourse', ['id' => $user_id, 'course_id' => $course->id]) }}" method="post">
                    @csrf
                    <div class="d-flex justify-content-between form-group">
                      <label for="">{{ $course->course_name }}</label>
                      <label for="">{{ $course->course_code }}</label>
                      <button type="submit" class="btn btn-primary">Add Course</button>
                    </div>
                  </form>
                @endforeach
            
          </div>
        </div>
      </div>
      <div class="col-12 mt-3">
      <div class="card">
        <div class="card-header">
          <h6>Your Courses</h6>
        </div>
        <div class="card-body">
        @if (session('course_removed'))
          <div class="alert alert-success">
            {{ session('course_removed') }}
          </div>
        @endif
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
              <th>Course Code</th>
              <th>Course Name</th>
              <th>Actions</th>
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
                    <a href="{{ route('removelecturercourse', ['id' => $lecturer_course->id]) }}" class="btn btn-danger">Remove</a>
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
  </div>
@endsection