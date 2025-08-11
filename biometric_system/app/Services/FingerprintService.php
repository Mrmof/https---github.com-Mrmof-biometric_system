<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;

class FingerprintService
{
    protected $host;

    public function __construct()
    {
        $this->host = env('FP_CLIENT_SERVICE_HOST');
    }
    public function isDuplicate($fmdToCheckString)
    {
        $allFmds = $this->getAllFmds();

        if (!$allFmds) {
            return false;
        }

        $enrolledHandArray = json_decode($allFmds);
        $jsonResponse      = $this->isDuplicateFingerprint($fmdToCheckString, $enrolledHandArray);
        $response          = json_decode($jsonResponse);

        return $response ? true : false;
    }

    public function getAllFmds()
    {
        // Replace this with your logic to get all FMDs from the database
        return User::all()->pluck('fmds')->toJson();
    }

    public function isDuplicateFingerprint(string $preRegisteredFmdString, array $enrolledHandsArray)
    {
        $isDuplicateUrl = "{$this->host}/coreComponents/is_duplicate.php";
        $data           = [
            'data' => json_encode([
                'pre_enrolled_finger_data' => $preRegisteredFmdString,
                'enrolled_hands_list' => $enrolledHandsArray,
            ]),
        ];
        return $this->makeRequest($isDuplicateUrl, $data);
    }
    public function enrollFingerprint(array $preRegisteredFmdArray)
    {
        $enrollmentUrl = "{$this->host}/coreComponents/enroll.php";
        $data          = ['data' => json_encode($preRegisteredFmdArray)];
        return $this->makeRequest($enrollmentUrl, $data);
    }

    protected function makeRequest(string $url, array $data)
    {
        $response = Http::asForm()->post($url, $data);
        return $response->body();
    }

    public function setUserFmds($userId, $enrolledIndexFingerFmdString, $enrolledMiddleFingerFmdString)
    {
        $user                    = User::findOrFail($userId);
        $user->index_finger  = $enrolledIndexFingerFmdString;
        $user->middle_finger = $enrolledMiddleFingerFmdString;
        $user->save();

        return $user;
    }

    public function verifyFingerprint(string $preRegisteredFmdString, array $enrolledFingersArray)
    {
        $verifyUrl = "{$this->host}/coreComponents/verify.php";
        $data      = [
            'data' => json_encode([
                'pre_enrolled_finger_data' => $preRegisteredFmdString,
                'enrolled_index_finger_data' => $enrolledFingersArray['index_finger'],
                'enrolled_middle_finger_data' => $enrolledFingersArray['middle_finger'],
            ]),
        ];
        return $this->makeRequest($verifyUrl, $data);
    }
}
