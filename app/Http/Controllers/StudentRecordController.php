<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentRecord;

class StudentRecordController extends Controller
{
    //

    public function index() {
        $students = StudentRecord::get();
        return view('welcome', ['students' => $students]);
    }
}
