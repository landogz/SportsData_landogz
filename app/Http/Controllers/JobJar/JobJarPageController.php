<?php

namespace App\Http\Controllers\JobJar;

use App\Http\Controllers\Controller;

class JobJarPageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('auth.admin.job-jar.index');
    }
}
