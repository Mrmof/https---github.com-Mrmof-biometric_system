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
      <h3 class="text-muted">
        @php
          $attendancecreationcheck = \App\Models\LecturerAttendanceModel::where('course_id', $course->id)
            ->where('lecturer_id', $lecturer_id)
            ->whereDate('start_time', now()->format('Y-m-d'))
            ->first();
          if ($attendancecreationcheck) {
            echo 'Lecturer already created for today. Please check the attendance records and take attendance.';
          } else {
            echo 'Manage lecturer settings here.';
          }
        @endphp
      </h3>
    </div>
  </div>
  <div class="row">
    <div class="col-md-4 offset-md-2">
      <div class="card">
        <div class="card-header">

          <h5>Course Details</h5>
        </div>
        <div class="card-body">
          <p><strong>Course Name:</strong> {{ $course->course_name }}</p>
          <p><strong>Course Code:</strong> {{ $course->course_code }}</p>

          <hr>

          <div id="attendance-timer">
            <p><strong>Class Ends:</strong> <span id="timer-display">00:00:00</span></p>
            
            <form action="" id="attendance-form">
              <input type="hidden" name="course_id" id="course_id" value="{{ $course->id }}">
              <input type="hidden" name="lecturer_id" id="lecturer_id" value="{{ $lecturer_id }}">
              <div class="form-group">
                <label for="">Todays Date</label>
                <input type="text" class="form-control" name="start_time" id="start_time_input" value="{{ now()->format('Y-m-d H:i:s') }}" readonly>
              </div>
              <div class="form-group">
                @error('session')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <label for="">Session</label>
                <select name="session" id="session" class="form-control">
                  <option value="">Select a session</option>
                  <option value="2022/2023">2022/2023</option>
                  <option value="2023/2024">2023/2024</option>
                  <option value="2024/2025">2024/2025</option>
                  <option value="2025/2026">2025/2026</option>
                  <option value="2026/2027">2026/2027</option>
                </select>
              </div>
              <div class="form-group">
                @error('duration')
                  <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <label for="">Duration</label>
                <select name="duration" id="duration" class="form-control">
                  <option value="">Select Duration</option>
                  <option value="30">30 minutes</option>
                  <option value="60">1 hour</option>
                  <option value="90">1 hour 30 minutes</option>
                  <option value="120">2 hours</option>
                </select>
              </div>
              
              @php
                $attendancecreationcheck = \App\Models\LecturerAttendanceModel::where('course_id', $course->id)
                  ->where('lecturer_id', $lecturer_id)
                  ->whereDate('start_time', now()->format('Y-m-d'))
                  ->first();
              @endphp
              @if (!$attendancecreationcheck)
                <button class="btn btn-success" onclick="startTimer()">Start Attendance</button>
              @elseif($attendancecreationcheck)
                <button class="btn btn-secondary" disabled>Attendance Already Created</button>
              @endif
            </form>
            
          </div>
        </div>
        
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          Record Attendance
          @php
                $attendancecreationcheck = \App\Models\LecturerAttendanceModel::where('course_id', $course->id)
                  ->where('lecturer_id', $lecturer_id)
                  ->whereDate('start_time', now()->format('Y-m-d'))
                  ->first();
              @endphp
          @if ($attendancecreationcheck)
            <p class="text-success">Attendance already created for today.</p>
            <p>attendance ID: {{ $attendancecreationcheck->id }}</p>
            <input type="hidden" name="attendance_id" id="attendance_id" value="{{ $attendancecreationcheck->id }}">
            <p>Start Time: {{ $attendancecreationcheck->start_time }}</p>
            <p>Start taking student fingerprints</p>
            <div>
                <select name="" id="user_id" class="form-control">
                    <option value="">All students</option>
                    @foreach ($students as $student)
                        <option class="text-dark" value="{{ $student->id }}">{{ $student->fullname }}</option>
                    @endforeach
                </select>
                <button id="capture" class="btn btn-primary">Take Attendance</button>
                <pre id="outputer"></pre>
            </div>

          @endif
        </div>
      </div>
  </div>
</div>

{{-- Timer Script --}}
<script>
  

  function startTimer() {
    var start_time_input = document.getElementById('start_time_input').value;
    var duration = document.getElementById('duration').value;
    var form = document.getElementById('attendance-form');
    var end_time_input = new Date(new Date(start_time_input).getTime() + duration * 60000);

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
      if (this.readyState == 4 && this.status === 200) {
        alert(this.responseText); // Handle the response if needed

      }
    };
    var formData = new FormData(form);
    xhttp.open("POST", "{{ route('attendance.start') }}", true);
    xhttp.setRequestHeader("X-CSRF-TOKEN", "{{ csrf_token() }}");
    xhttp.send(formData);

  }
</script>
<!DOCTYPE html>
  <html>

  <head>
    <title>Fingerprint Capture</title>
  </head>

  <body>



    <!-- Required scripts -->
    <script src="{{ asset('js/scripts/es6-shim.js') }}"></script>
    <script src="{{ asset('js/scripts/fingerprint.sdk.min.js') }}"></script>
    <script src="{{ asset('js/scripts/websdk.client.bundle.min.js') }}"></script>
    <script src="{{ asset('js/lib/jquery.min.js')}}"></script>
    <script src="{{ asset('js/lib/bootstrap.min.js')}}"></script>

    <script>
      
      
      document.getElementById("capture").addEventListener("click", async () => {
      const output = document.getElementById("outputer");
      const attendance_id = document.getElementById("attendance_id").value;
      
      const user_id = document.getElementById("user_id").value;
     
      try {
      const reader = new Fingerprint.WebApi();

      // reader.onSamplesAcquired = function (event) {
      //   const sample = event.samples;
      //   output.textContent = "Sample captured:\n" + sample;
      //   reader.stopAcquisition();
      // };
      reader.onSamplesAcquired = function (event) {
        const sample = event.samples;
        // output.textContent = "Sample captured:\n" + sample;
        reader.stopAcquisition();

        // Send to Laravel
        fetch("{{ route('fingerprint.verify') }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify({
            user_id: user_id,
            attendance_id: attendance_id,
            sample: sample
          })
          })
        .then(response => response.json())
        .then(data => {
            console.log("Attendance marked for", data);
            output.textContent += "Attendance marked for " + data.fullname;
          })
        .catch(error => {
          console.error("Error sending fingerprint:", error);
          output.textContent += "\nFailed to mark attendance.";
        });
      };


      reader.onDeviceConnected = function (event) {
        console.log("Device connected:", event.deviceUid);
      };

      reader.onErrorOccurred = function (event) {
        console.error("Error occurred:", event.error);
      };

      await reader.startAcquisition(Fingerprint.SampleFormat.PngImage);
      output.textContent = "Waiting for fingerprint...";

      } catch (err) {
      output.textContent = "Error: " + err.message;
      }
    });
    </script>
  </body>

  </html>
@endsection
