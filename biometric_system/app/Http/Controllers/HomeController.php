<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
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
        return view('index', ['info' => $this->info]);
    }
    public function about()
    {
        return view('about', ['info' => $this->info]);
    }
    public function schoolblock()
    {
        return view('schoolblock', ['info' => $this->info]);
    }
    public function signin()
    {
        return view('signin', ['info' => $this->info]);
    }
    public function signup()
    {
        return view('signup', ['info' => $this->info]);
    }
    public function student()
    {
        return view('student', ['info' => $this->info]);
    }
    public function lecturer()
    {
        return view('lecturer', ['info' => $this->info]);
    }

    public function welcome(){
        return view('welcome');
    }
}
