<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentPortalController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->load([
            'guardian',
            'assignments.schoolRoute.driver',
            'assignments.schoolRoute.monitor',
            'attendances' => fn ($query) => $query->with('schoolRoute')->latest('attendance_date')->limit(10),
        ]);

        return view('student.portal', compact('student'));
    }
}
