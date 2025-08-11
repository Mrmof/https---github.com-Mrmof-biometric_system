<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DepartmentModel;
use App\Models\User;
use App\Models\Course;
use App\Models\LecturerCoursesModel;

class StudentController extends Controller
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
        $student_id = session('id');
        $userinfo = User::where('id', $student_id)->first();
        return view('student.index', ['info' => $this->info, 'userinfo' => $userinfo]);
    }
    public function profile()
    {
        $student_id = session('id');
        $departments = DepartmentModel::all()->unique('department');
        $userinfo = User::where('id', $student_id)->first();
        $coursesperdepartment = Course::where('department_id', $userinfo['department'])->get();
        $coursesperstudent = Course::where('department_id', $userinfo['department'])->where('level', $userinfo['level'])->where('semester', $userinfo['faculty'])->get();

        return view('student.profile', ['info' => $this->info, 'user_id' => $student_id, 'departments' => $departments, 'userinfo' => $userinfo, 'courses' => $coursesperdepartment, 'student_courses' => $coursesperstudent]);
    }
    public function courses()
    {
        $student_id = session('id');
        $departments = DepartmentModel::all()->unique('department');
        $userinfo = User::where('id', $student_id)->first();
        $coursesperdepartment = Course::where('department_id', $userinfo['department'])->get();
        $coursesperstudent = Course::where('department_id', $userinfo['department'])->where('level', $userinfo['level'])->where('semester', $userinfo['faculty'])->get();

        return view('student.courses', ['info' => $this->info, 'user_id' => $student_id, 'departments' => $departments, 'userinfo' => $userinfo, 'courses' => $coursesperdepartment, 'student_courses' => $coursesperstudent]);
    }
}
