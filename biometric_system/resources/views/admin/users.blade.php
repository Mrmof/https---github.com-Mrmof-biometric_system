@extends('layouts.dashboardlayout')

@section('content')
  <div class="container">
    
    <div class="row">
       @if (session('success'))
            <div class="alert-success">
            {{ session('success') }}
            </div>
          @endif
      <div class="col-md-6">
        <div class="card">
          <div class="card-header">
            <p>Lecturers</p>
          </div>
        <div class="card-body">
          <div class="table-responsive">
          <table class="table table-striped">
            <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Action</th>
            </tr>
            </thead>
            <tbody>
              <tr>
                @foreach ($lecturers as $lecturer)
                  <td>{{ $lecturer->fullname }}</td>
                  <td>{{ $lecturer->email }}</td>
                  <td>
                      <a href="{{ route('deletelecturer', ['id' => $lecturer->id]) }}" class="btn btn-danger">Remove</a>
                  </td>
                </tr>
                @endforeach
              </tr>

            </tbody>
          </table>
          </div>
        </div>
        </div>
      </div>
      <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <p>Students</p>
         
        </div>
      <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped">
          <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Matric_no</th>
            <th>Action</th>
          </tr>
          </thead>
          <tbody>
            @foreach ($students as $student)
              <tr>
                <td>{{ $student->fullname }}</td>               
                <td>{{ $student->email }}</td>
                <td>{{ $student->matric_no }}</td>
                <td>
                    <a href="{{ route('deleteuser', ['id' => $student->id]) }}" class="btn btn-danger">Remove</a>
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