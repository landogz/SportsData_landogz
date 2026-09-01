<?php

namespace App\Http\Requests\TwoMinsAdmin;

use App\Repositories\TwoMinsAdmin\TwoMinsAdminRepository;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Shared base for the 2 Mins admin requests.
 *
 * Every rule is derived from config/twomins_admin.php, so adding a sport or a
 * section cannot leave validation behind. It also forces the JSON error shape
 * the frontend expects instead of Laravel's default.
 */
abstract class TwoMinsAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function sportRule(): array
    {
        return ['required', 'string', Rule::in(array_keys((array) config('twomins_admin.sports')))];
    }

    protected function boardRule(): array
    {
        return ['required', 'string', Rule::in(array_keys((array) config('twomins_admin.boards')))];
    }

    protected function dayRule(): array
    {
        return ['required', 'string', Rule::in(array_keys((array) config('twomins_admin.days')))];
    }

    protected function statusRule(): array
    {
        return ['nullable', 'string', Rule::in(array_keys((array) config('twomins_admin.statuses')))];
    }

    /**
     * Sections are per sport AND per board, so the rule is resolved from the
     * request rather than a flat whitelist. CFB and CBB carry "The TV Good" and
     * "The TV Bad" that NFL and NBA do not.
     */
    protected function sectionRule(): array
    {
        $sections = (array) config(
            sprintf(
                'twomins_admin.sports.%s.sections.%s',
                (string) $this->input('sport'),
                (string) $this->input('board')
            ),
            []
        );

        return ['required', 'string', Rule::in($sections)];
    }

    /**
     * Free-text board columns. These are hand-typed display strings on the
     * public board, not numbers, so they are kept as loose strings and escaped
     * at render time.
     */
    protected function fieldRules(): array
    {
        $rules = [];
        $teamFields = (array) config('twomins_admin.team_fields');

        foreach ((array) config('twomins_admin.editable_fields') as $field) {
            $rules["fields.{$field}"] = ['nullable', 'string', 'max:255'];
        }

        foreach ((array) config('twomins_admin.sports') as $cfg) {
            foreach ((array) ($cfg['extra_fields'] ?? []) as $field) {
                $rules["fields.{$field}"] = ['nullable', 'string', 'max:255'];
            }
        }

        // Team fields hold a team id, so they are checked against the sport's
        // own team whitelist rather than accepted as free text.
        foreach ($teamFields as $field) {
            if (isset($rules["fields.{$field}"])) {
                $rules["fields.{$field}"] = ['nullable', Rule::in($this->allowedTeamIds())];
            }
        }

        return $rules;
    }

    /**
     * The team ids this sport's board may reference, as strings so posted values
     * match. An empty value clears the field.
     *
     * These come from the repository rather than config: the config whitelist is
     * in `teams.team_id` space, while the board columns store `teams.id`.
     *
     * @return array<int, string>
     */
    protected function allowedTeamIds(): array
    {
        $sport = (string) $this->input('sport');

        if (! array_key_exists($sport, (array) config('twomins_admin.sports'))) {
            return [''];
        }

        $ids = app(TwoMinsAdminRepository::class)
            ->teams($sport)
            ->map(static fn ($team) => (string) $team->id)
            ->all();

        return array_merge([''], $ids);
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Validation failed.',
            'errors' => $validator->errors()->toArray(),
        ], 422));
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(response()->json([
            'status' => false,
            'message' => 'Unauthorised.',
            'errors' => [],
        ], 403));
    }
}
