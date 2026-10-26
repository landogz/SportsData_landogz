<?php

namespace App\Repositories\Insidescore;

use App\Models\CorrlinksAccount;
use Illuminate\Support\Collection;

class CorrlinksAccountGroupRepository
{
    public function groupedWithActiveInmates(): Collection
    {
        $today = now()->toDateString();

        return CorrlinksAccount::query()
            ->orderBy('username')
            ->whereHas('inmateAccounts', function ($query) use ($today) {
                $query->where(function ($inner) use ($today) {
                    $inner->whereNull('sub_exp_date')
                        ->orWhereDate('sub_exp_date', '>', $today);
                });
            })
            ->with([
                'inmateAccounts' => function ($query) use ($today) {
                    $query
                        ->where(function ($inner) use ($today) {
                            $inner->whereNull('sub_exp_date')
                                ->orWhereDate('sub_exp_date', '>', $today);
                        })
                        ->with(['inmateFacility', 'secondCorrlinksAccount'])
                        ->orderBy('name');
                },
            ])
            ->get();
    }
}
