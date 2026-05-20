<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BrandController extends Controller
{
    public function index(): View
    {
        $paymentLogos = [];
        for ($i = 1; $i <= 9; $i++) {
            $paymentLogos[] = [
                'src' => asset("img/brand-{$i}.png"),
                'alt' => 'Payment method '.$i,
            ];
        }

        $heroAssets = collect(config('brand.hero_assets', []))->map(function (array $asset) {
            if (! empty($asset['logo'])) {
                $asset['logo'] = asset($asset['logo']);
            }

            return $asset;
        })->all();

        return view('pages.brand', [
            'brand' => config('brand'),
            'heroAssets' => $heroAssets,
            'paymentLogos' => $paymentLogos,
            'additionalLogos' => [
                ['src' => asset('img/micamp.png'), 'alt' => 'MiCamp'],
                ['src' => asset('img/american.png'), 'alt' => 'American Express'],
                ['src' => asset('img/cashapp.png'), 'alt' => 'Cash App'],
                ['src' => asset('img/zelle.png'), 'alt' => 'Zelle'],
            ],
            'primaryLogo' => asset('img/SportsData.png'),
        ]);
    }
}
