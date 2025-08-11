@extends('layouts.dashboardlayout')
@php
use App\Models\LevelModel;
@endphp
@section('content')
  <div class="container">
    <div class="row">
      <div class="col">
        <h2>Department</h2>
        <p>Manage department settings here.</p>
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
          <form action="{{ route('createdepartment')}}" method="post">
          @csrf
          <h6>Create Academic Department</h6>
          <div class="form-group">
            <label for="department">Department</label>
            <input type="text" class="form-control" name="department" required>
          </div>
          <div class="form-group">
            <label for="year">Program</label>
            <input type="text" class="form-control" name="program" required>
          </div>
          <div class="form-group">
            <label for="year">Program Code</label>
            <input type="text" class="form-control" name="program_code" required>
          </div>
          <div class="form-group">
            <label for="year">Program Level</label>
            <select name="level" class="form-control">
            <option value="">Select a level</option>
            @foreach ($levels as $level)
          <option value="{{ $level->id }}">{{ $level->level}}</option>
        @endforeach
            </select>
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
            <th>Code</th>
            <th>Level</th>
            <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($departments as $department)
            @php
              $level = $department->level;
              $level_name = LevelModel::where('id', $level)->first();
            @endphp
            <tr>
              <td>{{ $department->department }}</td>
              <td>{{ $department->program }}</td>
              <td>{{ $department->program_code }}</td>
              <td>{{ $level_name->level ?? 'N/A' }}</td>
              <td>
                <a href="{{ route('deletedepartment', ['id' => $department->id]) }}" class="text-danger">Delete</a>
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