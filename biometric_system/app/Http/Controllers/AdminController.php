<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LevelModel; 
use App\Models\DepartmentModel;
use App\Models\Course;
use App\Models\LecturerModel;
use App\Models\User;

class AdminController extends Controller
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
        return view('admin.index', ['info' => $this->info]);
    }
    public function settings()
    {
        $levels = LevelModel::all(); 
        return view('admin.settings', ['info' => $this->info, 'levels' => $levels]);
    }
    public function department()
    {
        $levels = LevelModel::all();
        $departments = DepartmentModel::all(); 
        return view('admin.department', [
            'info' => $this->info, 
            'levels' => $levels, 
            'departments' => $departments
        ]);
    }
    public function courses()
    {
        
        $departments = DepartmentModel::all()->sortBy('department'); 
        $courses = Course::all()->sortBy('department_id')->unique('department_id'); 
        return view('admin.courses', [
            'info' => $this->info,
            'departments' => $departments,
            'courses' => $courses
        ]);
    }
    public function viewcourse($department_id)
    {
        $levels = LevelModel::where('id', $department_id)->first();
        $departments = DepartmentModel::where('id', $department_id)->first(); 
        $courses = Course::where('department_id', $department_id)->get(); 
        return view('admin.viewcourse', [
            'info' => $this->info,
            'levels' => $levels,
            'departments' => $departments,
            'courses' => $courses
        ]);
    }
    public function users()
    {
        $lecturers = LecturerModel::all();
        $students = User::all();
        return view('admin.users', [
            'info' => $this->info, 
            'lecturers' => $lecturers, 
            'students' => $students
        ]);
    }
}
