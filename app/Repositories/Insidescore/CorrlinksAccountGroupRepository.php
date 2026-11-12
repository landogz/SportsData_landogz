<?php

namespace App\Repositories\Insidescore;

use App\Models\CorrlinksAccount;
use Illuminate\Support\Collection;

class CorrlinksAccountGroupRepository
{
    public function groupedWithActiveInmates(): Collection
    {
        $today = now()->toDateString();

        // Only inmates with Sub Exp Date set and still active (after today).
        // No Sub Exp → omit from /api/v1/insidescore/corrlinks-accounts.
        return CorrlinksAccount::query()
            ->orderBy('username')
            ->whereHas('inmateAccounts', function ($query) use ($today) {
                $query->whereNotNull('sub_exp_date')
                    ->whereDate('sub_exp_date', '>', $today);
            })
            ->with([
                'inmateAccounts' => function ($query) use ($today) {
                    $query
                        ->whereNotNull('sub_exp_date')
                        ->whereDate('sub_exp_date', '>', $today)
                        ->with(['inmateFacility', 'secondCorrlinksAccount'])
                        ->orderBy('name');
                },
            ])
            ->get();
    }
}
