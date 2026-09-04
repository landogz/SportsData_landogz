<?php

namespace App\Http\Controllers\MemberPromo;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class MemberPromoPageController extends Controller
{
    public function index(): View
    {
        return view('auth.admin.member-promo-codes.index', [
            'plans' => array_values(config('member_center.plans', [])),
            'sports' => config('member_access.sports', []),
        ]);
    }
}
