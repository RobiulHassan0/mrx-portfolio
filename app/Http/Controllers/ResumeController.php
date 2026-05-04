<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    public function page(Request $request){
        return view('pages.resume');
    }

    public function resumeLinks(Request $request){
        return DB::table('resumes')->first();
    }

    public function experiencesData(Request $request){
        return DB::table('experiences')->get();
    }

    public function educationsData(Request $request){
        return DB::table('educations')->get();
    }

    public function skillesData(Request $request){
        return DB::table('skills')->get();
    }

    public function  languagesData(Request $request) {
        return DB::table('languages')->get();
    }
}
