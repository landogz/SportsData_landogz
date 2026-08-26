<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Services\Users\UsersService;
use Illuminate\Contracts\View\View;

class UsersPageController extends Controller
{
    public function index(UsersService $service): View
    {
        return view('auth.admin.users.index', [
            'page' => $service->pageMeta(),
            'actorId' => (int) auth()->id(),
        ]);
    }
}
