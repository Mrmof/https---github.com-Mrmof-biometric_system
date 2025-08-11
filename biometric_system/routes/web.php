<?php

use App\Http\Controllers\AttendanceController;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FingerprintController;
use App\Http\Controllers\HomeController;
use App\Models\Course;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\StudentController;
use App\Models\User;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });
// Home controller Route
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/schoolblock', [HomeController::class, 'schoolblock'])->name('schoolblock');
Route::get('/signin', [HomeController::class, 'signin'])->name('signin');
Route::get('/signup', [HomeController::class, 'signup'])->name('signup');
Route::get('/student', [HomeController::class, 'student'])->name('student');
Route::get('/lecturer', [HomeController::class, 'lecturer'])->name('lecturer');
Route::get('/welcome', [HomeController::class, 'welcome'])->name('welcome');

// Usercontroller
Route::post('/lecturersignup', [UserController::class, 'lecturer'])->name('lecturersignup');
Route::post('/studentsignup', [UserController::class, 'student'])->name('studentsignup');
Route::post('/usersignin', [UserController::class, 'signin'])->name('usersignin');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// Admin dashboard route
Route::get('/admin', [AdminController::class, 'index'])->name('adminindex');
Route::get('/adminsettings', [AdminController::class, 'settings'])->name('adminsettings');
Route::get('/admindepartment', [AdminController::class, 'department'])->name('admindepartment');
Route::get('/admincourses', [AdminController::class, 'courses'])->name('admincourses');
Route::get('/adminusers', [AdminController::class, 'users'])->name('adminusers');
Route::post('/createlevel', [LevelController::class, 'create'])->name('createlevel');
Route::get('/deletelevel/{id}', [LevelController::class, 'delete'])->name('deletelevel');
Route::post('/createdepartment', [DepartmentController::class, 'create'])->name('createdepartment');
Route::get('/deletedepartment/{id}', [DepartmentController::class, 'delete'])->name('deletedepartment');
Route::post('/createcourse', [CourseController::class, 'create'])->name('createcourse');
Route::get('/adminviewcourse/{department_id}', [AdminController::class, 'viewcourse'])->name('adminviewcourse');
Route::get('/deletecourse/{course_id}', [CourseController::class, 'delete'])->name('deletecourse');
Route::get('/deletelecturer/{id}', [UserController::class, 'deletelecturer'])->name('deletelecturer');
Route::get('/deleteuser/{id}', [UserController::class, 'deleteuser'])->name('deleteuser');
Route::get('/deleteuser/{id}', [UserController::class, 'deleteuser'])->name('deleteuser');

// lecturer dashboard route
Route::get('/lecturerindex', [LecturerController::class, 'index'])->name('lecturerindex');
Route::get('/lecturerprofile', [LecturerController::class, 'profile'])->name('lecturerprofile');
Route::get('/lecturercourses', [LecturerController::class, 'courses'])->name('lecturercourses');
Route::post('/updatelecturerdepartment/{id}', [UserController::class, 'updateLecturerDepartment'])->name('updatelecturerdepartment');
Route::post('/addlecturercourse/{id}/{course_id}', [CourseController::class, 'addLecturerCourse'])->name('addlecturercourse');
Route::get('/removelecturercourse/{id}', [CourseController::class, 'removeLecturerCourse'])->name('removelecturercourse');
Route::get('/viewcourse/{course_id}/{lecturer_id}', [LecturerController::class, 'viewCourse'])->name('viewcourse');
Route::get('/takeattendance/{course_id}/{lecturer_id}', [LecturerController::class, 'takeAttendance'])->name('takeattendance');
Route::post('/startattendance', [AttendanceController::class, 'start'])->name('attendance.start');

// student dashboard route
Route::get('/studentindex', [StudentController::class, 'index'])->name('studentindex');
Route::get('/studentprofile', [StudentController::class, 'profile'])->name('studentprofile');
Route::get('/studentcourses', [StudentController::class, 'courses'])->name('studentcourses');
Route::post('/updatestudentdepartment/{id}', [UserController::class, 'updateStudentDepartment'])->name('updatestudentdepartment');
Route::post('/updatestudentlevel/{id}', [UserController::class, 'updateStudentLevel'])->name('updatestudentlevel');
Route::post('/updatestudentsemester/{id}', [UserController::class, 'updateStudentSemester'])->name('updatestudentsemester');
Route::get('/testfinger', function () {
    return view('student.test');
});
// Fingerprint routes
Route::post('/enroll', [FingerprintController::class, 'enroll'])->name('fingerprint.enroll');
Route::post('/verify', [FingerprintController::class, 'verify'])->name('fingerprint.verify');






// Route::get('/attendance_mark', [AttendanceController::class, 'show']);
Route::get('/attendance/{course}', [AttendanceController::class, 'show']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::view('/test-fingerprint', 'test-fingerprint');
require __DIR__ . '/auth.php';
