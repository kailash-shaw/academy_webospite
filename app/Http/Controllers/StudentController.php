<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        dd('index');
    }

    public function dashboard(Request $request)
    {
        dd('welcome to student dashboard');
    }
}
