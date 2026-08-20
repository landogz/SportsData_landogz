<?php

namespace App\Http\Controllers\CfbPlayoffs2026;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class CfbTop24PageController extends Controller
{
    public function index(): View
    {
        return view('pages.cfb-playoffs-2026.admin.top-24');
    }
}
