<?php

namespace App\Http\Controllers\CbbScheduleBuilder;

use App\Http\Controllers\Controller;
use App\Services\CbbScheduleBuilder\CbbScheduleBuilderService;
use App\Services\ScheduleBuilder\SportScheduleBuilderService;
use Illuminate\Contracts\View\View;

class CbbScheduleBuilderPageController extends Controller
{
    public function index(CbbScheduleBuilderService $service, SportScheduleBuilderService $sports): View
    {
        $meta = $service->meta();
        $meta['sport'] = 'cbb';
        $meta['sports'] = $sports->meta('cbb')['sports'];

        return view('auth.admin.cbb-schedule-builder.index', [
            'meta' => $meta,
        ]);
    }
}
