<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Contracts\Service\Attribute\Required;
use App\Models\DepartmentModel;

class DepartmentController extends Controller
{
    public function create(Request $request)
    {
        
        $rule = [
            'department' => 'required|string',
            'program' => 'required|string',
            'program_code' => 'required|string',
            
        ];
        $message = [
            'department.required' => 'Department is required',
            'program.required' => 'Program is required',
            'program_code.required' => 'Program code is required',
            'department.string' => 'Department must be a string',
        ];

        $validator = Validator::make($request->all(), $rule, $message);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }else{
            $department = $request->input('department');
            $program = $request->input('program');
            $program_code = $request->input('program_code');
            // $level = $request->input('level');

            // Create a new department record
            $department = DepartmentModel::create([
                'department' => $department,
                'program' => $program,
                'program_code' => $program_code,
                // 'level' => $level,
            ]);
    
            // Redirect back with success message
            return redirect()->route('admindepartment')->with('success', 'Department created successfully!');
        }
            
    }
    public function delete($id)
    {
        // Find the department by ID
        $department = DepartmentModel::where('id', $id)->first();

        if ($department) {
            // Delete the level
            $department->delete();
            return redirect()->route('admindepartment')->with('success', 'Department deleted successfully!');
        } else {
            return redirect()->route('admindepartment')->with('error', 'Department not found.');
        }
    }
}
