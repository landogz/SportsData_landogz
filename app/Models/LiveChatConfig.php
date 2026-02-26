<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiveChatConfig extends Model
{
    protected $table = 'live_chat_config';

    protected $fillable = ['title', 'host_name', 'league_id', 'left_title', 'left_description', 'youtube_embed', 'is_live'];

    protected $casts = ['is_live' => 'boolean'];

    public function league()
    {
        return $this->belongsTo(Leagues::class, 'league_id');
    }

    /** Get YouTube embed URL (https://www.youtube.com/embed/VIDEO_ID) from stored value (URL or video ID). */
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $v = $this->getAttribute('youtube_embed');
        if (empty($v) || !is_string($v)) {
            return null;
        }
        $v = trim($v);
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $v, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $v)) {
            return 'https://www.youtube.com/embed/' . $v;
        }
        return null;
    }

    public static function getConfig(): self
    {
        $row = self::with('league')->first();
        if ($row) {
            return $row;
        }
        return self::create([
            'title' => 'SportsData Interactive',
            'host_name' => 'Host',
            'is_live' => true,
        ]);
    }
}
