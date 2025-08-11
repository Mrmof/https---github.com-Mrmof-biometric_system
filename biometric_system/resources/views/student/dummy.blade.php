rewrite this blade to fit. @extends('layouts.studentdashboardlayout')
@php
  use App\Models\DepartmentModel;
  use App\Models\User;
@endphp
@section('content')

  <div class="container">
    <div class="row">
    <div class="col">
      <h2>Profile</h2>

      <p id="status"></p>
      <div class="mb-3">
        <p>Manage your profile information here.</p>
        <button class="btn btn-primary" id="enrollBtn" onclick="enrollFingerprint({{ session('id')}})">Enroll
        Fingerprint</button>
      
      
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
        <h6>Select your department</h6>
        <form action="{{ route('updatestudentdepartment', ['id' => $user_id]) }}" method="post">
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
      <div class="col-md-4">
      <div class="card">
        @if (session('level_success'))
      <div class="alert alert-success">
      {{ session('level_success') }}
      </div>
      @endif
        <div class="card-body">
        <h6>Select your level</h6>
        <form action="{{ route('updatestudentlevel', ['id' => $user_id]) }}" method="post">
          @csrf
          <div class="form-group">
          <label for="program">Current:
            @if ($userinfo->level == '')
        'None selected'
        @else
          @php

        $levelName = User::where('id', $userinfo->id)->first();
        if ($levelName->level == 1) {
        echo 'NDI';
        } elseif ($levelName->level == 2) {
        echo 'NDII';
        } elseif ($levelName->level == 3) {
        echo 'HNDI';
        } else {
        echo 'HNDII';
        }

        @endphp
        @endif
          </label>
          <label for="year" class="d-flex">Level</label>
          <select name="level" class="form-control">
            <option value="">Select a level</option>
            <option value="1">ND I</option>
            <option value="2">ND II</option>
            <option value="3">HND I</option>
            <option value="4">HND II</option>
          </select>
          </div>

          <div>
          <button type="submit" class="btn btn-primary">Update your department</button>
          </div>
        </form>
        </div>
      </div>
      </div>
      <div class="col-md-4">
      <div class="card">
        @if (session('level_success'))
      <div class="alert alert-success">
      {{ session('level_success') }}
      </div>
      @endif
        <div class="card-body">
        <h6>Select your Semester</h6>
        <form action="{{ route('updatestudentsemester', ['id' => $user_id]) }}" method="post">
          @csrf
          <div class="form-group">
          <label for="program">Current:
            @if ($userinfo->faculty == '')
        'None selected'
        @else
          @php

        $SemesterName = User::where('id', $userinfo->id)->first();
        if ($SemesterName->faculty == 1) {
        echo 'First Semester';
        } elseif ($SemesterName->faculty == 2) {
        echo 'Second Semester';
        }

        @endphp
        @endif
          </label>
          <label for="semester" class="form-label d-flex">Semester</label>
          <select name="semester" id="semester" class="form-control">
            <option value="">Select a semester</option>
            <option value="1">First Semester</option>
            <option value="2">Second Semester</option>
          </select>
          </div>

          <div>
          <button type="submit" class="btn btn-primary">Update your department</button>
          </div>
        </form>
        </div>
      </div>
      </div>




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
            </tr>
          </thead>
          <tbody>
            @foreach ($student_courses as $course)
        <tr>
        <td>{{ $course->course_name }}</td>
        <td>{{ $course->course_code }}</td>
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
  <script src="https://127.0.0.1:52181/websdk.bundle.min.js"></script>
  {{-- <script src="{{ asset('js/fingerprint.sdk.min.js')}}"></script>
  <script src="{{ asset('js/websdk.client.bundle.min.js')}}"></script> --}}
<script>
  async function enrollFingerprint(user_id) {
    try {
      const reader = new Fingerprint.Reader();
      const sample = await reader.sample();
      alert("Fingerprint Captured!");
      // Optionally send to Laravel
      await fetch('/enroll', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          user_id: user_id,
          fingerprint: sample.data // or however it's structured
        })
      });
    } catch (err) {
      console.error(err);
      alert("Fingerprint capture failed.");
    }
  }
</script>

  
  {{-- <script>
    // Communicate with the .NET application to capture fingerprint
    function enrollFingerprint(user_id) {
    fetch(`http://localhost:5000/enroll/?user_id=${user_id}`)
      .then(res => res.text())
      .then(data => alert(data))
      .catch(err => alert("Error connecting to fingerprint app."));
    }
  </script> --}}



@endsection