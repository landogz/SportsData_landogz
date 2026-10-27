<?php

namespace App\Services\RomperMarquee;

use App\Repositories\RomperMarquee\RomperMarqueeFeaturedLineRepository;
use Carbon\Carbon;

class RomperMarqueeFeaturedLineService
{
    public const WAGER_TYPES = ['ATS', 'OU', 'ML'];

    private const EMPTY = '—';

    public function __construct(
        private RomperMarqueeFeaturedLineRepository $repository
    ) {}

    /**
     * @return array{price:string,wager_type:string,line:string,updated_at:?string}
     */
    public function get(): array
    {
        return $this->normalize($this->repository->get() ?? []);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array{price:string,wager_type:string,line:string,updated_at:?string}
     */
    public function save(array $input): array
    {
        $payload = $this->normalize($input);
        $payload['updated_at'] = now()->toIso8601String();
        $this->repository->save($payload);

        return $payload;
    }

    /**
     * Overlay Ian's juice / ATS·OU·ML / line onto the live featured pick.
     *
     * @param  array<string, mixed>  $featured
     * @return array<string, mixed>
     */
    public function overlay(array $featured): array
    {
        $stored = $this->get();
        $price = $stored['price'];
        $type = $stored['wager_type'];
        $beat = $stored['line'];

        $featured['odds'] = $price !== '' ? $price : self::EMPTY;
        $featured['wager_type'] = $type;
        $featured['line'] = $beat !== '' ? $beat : self::EMPTY;
        $featured['risk'] = $featured['line'];

        $resultKey = strtolower(trim((string) ($featured['result'] ?? '')));
        $graded = in_array($resultKey, ['win', 'loss', 'push', 'rain', 'rain1'], true);
        $started = $this->eventHasStarted((string) ($featured['event_at'] ?? ''));
        $show = $graded && $started;

        $featured['result_show'] = $show;
        $featured['result_emoji'] = $show ? $this->resultEmoji($resultKey) : '';
        $featured['result_display'] = $show ? $featured['result_emoji'] : self::EMPTY;

        return $featured;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{price:string,wager_type:string,line:string,updated_at:?string}
     */
    private function normalize(array $data): array
    {
        $type = strtoupper(trim((string) ($data['wager_type'] ?? '')));
        if (! in_array($type, self::WAGER_TYPES, true)) {
            $type = '';
        }

        return [
            'price' => $this->plainToken($data['price'] ?? '', 16),
            'wager_type' => $type,
            'line' => $this->plainToken($data['line'] ?? '', 24),
            'updated_at' => isset($data['updated_at']) ? (string) $data['updated_at'] : null,
        ];
    }

    private function plainToken(mixed $value, int $max): string
    {
        $value = trim((string) $value);
        $value = str_replace(["\u{2212}", "\u{2013}", "\u{2014}"], '-', $value);
        $value = preg_replace('/[^\x20-\x7E]/', '', $value) ?? '';
        $value = trim($value);
        if ($value === '') {
            return '';
        }
        if (mb_strlen($value) > $max) {
            $value = mb_substr($value, 0, $max);
        }

        return $value;
    }

    private function eventHasStarted(string $eventAt): bool
    {
        $eventAt = trim($eventAt);
        if ($eventAt === '') {
            return true;
        }

        try {
            return Carbon::parse($eventAt)->lte(Carbon::now());
        } catch (\Throwable $e) {
            return true;
        }
    }

    private function resultEmoji(string $result): string
    {
        return match ($result) {
            'win' => '💰',
            'loss' => '❌',
            'rain', 'rain1' => '🌧️',
            'push' => '🤝',
            default => '',
        };
    }
}
