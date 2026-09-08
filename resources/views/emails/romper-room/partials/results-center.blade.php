@php
  $rc = $resultsCenter ?? app(\App\Services\Email\ResultsCenterDataService::class)->get();
  $sdx = $rc['sdx'] ?? [];
  $min = $rc['minutes'] ?? [];
  $mar = $rc['marquee'] ?? [];
  $core = $rc['core'] ?? [];
  $twominsport = $min['sport'] ?? '2mins';
@endphp

@include('emails.romper-room.partials.results-center-header')

<table width="100%" cellpadding="0" cellspacing="0" border="0" role="presentation" class="ec-rr-results-grid" style="border-collapse:collapse;">
  <tr>
    <td width="50%" style="width:50%;padding:2px;vertical-align:top;">
      @include('emails.romper-room.partials.results-score-card', [
        'cardKey' => 'sdx',
        'title' => 'SDXperts ' . ($sdx['date'] ?? ''),
        'showViewAll' => true,
        'win' => $sdx['win'] ?? 0,
        'loss' => $sdx['loss'] ?? 0,
        'profit' => $sdx['profit'] ?? '0',
      ])
    </td>
    <td width="50%" style="width:50%;padding:2px;vertical-align:top;">
      @include('emails.romper-room.partials.results-score-card', [
        'cardKey' => 'minutes',
        'title' => '2 Mins Reports ' . ($min['date'] ?? ''),
        'titleId' => 'ec-rr-minutes-date',
        'showViewAll' => false,
        'selectId' => 'ec-rr-2mins-format',
        'selectName' => 'ec_rr_2mins_format',
        'selectOptions' => [
          '2mins' => '2 Minutes Overall',
          'NFL' => 'NFL',
          'NBA' => 'NBA',
          'MLB' => 'MLB',
          'NCAAF' => 'NCAAF',
          'NCAAB' => 'NCAAB',
          'alltime' => 'All Time',
        ],
        'selectedSport' => $twominsport,
        'win' => $min['win'] ?? 0,
        'loss' => $min['loss'] ?? 0,
        'profit' => $min['profit'] ?? '0',
        'winId' => 'ec-rr-minutes-win',
        'lossId' => 'ec-rr-minutes-loss',
        'profitId' => 'ec-rr-minutes-profit',
      ])
    </td>
  </tr>
  <tr>
    <td width="50%" style="width:50%;padding:2px;vertical-align:top;">
      @include('emails.romper-room.partials.results-score-card', [
        'cardKey' => 'marquee',
        'title' => 'Marquee ' . ($mar['date'] ?? ''),
        'showViewAll' => true,
        'win' => $mar['win'] ?? 0,
        'loss' => $mar['loss'] ?? 0,
        'profit' => $mar['profit'] ?? '0',
      ])
    </td>
    <td width="50%" style="width:50%;padding:2px;vertical-align:top;">
      @include('emails.romper-room.partials.results-score-card', [
        'cardKey' => 'core',
        'title' => $core['label'] ?? $core['date'] ?? ('4 Core ' . date('Y')),
        'titleId' => 'ec-rr-core-date',
        'showViewAll' => false,
        'selectId' => 'ec-rr-core-format',
        'selectName' => 'ec_rr_core_format',
        'selectOptions' => [
          '4core' => '4 Core Overall',
          'NFL_core' => 'NFL',
          'CFB_core' => 'CFB',
          'NBA_core' => 'NBA',
          'CBB_core' => 'CBB',
          'alltime' => 'All Time',
        ],
        'selectedSport' => $core['sport'] ?? '4core',
        'win' => $core['win'] ?? 0,
        'loss' => $core['loss'] ?? 0,
        'profit' => $core['profit'] ?? '0',
        'winId' => 'ec-rr-core-win',
        'lossId' => 'ec-rr-core-loss',
        'profitId' => 'ec-rr-core-profit',
      ])
    </td>
  </tr>
</table>
