<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LevelModel; // Import the LevelModel

class LevelController extends Controller
{
    public function create(Request $request)
    {
        
        $program = $request->input('program');
        $year = $request->input('year');

        if ($program == 'national diploma' && $year == 'first year') {
            $level = 'ND1';  
        }elseif ($program == 'national diploma' && $year == 'second year') {
            $level = 'ND2';
        }elseif ($program == 'higher national diploma' && $year == 'first year') {
            $level = 'HND1';
        }elseif ($program == 'higher national diploma' && $year == 'second year')
        {
            $level = 'HND2'; 
        }      


        // Create a new level record
        $levels = LevelModel::create([
            'program' => $program,
            'level' => $level,
        ]);

        // Redirect back with success message
        return redirect()->route('adminsettings')->with('success', 'Level created successfully!');
    }
    public function delete($id)
    {
        // Find the level by ID
        $level = LevelModel::where('id', $id)->first();

        if ($level) {
            // Delete the level
            $level->delete();
            return redirect()->route('adminsettings')->with('success', 'Level deleted successfully!');
        } else {
            return redirect()->route('adminsettings')->with('error', 'Level not found.');
        }
    }

    
}
