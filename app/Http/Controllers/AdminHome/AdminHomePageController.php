<?php

namespace App\Http\Controllers\AdminHome;

use App\Http\Controllers\Controller;
use App\Services\AdminHome\AdminHomeService;
use Illuminate\Contracts\View\View;

class AdminHomePageController extends Controller
{
    public function index(AdminHomeService $service): View
    {
        return view('auth.admin.home.index', [
            'page' => $service->page(),
            'adminName' => auth()->user()->name ?? 'Admin',
        ]);
    }
}
