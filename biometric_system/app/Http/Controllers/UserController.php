<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\LecturerModel; // Assuming you have a User model for the users table
use App\Models\User; // Assuming you have a User model for the users table

class UserController extends Controller
{
    public function lecturer(Request $request)
    {
        $rules = [
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ];
        $validation = [
            'fullname.required' => 'Fullname is required',
            'fullname.string' => 'Fullname must be a string',
            'fullname.max' => 'Fullname cannot exceed 255 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'email.unique' => 'Email has already been taken',
            'password.required' => 'Password is required',
            'password.string' => 'Password must be a string',
            'password.min' => 'Password must be at least 8 characters long',
            'password.confirmed' => 'Password confirmation does not match',
        ];
        $validator = Validator::make($request->all(), $rules, $validation);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $fullname = $request->fullname;
            $email = $request->email;
            $password = $request->password;
            if (!str_contains($fullname, ' ')) {
                return redirect()->back()
                    ->withErrors(['fullname' => 'Fullname must contain both first and last names']);
            } elseif (!str_contains($email, '@pti.edu.ng')) {
                return redirect()->back()
                    ->withErrors(['email' => 'Email must be a PTI email address ending with @pti.edu.ng']);
            } else {
                $user = LecturerModel::create([
                    'fullname' => $request->fullname,
                    'email' => $request->email,
                    'department' => '',
                    'password' => $request->password,
                ]);
                return redirect()->route('signin')
                    ->with('success', 'Lecturer registered successfully');
            }
        }
    }
    public function student(Request $request)
    {

        $rules = [
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mat_no' => 'required|string|unique:users,matric_number',
            'password' => 'required|string|min:6|confirmed',
        ];
        $validation = [
            'fullname.required' => 'Fullname is required',
            'fullname.string' => 'Fullname must be a string',
            'fullname.max' => 'Fullname cannot exceed 255 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'email.unique' => 'Email has already been taken',
            'mat_no.required' => 'Matriculation number is required',
            'mat_no.string' => 'Matriculation number must be a string',
            'mat_no.unique' => 'Matriculation number has already been taken',
            'password.required' => 'Password is required',
            'password.string' => 'Password must be a string',
            'password.min' => 'Password must be at least 6 characters long',
            'password.confirmed' => 'Password confirmation does not match',
        ];
        $validator = Validator::make($request->all(), $rules, $validation);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        } else {
            $fullname = $request->fullname;
            $email = $request->email;
            $mat_no = $request->mat_no;
            $password = $request->password;
            if (!str_contains($fullname, ' ')) {
                return redirect()->back()
                    ->withErrors(['fullname' => 'Fullname must contain both first and last names']);
            } elseif (!str_contains($mat_no, 'M.')) {
                return redirect()->back()
                    ->withErrors(['mat_no' => 'Matriculation number must start with "M."']);
            } else {

                $user = User::create([
                    'fullname' => $request->fullname,
                    'email' => $request->email,
                    'department' => '',
                    'faculty' => '',
                    'level' => '',
                    'matric_number' => $request->mat_no,
                    'password' => $request->password,
                ]);
                return redirect()->route('signin')
                    ->with('success', 'Student registered successfully');
            }
        }
    }

    public function signin(Request $request)
    {

        $rules = [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ];
        $validation = [
            'email.required' => 'Email is required',
            'email.email' => 'Email must be a valid email address',
            'password.required' => 'Password is required',
            'password.string' => 'Password must be a string',
            'password.min' => 'Password must be at least 6 characters long',
        ];
        $validator = Validator::make($request->all(), $rules, $validation);
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        } else {
            // admin signin route
            if ($request->email == 'admin@pti.edu.ng' && $request->password == 'admin123') {
                session(['id' => 0]);


                return redirect()->route('adminindex')
                    ->with('success', 'Welcome Admin');
            }
            // lecturer and student signin route
            $user = LecturerModel::where('email', $request->email)->first();
            if (!$user) {
                $checkforstudent = User::where('email', $request->email)->first();
                if (!$checkforstudent) {
                    return redirect()->back()
                        ->withErrors(['email' => 'Email not found']);
                } else {
                    if ($checkforstudent->password != $request->password) {
                        return redirect()->back()
                            ->withErrors(['password' => 'Incorrect password']);
                    } else {

                        session(['id' => $checkforstudent->id]);
                        return redirect()->route('studentprofile')
                            ->with('success', 'Welcome ' . $checkforstudent->fullname);
                    }
                }
            } else {
                if ($user->password != $request->password) {
                    return redirect()->back()
                        ->withErrors(['password' => 'Incorrect password']);
                } else {
                    session(['id' => $user->id]);
                    return redirect()->route('lecturerindex')
                        ->with('success', 'Welcome ' . $user->fullname);
                }
            }

        }
    }
    public function deletelecturer($id)
    {
        $lecturer = LecturerModel::where('id', $id)->first();
        if ($lecturer) {
            $lecturer->delete();
            return redirect()->route('adminusers')->with('success', 'Lecturer removed successfully');
        } else {
            return redirect()->route('adminusers')->with('error', 'Lecturer not found');
        }
    }

    public function deleteuser($id)
    {
        $student = User::where('id', $id)->first();
        if ($student) {
            $student->delete();
            return redirect()->route('adminusers')->with('success', 'Student removed successfully');
        } else {
            return redirect()->route('adminusers')->with('error', 'Student not found');
        }
    }
    public function updateLecturerDepartment($id, Request $request)
    {

        $rules = [
            'department' => 'required',
        ];
        $validation = [
            'department.required' => 'Department is required',
        ];
        $validator = Validator::make($request->all(), $rules, $validation);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $lecturer = LecturerModel::where('id', $id)->first();

        if (!$lecturer) {
            return redirect()->back()
                ->withErrors(['error' => 'Lecturer not found']);
        }

        $lecturer->department = $request->department;
        $lecturer->save();

        return redirect()->route('lecturerprofile')
            ->with('success', 'Department updated successfully');

    }
    public function updateStudentDepartment($id, Request $request)
    {

        $rules = [
            'department' => 'required',
        ];
        $validation = [
            'department.required' => 'Department is required',
        ];
        $validator = Validator::make($request->all(), $rules, $validation);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $student = User::where('id', $id)->first();

        if (!$student) {
            return redirect()->back()
                ->withErrors(['error' => 'Student not found']);
        } else {

            $student->department = $request->department;
            $student->save();

            return redirect()->route('studentprofile')
                ->with('success', 'Department updated successfully');
        }

    }
    public function updateStudentLevel($id, Request $request)
    {

        $rules = [
            'level' => 'required',
        ];
        $validation = [
            'level.required' => 'Level is required',
        ];
        $validator = Validator::make($request->all(), $rules, $validation);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $student = User::where('id', $id)->first();

        if (!$student) {
            return redirect()->back()
                ->withErrors(['error' => 'Student not found']);
        } else {

            $student->level = $request->level;
            $student->save();

            return redirect()->route('studentprofile')
                ->with('level_success', 'Level updated successfully');
        }

    }
    public function updateStudentSemester($id, Request $request)
    {

        $rules = [
            'semester' => 'required',
        ];
        $validation = [
            'semester.required' => 'Semester is required',
        ];
        $validator = Validator::make($request->all(), $rules, $validation);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator);
        }

        $student = User::where('id', $id)->first();

        if (!$student) {
            return redirect()->back()
                ->withErrors(['error' => 'Student not found']);
        } else {

            $student->faculty = $request->semester;
            $student->save();

            return redirect()->route('studentprofile')
                ->with('semester_success', 'Semester updated successfully');
        }

    }
    


    public function logout()
    {
        session_start();
        session_destroy();
        return redirect()->route('signin')->with('success', 'Logged out successfully');
    }
}
