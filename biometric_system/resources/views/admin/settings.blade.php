@extends('layouts.dashboardlayout')

@section('content')
  <div class="container">
    <div class="row">
    <div class="col">
      <h2>Settings</h2>
      <p>Manage system settings here.</p>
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
        <form action="{{ route('createlevel')}}" method="post">
          @csrf
          <h6>Create Academic Levels</h6>
          <div class="form-group">
            <label for="program">Program</label>
            <select name="program" id="program" class="form-control">
              <option value="">Select Program</option>
              <option value="national diploma">National Diploma</option>
              <option value="higher national diploma">Higher National Diploma</option>
            </select>
          </div>
          <div class="form-group">
            <label for="year">Year</label>
            <select name="year" id="year" class="form-control">
              <option value="">Select a year</option>
              <option value="first year">First Year</option>
              <option value="second year">Second Year</option>
            </select>
            
          </div>
          <div>
          <button type="submit" class="btn btn-primary">Create Level</button>
          </div>
        </form>
        </div>
      </div>
      </div>
      <div class="col-md-6">
      <div class="card">
        <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
              <th>Level</th>
              <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($levels as $level)
              <tr>
                <td>{{ $level->program }} - {{ $level->level }}</td>
                <td>
                  <a href="{{ route('deletelevel', ['id' => $level->id]) }}" class="text-danger">Delete</a>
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
    <div class="row mt-2">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <form action="" method="post">
              @csrf
              <h6>Create Academic Session</h6>
              <div class="form-group">
                <label for="school_name">School Session</label>
                <input type="text" class="form-control" placeholder="Eg. 2020/2021" name="school_sesseion" required>
              </div> 
              <div>
                <button type="submit" class="btn btn-primary">Create Semester</button>
              </div>
            </form>
          </div>
        </div>
      </div>
      <div class="col-md-6">
      <div class="card">
        <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
              <th>Level</th>
              <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
              <td></td>
              <td></td>
              </tr>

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