<?php

namespace App\Http\Controllers\CbbScheduleBuilder;

use App\Http\Controllers\Controller;
use App\Services\CbbScheduleBuilder\CbbScheduleBuilderService;
use Illuminate\Contracts\View\View;

class CbbScheduleBuilderPageController extends Controller
{
    public function index(CbbScheduleBuilderService $service): View
    {
        return view('auth.admin.cbb-schedule-builder.index', [
            'meta' => $service->meta(),
        ]);
    }
}
