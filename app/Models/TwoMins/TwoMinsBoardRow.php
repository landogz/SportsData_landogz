<?php

namespace App\Models\TwoMins;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

/**
 * One row on a legacy 2 Mins board.
 *
 * The four sport tables share a shape but not a name, and the existing models
 * (nflmins, nbamins, cfbmins, Cbbmin) have drifted -- inconsistent class names
 * and fillable lists that omit columns the DB actually has. Rather than special
 * case four models everywhere, this one binds its table from the registry so a
 * single query path serves every sport.
 */
class TwoMinsBoardRow extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'team_id' => 'integer',
        'hidden' => 'boolean',
    ];

    /**
     * A model bound to one sport's table. Rows hydrated from this instance's
     * query keep the same table, so saves and deletes land in the right place.
     */
    public static function forSport(string $sport): self
    {
        $table = config("twomins_admin.sports.{$sport}.table");

        if (! is_string($table) || $table === '') {
            throw new InvalidArgumentException("Unknown 2 Mins sport [{$sport}].");
        }

        $row = new self();
        $row->setTable($table);

        return $row;
    }

    public function isSentinel(): bool
    {
        return in_array(
            (int) $this->team_id,
            array_map('intval', array_values(config('twomins_admin.sentinel_team_ids', []))),
            true
        );
    }
}
