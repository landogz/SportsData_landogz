<?php

namespace App\Http\Requests\TwoMinsAdmin;

class UpdateTwoMinsHeaderRequest extends TwoMinsAdminRequest
{
    public function rules(): array
    {
        return [
            'sport' => $this->sportRule(),
            'board' => $this->boardRule(),
            'day' => $this->dayRule(),
            // Free text: the board prints this verbatim ("Week 0", "SBowl",
            // "Natl Champ", "06/05"), so it is not validated as a date.
            //
            // board_date is the only header label any public board still prints;
            // the sentinel's five win-loss label columns are commented out on
            // every board and are no longer editable here.
            'fields' => ['required', 'array'],
            'fields.board_date' => ['required', 'string', 'max:40'],
        ];
    }
}
