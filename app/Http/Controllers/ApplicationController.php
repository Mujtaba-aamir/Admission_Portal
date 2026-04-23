<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personalinfo;

class ApplicationController extends Controller
{
    public function showInfoPage()
    {
        return view('portal.personalInfo');
    }

    public function SavePersonalInfo(Request $req)
    {
        $Info = $req->validate([
            'name' => "required| max:255",
            'father_name' => "nullable| max:255",
            'dob' => "nullable| date | before:today",
            'gender' => "nullable",
            'nationality' => "nullable| max:255",
            'age' => "nullable| integer | min:16 | max:25",
            'contact' => "nullable| max:255",
            'mobile' => "nullable| max:255",
            'email' => "required| max:255 | unique:personalinfos,email",
            'current_address' => "nullable| max:255",
            'permanent_address' => "nullable| max:255",
            'cnic' => "nullable| max:255",
            'program' => "nullable",
            'category' => "nullable",
            'timing' => "nullable",
            'clg' => "nullable| max:255",
            'board' => "nullable| max:255",
            'roll' => "nullable| integer",
            'passing_year' => "nullable| date | before:today",
            'total_marks' => "nullable| integer",
            'obtained_marks' => "nullable| integer",
        ]);

        Personalinfo::create($Info);

        return redirect()->back()->with("success", "Data Saved Successfully");
    }
}
