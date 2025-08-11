<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Course;
use App\Models\Attendance;
use App\Models\LecturerModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\LecturerAttendanceModel;

class AttendanceController extends Controller
{
    // public function show(Course $course)
    // {
    //     $attendances = Attendance::where('course_id', $course->id)->where('user_id', Auth::user()->id)->get()->load('course');
    //     return Inertia::render('Attendance', ['attendances' => $attendances]);
    // }
    public function start(Request $request)
    {
        $rules = [
            'session' => 'required',
            'duration' => 'required',
        ];
        $messages = [
            'session.required' => 'Session is required',
            'duration.required' => 'Duration is required',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }else{
            $end_time = strtotime($request->start_time) + ($request->duration * 60);
            $attendance = LecturerAttendanceModel::create([
                'course_id' => $request->course_id,
                'lecturer_id' => $request->lecturer_id,
                'start_time' => $request->start_time,
                'duration' => $request->duration,
            ]);
            return response("Attendance started successfully and will end at " . date('Y-m-d H:i:s', $end_time), 200);
        }
        
    }
}
