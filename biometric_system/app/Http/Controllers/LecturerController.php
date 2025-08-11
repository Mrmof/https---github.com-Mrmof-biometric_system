<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LevelModel;
use App\Models\DepartmentModel;
use App\Models\Course;
use App\Models\LecturerModel;
use App\Models\User;
use App\Models\LecturerCoursesModel;

class LecturerController extends Controller
{
    public $info = [
        'title' => 'PTI Biometric Attendance System',
        'acronyms' => 'PTI BAS',
        'description' => 'A biometric attendance system for PTI students that allows for course registration, fingerprint enrollment, and attendance marking.',
        'email' => 'support@pti.com',
        'phone' => '+1234567890',
        'address' => 'Petroluem Training Institute, Effurun, Delta State, Nigeria',
    ];
    public function index()
    {
        return view('lecturer.index', ['info' => $this->info]);
    }
    public function courses()
    {
        $lecturer_id = session('id');
        $departments = DepartmentModel::all()->unique('department');
        $userinfo = LecturerModel::where('id', $lecturer_id)->first();
        $coursesperdepartment = Course::where('department_id', $userinfo['department'])->get();
        $coursesperlecturer = LecturerCoursesModel::where('lecturer_id', $lecturer_id)->get();
        return view('lecturer.courses', ['info' => $this->info, 'user_id' => $lecturer_id, 'departments' => $departments, 'userinfo' => $userinfo, 'courses' => $coursesperdepartment, 'lecturer_courses' => $coursesperlecturer]);
    }
    public function profile()
    {
        $lecturer_id = session('id');
        $departments = DepartmentModel::all()->unique('department');
        $userinfo = LecturerModel::where('id', $lecturer_id)->first();
        $coursesperdepartment = Course::where('department_id', $userinfo['department'])->get();
        $coursesperlecturer = LecturerCoursesModel::where('lecturer_id', $lecturer_id)->get();
        return view('lecturer.profile', ['info' => $this->info, 'user_id' => $lecturer_id, 'departments' => $departments, 'userinfo' => $userinfo, 'courses' => $coursesperdepartment, 'lecturer_courses' => $coursesperlecturer]);
    }
    public function viewCourse($course_id, $lecturer_id)
    {
        $course = Course::find($course_id);
        if (!$course) {
            return redirect()->route('lecturercourses');
        }
        return view('lecturer.viewcourse', ['info' => $this->info, 'course' => $course, 'lecturer_id' => $lecturer_id]);
    }
    public function takeAttendance($course_id, $lecturer_id)
    {
         $course = Course::find($course_id);
        if (!$course) {
            return redirect()->route('lecturercourses');
        }
        $studentsofferingcourse = User::where('department', $course->department_id)
            ->where('level', $course->level)
            ->where('faculty', $course->semester)
            ->get();
        return view('lecturer.courseattendance', ['info' => $this->info, 'course_id' => $course_id, 'lecturer_id' => $lecturer_id, 'course' => $course, 'students' => $studentsofferingcourse]);
    }
}
