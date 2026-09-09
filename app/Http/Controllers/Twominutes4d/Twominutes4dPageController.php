<?php

namespace App\Http\Controllers\Twominutes4d;

use App\Http\Controllers\Controller;
use App\Services\Twominutes4d\Twominutes4dService;
use Illuminate\Contracts\View\View;

class Twominutes4dPageController extends Controller
{
    public function index(Twominutes4dService $service): View
    {
        return view('auth.admin.twominutes-4d.index', [
            'page' => $service->pageMeta('cfb'),
        ]);
    }
}
