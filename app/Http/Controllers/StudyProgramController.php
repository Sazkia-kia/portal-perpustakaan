
<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;

class StudyProgramController extends Controller
{
    public function index()
    {
        $programs = StudyProgram::query()
            ->orderBy('name')
            ->get();

        return view('public.program-studi', compact('programs'));
    }
}
