<?php

namespace App\Http\Requests\CfbPlayoffs2026;

use App\Repositories\CfbPlayoffs2026\CfbConferenceRepository;
use App\Services\CfbPlayoffs2026\CfbTop24Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SaveCfbTop24Request extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $slots = $this->input('slots', []);
        if (!is_array($slots)) {
            return;
        }

        foreach ($slots as $i => $row) {
            if (!is_array($row)) {
                continue;
            }
            if (array_key_exists('team_key', $row) && trim((string) $row['team_key']) === '') {
                $slots[$i]['team_key'] = null;
            }
            if (array_key_exists('rank', $row) && ($row['rank'] === '' || $row['rank'] === null)) {
                $slots[$i]['rank'] = null;
            }
        }

        $this->merge(['slots' => $slots]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $catalogKeys = implode(',', (new CfbConferenceRepository())->catalogTeamKeys());

        return [
            'year' => ['required', 'integer', 'min:' . CfbTop24Service::minYear(), 'max:' . CfbTop24Service::maxYear()],
            'slots' => ['required', 'array', 'min:1'],
            'slots.*.group_key' => ['required', 'string', 'in:' . implode(',', array_keys(CfbConferenceRepository::top24Groups()))],
            'slots.*.slot' => ['required', 'integer', 'min:1', 'max:6'],
            'slots.*.team_key' => ['nullable', 'string', 'in:' . $catalogKeys],
            'slots.*.rank' => ['nullable', 'integer', 'min:1', 'max:24'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $groups = CfbConferenceRepository::top24Groups();
            $catalog = array_flip((new CfbConferenceRepository())->catalogTeamKeys());
            $byGroup = [];

            foreach ((array) $this->input('slots', []) as $row) {
                $groupKey = (string) ($row['group_key'] ?? '');
                $slot = (int) ($row['slot'] ?? 0);
                $byGroup[$groupKey][$slot] = $row;
            }

            $usedTeams = [];
            $usedRanks = [];

            foreach ($groups as $groupKey => $meta) {
                for ($slot = 1; $slot <= (int) $meta['slots']; $slot++) {
                    $row = $byGroup[$groupKey][$slot] ?? null;
                    if ($row === null) {
                        $validator->errors()->add('slots', $meta['label'] . ' is missing slot ' . $slot . '.');
                        continue;
                    }

                    $teamKey = trim((string) ($row['team_key'] ?? ''));
                    $rank = $row['rank'] ?? null;

                    if ($meta['required']) {
                        if ($teamKey === '') {
                            $validator->errors()->add('slots', $meta['label'] . ' slot ' . $slot . ' needs a team.');
                        }
                        if ($rank === null || $rank === '') {
                            $validator->errors()->add('slots', $meta['label'] . ' slot ' . $slot . ' needs a rank from 1 to 24.');
                        } else {
                            $rank = (int) $rank;
                            if (isset($usedRanks[$rank])) {
                                $validator->errors()->add('slots', 'Rank ' . $rank . ' is used more than once.');
                            }
                            $usedRanks[$rank] = true;
                        }
                    } elseif ($rank !== null && $rank !== '') {
                        $validator->errors()->add('slots', 'Sleeper Cell slots cannot have a 1–24 rank.');
                    }

                    if ($teamKey === '') {
                        continue;
                    }

                    if (!isset($catalog[$teamKey])) {
                        $validator->errors()->add('slots', $teamKey . ' is not in the 2026 team catalog.');
                    }

                    if (isset($usedTeams[$teamKey])) {
                        $validator->errors()->add('slots', $teamKey . ' is selected more than once.');
                    }
                    $usedTeams[$teamKey] = true;
                }
            }

            if (count($usedRanks) === 24) {
                for ($rank = 1; $rank <= 24; $rank++) {
                    if (!isset($usedRanks[$rank])) {
                        $validator->errors()->add('slots', 'Ranks must cover 1 through 24 exactly once.');
                        break;
                    }
                }
            } elseif ($validator->errors()->isEmpty()) {
                $validator->errors()->add('slots', 'Ranks must cover 1 through 24 exactly once.');
            }
        });
    }
}
