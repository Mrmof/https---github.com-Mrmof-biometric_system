<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use App\Models\Attendance;
use App\Models\LecturerAttendanceModel;
use Illuminate\Http\Request;
use App\Services\FingerprintService;

class FingerprintController extends Controller
{
    protected $fingerprintService;

    public function __construct(FingerprintService $fingerprintService)
    {
        $this->fingerprintService = $fingerprintService;
    }

    public function create()
    {
        return Inertia::render('Enroll');
    }
    // public function enroll(Request $request)
    // {
    //     $request->validate([
    //         'data' => 'required|string',
    //     ]);

    //     $userData                = json_decode($request->input('data'));
    //     $userId                  = $userData->id;
    //     $indexFingerStringArray  = $userData->index_finger;
    //     $middleFingerStringArray = $userData->middle_finger;

    //     $preRegFmdArray = [
    //         "index_finger" => $indexFingerStringArray,
    //         "middle_finger" => $middleFingerStringArray
    //     ];

    //     // Check for duplicates
    //     if ($this->fingerprintService->isDuplicate($indexFingerStringArray[0]) || $this->fingerprintService->isDuplicate($middleFingerStringArray[0])) {
    //         return response()->json(['message' => 'Duplicate not allowed!'], 400);
    //     }

    //     $jsonResponse = $this->fingerprintService->enrollFingerprint($preRegFmdArray);
    //     $response     = json_decode($jsonResponse);

    //     if ($response !== "enrollment failed") {
    //         $enrolledIndexFingerFmdString  = $response->enrolled_index_finger;
    //         $enrolledMiddleFingerFmdString = $response->enrolled_middle_finger;
    //         return response()->json($this->fingerprintService->setUserFmds($userId, $enrolledIndexFingerFmdString, $enrolledMiddleFingerFmdString));
    //     } else {
    //         return response()->json(['message' => $response], 500);
    //     }
    // }

    // public function enroll(Request $request)
    // {
    //     $request->validate([
    //         'data' => 'required|string',
    //     ]);

    //     $userData = json_decode($request->input('data'));
    //     $userId = $userData->id;
    //     $indexFingerStringArray = $userData->index_finger;
    //     $middleFingerStringArray = $userData->middle_finger;

    //     $preRegFmdArray = [
    //         "index_finger" => $indexFingerStringArray,
    //         "middle_finger" => $middleFingerStringArray
    //     ];

    //     // Check for duplicates
    //     if (
    //         $this->fingerprintService->isDuplicate($indexFingerStringArray[0]) ||
    //         $this->fingerprintService->isDuplicate($middleFingerStringArray[0])
    //     ) {
    //         return response()->json(['message' => 'Duplicate not allowed!'], 400);
    //     }

    //     $jsonResponse = $this->fingerprintService->enrollFingerprint($preRegFmdArray);

    //     // Check if enrollment failed
    //     if ($jsonResponse === "enrollment failed") {
    //         return response()->json(['message' => 'Enrollment failed!'], 500);
    //     }

    //     $response = json_decode($jsonResponse);

    //     $enrolledIndexFingerFmdString = $response->enrolled_index_finger ?? null;
    //     $enrolledMiddleFingerFmdString = $response->enrolled_middle_finger ?? null;

    //     $storeResult = $this->fingerprintService->setUserFmds(
    //         $userId,
    //         $enrolledIndexFingerFmdString,
    //         $enrolledMiddleFingerFmdString
    //     );

    //     return response()->json([
    //         'id' => $userId,
    //         'message' => 'Enrollment successful',
    //         'store_result' => $storeResult
    //     ]);
    // }
    public function enroll(Request $request)
    {
        
        $request->validate([
            'user_id' => 'required',
            'sample' => 'required|string'
        ]);

        $user = User::find($request->user_id);
        $user->index_finger = $request->sample;
        $user->save();

        return response()->json(['message' => 'Fingerprint saved']);
    }


    public function verify(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'attendance_id' => 'required|integer',
            'sample' => 'required|string'
        ]);
        $userId = $request->user_id;
        $attendance_id = $request->attendance_id;
        $sample = $request->sample;
        $user = User::where('id', $userId)->first();
        if (!$user) {
            return response()->json(['message' => 'User not found', 'user' => $userId], 404);
        }else {
            if ($user->index_finger != $sample) {
               return response()->json(['message' => 'Verification failed', 'sample' => $sample], 404);
            }else{
                $attendance_details = LecturerAttendanceModel::where('id', $attendance_id)->first();
                if (!$attendance_details) {
                    return response()->json(['message' => 'Attendance not found'], 404);
                }else {
                    $attendance = Attendance::create([
                        'user_id' => $userId,
                        'course_id' => $attendance_details->course_id,
                        'date' => $attendance_details->start_time,
                        'attendance_time' => $attendance_details->start_time,
                        'class_id' => $attendance_details->id,
                    ]);
                    return response()->json([
                        'message' => 'Fingerprint verified successfully',
                        'attendance_id' => $attendance->id
                    ]);
                }
            }
        }



        
    }
}

