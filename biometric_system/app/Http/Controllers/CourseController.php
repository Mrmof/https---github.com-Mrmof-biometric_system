<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Course;
use App\Models\LecturerCoursesModel;

class CourseController extends Controller
{
    public function create(Request $request)
    {
        // Validate the request data
        $rules = [
            'course_name' => 'required|string|max:255',
            'course_code' => 'required|string|max:10',
            'department' => 'required|integer',
            'level' => 'required|integer',
            'semester' => 'required|in:1,2,3',
        ];
        $messages = [
            'course_name.required' => 'Course name is required',
            'course_code.required' => 'Course code is required',
            'department.required' => 'Department is required',
            'level.required' => 'Level is required',
            'semester.required' => 'Semester is required',
        ];
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }else{
            
            $course_name = $request->input('course_name');
            $course_code = $request->input('course_code');
            $department_id = $request->input('department');
            $level = $request->input('level');
            $semester = $request->input('semester');
            // Create a new course record
            // Assuming you have a CourseModel to handle course data
            $course = Course::create([
                'course_name' => $course_name,
                'course_code' => $course_code,
                'department_id' => $department_id,
                'level' => $level,
                'semester' => $semester,
            ]);
            // Redirect back with success message
            return redirect()->route('admincourses')->with('success', 'Course created successfully!');
        }


    }
    public function addLecturerCourse(Request $request, $id, $course_id)
    {
        $searchifadded = LecturerCoursesModel::where('lecturer_id', $id)->where('course_id', $course_id)->first();
        if ($searchifadded) {
            return redirect()->route('lecturerprofile')->with('course_added', 'Course already added!');
        }else{
            $lecturercourses = LecturerCoursesModel::create([
                'lecturer_id' => $id,
                'course_id' => $course_id,
            ]);
            return redirect()->route('lecturerprofile')->with('course_added', 'Course added successfully!');
        }

    }
    public function removeLecturerCourse($id)
    {
        $lecturercourse = LecturerCoursesModel::find($id);
        if ($lecturercourse) {
            $lecturercourse->delete();
            return redirect()->route('lecturerprofile')->with('course_removed', 'Course removed successfully!');
        } else {
            return redirect()->route('lecturerprofile')->with('error', 'Course not found!');
        }
    }
}
